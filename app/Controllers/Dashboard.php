<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (session()->get('role') === 'admin') {
            return $this->admin();
        }

        return $this->user();
    }

    // ----- Dashboard User -----
    private function user()
    {
        $uid  = (int) session()->get('user_id');
        $akun = (new UserModel())->find($uid);

        if ($akun === null) {
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Akun tidak ditemukan. Silakan login ulang.');
        }

        $db = db_connect();

        // Ringkasan buku milik user ini
        $buku = $db->table('products')
            ->select('COUNT(*) AS jumlah_buku, COALESCE(SUM(stok), 0) AS total_stok', false)
            ->where('user_id', $uid)
            ->get()->getRowArray();

        $terbaru = (new ProductModel())->withDetail()
            ->where('products.user_id', $uid)
            ->orderBy('products.created_at', 'DESC')
            ->findAll(5);

        return view('dashboard/index', [
            'akun'    => $akun,
            'buku'    => $buku,
            'terbaru' => $terbaru,
        ]);
    }

    // ----- Dashboard Admin -----
    private function admin()
    {
        $db = db_connect();

        // Ringkasan produk: jumlah, total stok, nilai inventaris (harga x stok), jumlah penjual
        $produk = $db->table('products')
            ->select('COUNT(*) AS jumlah, COALESCE(SUM(stok), 0) AS total_stok, COALESCE(SUM(harga * stok), 0) AS nilai, COUNT(DISTINCT user_id) AS penjual', false)
            ->get()->getRowArray();

        $stat = [
            'user'      => $db->table('users')->countAllResults(),
            'user_baru' => $db->table('users')
                ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
                ->countAllResults(),
            'produk'    => (int) $produk['jumlah'],
            'kategori'  => $db->table('categories')->countAllResults(),
            'stok'      => (int) $produk['total_stok'],
            'nilai'     => (int) $produk['nilai'],
            'penjual'   => (int) $produk['penjual'],
        ];

        // Grafik 1: jumlah buku per kategori (kategori tanpa buku tetap tampil dengan nilai 0)
        $perKategori = $db->table('categories')
            ->select('categories.nama_kategori AS nama, COUNT(products.id) AS jumlah', false)
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id, categories.nama_kategori')
            ->orderBy('jumlah', 'DESC')
            ->get()->getResultArray();

        // Grafik 2: pendaftar baru per hari selama 14 hari terakhir (hari tanpa pendaftar = 0)
        $mulai = date('Y-m-d', strtotime('-13 days'));
        $baris = $db->table('users')
            ->select('DATE(created_at) AS tgl, COUNT(*) AS jumlah', false)
            ->where('created_at >=', $mulai . ' 00:00:00')
            ->groupBy('DATE(created_at)', false)
            ->get()->getResultArray();
        $peta = array_column($baris, 'jumlah', 'tgl');

        $labelHari = [];
        $dataHari  = [];
        for ($i = 13; $i >= 0; $i--) {
            $tgl         = date('Y-m-d', strtotime('-' . $i . ' days'));
            $labelHari[] = date('d M', strtotime($tgl));
            $dataHari[]  = (int) ($peta[$tgl] ?? 0);
        }

        $grafik = [
            'kategori' => [
                'label' => array_column($perKategori, 'nama'),
                'data'  => array_map('intval', array_column($perKategori, 'jumlah')),
            ],
            'hari' => [
                'label' => $labelHari,
                'data'  => $dataHari,
            ],
        ];

        // Tabel: pengguna terbaru, produk terbaru, stok menipis, penjual teratas
        $userTerbaru = (new UserModel())->orderBy('created_at', 'DESC')->findAll(5);

        $produkTerbaru = (new ProductModel())->withDetail()
            ->orderBy('products.created_at', 'DESC')
            ->findAll(5);

        $stokMenipis = (new ProductModel())->withDetail()
            ->where('products.stok <=', 5)
            ->orderBy('products.stok', 'ASC')
            ->findAll(5);

        $topPenjual = $db->table('users')
            ->select('users.nama, COUNT(products.id) AS jumlah_buku, COALESCE(SUM(products.stok), 0) AS total_stok', false)
            ->join('products', 'products.user_id = users.id')
            ->groupBy('users.id, users.nama')
            ->orderBy('jumlah_buku', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('dashboard/admin', [
            'stat'          => $stat,
            'grafik'        => $grafik,
            'userTerbaru'   => $userTerbaru,
            'produkTerbaru' => $produkTerbaru,
            'stokMenipis'   => $stokMenipis,
            'topPenjual'    => $topPenjual,
        ]);
    }
}