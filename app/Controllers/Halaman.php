<?php

namespace App\Controllers;

class Halaman extends BaseController
{
    public function tentang(): string
    {
        return view('halaman/tentang');
    }

    public function kontak(): string
    {
        $admin = (new \App\Models\UserModel())
            ->select('nama, email, telepon')
            ->where('role', 'admin')
            ->orderBy('id', 'ASC')
            ->first();

        return view('halaman/kontak', ['admin' => $admin]);
    }

    public function galeri(): string
    {
        $baseDir = FCPATH . 'img/galeri';
        $labelKategori = [
            'Anak'      => 'Buku Anak',
            'Komik'     => 'Komik',
            'Novel'     => 'Novel',
            'Pendidkan' => 'Pendidikan',
        ];

        $galeri = [];
        if (is_dir($baseDir)) {
            $folders = array_filter(glob($baseDir . '/*') ?: [], 'is_dir');
            sort($folders);

            foreach ($folders as $folder) {
                $namaFolder = basename($folder);
                $files = glob($folder . '/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
                sort($files);

                $items = [];
                foreach ($files as $file) {
                    $namaFile = basename($file);
                    $judul    = pathinfo($namaFile, PATHINFO_FILENAME);
                    $judul    = str_replace(['_', '-'], ' ', $judul);
                    $items[]  = [
                        'judul' => $judul,
                        'src'   => base_url('img/galeri/' . rawurlencode($namaFolder) . '/' . rawurlencode($namaFile)),
                    ];
                }

                if (! empty($items)) {
                    $galeri[] = [
                        'kategori' => $labelKategori[$namaFolder] ?? $namaFolder,
                        'items'    => $items,
                    ];
                }
            }
        }

        return view('halaman/galeri', ['galeri' => $galeri]);
    }
}