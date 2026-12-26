<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfileColumnsToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'alamat' => [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'email',
            ],
            'telepon' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'alamat',
            ],
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'telepon',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['alamat', 'telepon', 'foto']);
    }
}