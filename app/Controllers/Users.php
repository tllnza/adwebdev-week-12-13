<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected $model;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->model = new UserModel();
    }

    public function index()
    {
        $query = $this->request->getGet('q');

        if (! empty($query)) {
            $this->model->like('name', $query)
                ->orLike('email', $query);
        }

        $users = $this->model->paginate(5);
        $pager = $this->model->pager;

        if (! empty($query)) {
            $pager->setPath(site_url('users') . '?q=' . urlencode($query));
        }

        $data = [
            'title' => 'User Listing',
            'users' => $users,
            'pager' => $pager,
            'query' => $query,
        ];

        return view('users/index', $data);
    }

    public function profile($id = null)
    {
        $user = null;

        if ($id) {
            $user = $this->model->find($id);
            if (empty($user)) {
                return redirect()->to(site_url('users'))->with('error', 'User not found.');
            }
        }

        return view('users/profile', [
            'title' => $id ? 'Edit Profile' : 'Create Profile',
            'user'  => $user,
            'errors' => session()->getFlashdata('errors') ?? [],
            'success' => session()->getFlashdata('success'),
        ]);
    }

    public function save()
    {
        $id = $this->request->getPost('id');

        $rules = [
            'name' => 'required|max_length[255]',
            'email' => 'required|valid_email|max_length[255]',
        ];

        $avatar = $this->request->getFile('avatar');
        if ($avatar && $avatar->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['avatar'] = 'uploaded[avatar]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/gif]|max_size[avatar,2048]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ];

        if ($avatar && $avatar->isValid() && !$avatar->hasMoved()) {
            $newName = $avatar->getRandomName();
            $avatar->move(ROOTPATH . 'public/uploads/', $newName);
            $data['avatar'] = 'uploads/' . $newName;
        }

        if ($id) {
            $this->model->update($id, $data);
            $message = 'User profile updated successfully.';
        } else {
            $this->model->insert($data);
            $message = 'User profile created successfully.';
        }

        return redirect()->to(site_url('users'))->with('success', $message);
    }
}
