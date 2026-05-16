<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Alice Santos', 'email' => 'alice.santos@example.com'],
            ['name' => 'Carlos Reyes', 'email' => 'carlos.reyes@example.com'],
            ['name' => 'Maya Cruz', 'email' => 'maya.cruz@example.com'],
            ['name' => 'Jules Rivera', 'email' => 'jules.rivera@example.com'],
            ['name' => 'Nina Delgado', 'email' => 'nina.delgado@example.com'],
            ['name' => 'Josh Villanueva', 'email' => 'josh.villanueva@example.com'],
            ['name' => 'Paula Mercado', 'email' => 'paula.mercado@example.com'],
            ['name' => 'Rico Aquino', 'email' => 'rico.aquino@example.com'],
            ['name' => 'Tina Gomez', 'email' => 'tina.gomez@example.com'],
            ['name' => 'Vince Ramos', 'email' => 'vince.ramos@example.com'],
            ['name' => 'Sara Ibanez', 'email' => 'sara.ibanez@example.com'],
            ['name' => 'Leo Navarro', 'email' => 'leo.navarro@example.com'],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
