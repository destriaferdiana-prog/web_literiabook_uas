<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $builder = $this->db->table('categories');

        if ($builder->countAllResults() > 0) {
            return;
        }

        $builder->insertBatch([
            ['nama_kategori' => 'Anak',       'slug' => 'anak'],
            ['nama_kategori' => 'Komik',      'slug' => 'komik'],
            ['nama_kategori' => 'Novel',      'slug' => 'novel'],
            ['nama_kategori' => 'Pendidikan', 'slug' => 'pendidikan'],
        ]);
    }
}