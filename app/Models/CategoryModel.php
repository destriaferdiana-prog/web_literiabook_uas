<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_kategori', 'slug'];

    // Semua kategori + jumlah buku di tiap kategori (dihitung dari database)
    public function withCount(): array
    {
        return $this->select('categories.*, (SELECT COUNT(*) FROM products WHERE products.category_id = categories.id) AS jumlah', false)
            ->orderBy('categories.nama_kategori', 'ASC')
            ->findAll();
    }
}