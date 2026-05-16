<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIndexes extends Migration
{
    public function up()
    {
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_users_name ON users(name)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_users_email ON users(email)');
    }

    public function down()
    {
        $this->db->query('DROP INDEX IF EXISTS idx_users_name');
        $this->db->query('DROP INDEX IF EXISTS idx_users_email');
    }
}
