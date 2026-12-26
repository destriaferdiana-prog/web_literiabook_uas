<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Katalog extends BaseController
{
    public function index()
    {
        $f = [
            'q'         => trim((string) $this->request->getGet('q')),
            'kategori'  => trim((string) $this->request->getGet('kategori')),
            'harga_min' => (string) $this->request->getGet('harga_min'),
            'harga_max' => (string) $this->request->getGet('harga_max'),
            'urut'      => (string) $this->request->getGet('urut'),
        ];

        $model = new ProductModel();
        $model->withDetail();

        if ($f['q'] !== '') {
            $model->groupStart()
                ->like('products.nama_buku', $f['q'])
                ->orLike('products.penulis', $f['q'])
                ->groupEnd();
        }
        if ($f['kategori'] !== '') {
            $model->where('categories.slug', $f['kategori']);
        }
        if (is_numeric($f['harga_min'])) {
            $model->where('products.harga >=', (int) $f['harga_min']);
        }
        if (is_numeric($f['harga_max'])) {
            $model->where('products.harga <=', (int) $f['harga_max']);
        }

        switch ($f['urut']) {
            case 'termurah':
                $model->orderBy('products.harga', 'ASC');
                break;
            case 'termahal':
                $model->orderBy('products.harga', 'DESC');
                break;
            default:
                $model->orderBy('products.created_at', 'DESC');
        }

        $produk = $model->paginate(12);

        return view('katalog/index', [
            'produk'   => $produk,
            'pager'    => $model->pager,
            'total'    => $model->pager->getTotal(),
            'kategori' => (new CategoryModel())->withCount(),
            'f'        => $f,
        ]);
    }

    public function detail(int $id)
    {
        $buku = (new ProductModel())->withDetail()
            ->where('products.id', $id)
            ->first();

        if ($buku === null) {
            throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        $terkait = (new ProductModel())->withDetail()
            ->where('products.category_id', $buku['category_id'])
            ->where('products.id !=', $id)
            ->orderBy('products.id', 'RANDOM')
            ->findAll(4);

        return view('katalog/detail', [
            'buku'    => $buku,
            'terkait' => $terkait,
        ]);
    }
}