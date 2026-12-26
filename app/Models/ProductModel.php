<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id', 'category_id', 'nama_buku', 'penulis', 'gambar',
        'harga', 'deskripsi', 'stok', 'kondisi',
    ];

    // Data buku lengkap: kategori dan nama penjual
    public function withDetail(): static
    {
        return $this->select(
            'products.*, categories.nama_kategori, categories.slug AS kategori_slug, users.nama AS penjual, users.telepon AS penjual_telepon',
            false
        )
            ->join('categories', 'categories.id = products.category_id')
            ->join('users', 'users.id = products.user_id');
    }
}