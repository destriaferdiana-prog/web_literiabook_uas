<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $model = new UserModel();

        $akun = [
            [
                'nama'     => 'Admin Katalog',
                'email'    => 'admin@kampus.test',
                'password' => 'admin123',
                'role'     => 'admin',
            ],
            [
                'nama'     => 'Budi Mahasiswa',
                'email'    => 'budi@kampus.test',
                'password' => 'budi12345',
                'role'     => 'user',
            ],
            [
                'nama'     => 'Destria Ferdiana',
                'email'    => 'destriaferdiana@gmail.com',
                'password' => 'destria06',
                'role'     => 'user',
            ]
        ];

        foreach ($akun as $a) {
            $existing = $model->where('email', $a['email'])->first();

            if (! $existing) {
                $model->insert($a);
            }
        }
    }
}