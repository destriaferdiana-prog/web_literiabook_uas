<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $kategori = (new CategoryModel())->withCount();

        $terbaru = (new ProductModel())->withDetail()
            ->orderBy('products.created_at', 'DESC')
            ->findAll(8);

        $termurah = (new ProductModel())->withDetail()
            ->where('products.stok >', 0)
            ->orderBy('products.harga', 'ASC')
            ->findAll(4);

        $rekomendasi = (new ProductModel())->withDetail()
            ->where('products.stok >', 0)
            ->orderBy('products.id', 'RANDOM')
            ->findAll(4);

        return view('home/index', [
            'kategori'    => $kategori,
            'terbaru'     => $terbaru,
            'termurah'    => $termurah,
            'rekomendasi' => $rekomendasi,
        ]);
    }
}