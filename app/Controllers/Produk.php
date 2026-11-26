<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Produk extends BaseController
{
    private function ambilDaftarProduk(): array
    {
        $session = session();

        if (! $session->has('daftar_produk')) {
            $awal = [
                ['nama' => 'Kopi Arabika 250 g', 'harga' => 65000],
                ['nama' => 'Teh Melati 100 g', 'harga' => 28000],
            ];
            $session->set('daftar_produk', $awal);
        }

        return $session->get('daftar_produk');
    }

    public function index()
    {
        $produk = $this->ambilDaftarProduk();

        $data = [
            'judul'  => 'Daftar Produk',
            'produk' => $produk,
            'role'   => session()->get('role') ?? 'user',
        ];

        return view('produk/index', $data);
    }

    public function hapus($index = null)
    {
        $produk = $this->ambilDaftarProduk();

        if ($index !== null && is_numeric($index)) {
            $idx = (int) $index;

            if (array_key_exists($idx, $produk)) {
                $namaProduk = $produk[$idx]['nama'];
                unset($produk[$idx]);
                $produk = array_values($produk);

                session()->set('daftar_produk', $produk);
                session()->setFlashdata('pesan', "Produk \"{$namaProduk}\" berhasil dihapus.");

                return redirect()->to(site_url('produk'));
            }
        }

        session()->setFlashdata('pesan', 'Produk tidak ditemukan atau sudah dihapus.');

        return redirect()->to(site_url('produk'));
    }
}