<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class CobaBatch extends Seeder
{
    public function run()
    {
        $model = new UserModel();
        $db    = \Config\Database::connect();

        // Contoh insertBatch() -> tidak menjalankan callback beforeInsert di UserModel[cite: 2, 3]
        $db->table('users')->insertBatch([
            [
                'nama'     => 'Batch User',
                'email'    => 'b@x.t',
                'password' => 'rahasia1',
                'role'     => 'user',
            ],
        ]);

        // Contoh insert() lewat Model -> menjalankan callback hashPassword ($beforeInsert)[cite: 2, 3]
        $model->insert([
            'nama'     => 'Single User',
            'email'    => 's@x.t',
            'password' => 'rahasia1',
            'role'     => 'user',
        ]);
    }
}