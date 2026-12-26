<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class BukuSaya extends BaseController
{
    protected $helpers = ['form'];

    // Daftar buku milik user yang sedang login
    public function index()
    {
        $uid = (int) session()->get('user_id');

        $buku = (new ProductModel())->withDetail()
            ->where('products.user_id', $uid)
            ->orderBy('products.created_at', 'DESC')
            ->findAll();

        return view('buku_saya/index', ['buku' => $buku]);
    }

    public function tambah()
    {
        return view('buku_saya/form', [
            'buku'     => null,
            'kategori' => $this->daftarKategori(),
        ]);
    }

    public function simpan()
    {
        $file    = $this->request->getFile('sampul');
        $adaFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        $errors = $this->periksa($adaFile);
        if (! $adaFile) {
            $errors['sampul'] = 'Sampul buku wajib diunggah.';
        }
        if ($errors !== []) {
            return redirect()->to('/buku-saya/tambah')->withInput()->with('errors', $errors);
        }

        $gambar = $adaFile ? simpan_upload($file, 'sampul', 600, 800) : null;

        $id = (new ProductModel())->insert($this->dataForm() + [
            'user_id' => (int) session()->get('user_id'), // dari session, JANGAN dari input POST
            'gambar'  => $gambar,
        ]);

        if ($id === false) {
            hapus_upload($gambar, 'sampul');

            return redirect()->to('/buku-saya/tambah')->withInput()
                ->with('error', 'Buku gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to('/buku-saya')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('buku_saya/form', [
            'buku'     => $this->bukuMilikSaya($id),
            'kategori' => $this->daftarKategori(),
        ]);
    }

    public function update(int $id)
    {
        $buku = $this->bukuMilikSaya($id);

        $file    = $this->request->getFile('sampul');
        $adaFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        $errors = $this->periksa($adaFile);
        if ($errors !== []) {
            return redirect()->to('/buku-saya/' . $id . '/edit')->withInput()->with('errors', $errors);
        }

        $data = $this->dataForm(); // user_id tidak ikut diubah

        // Simpan gambar baru dulu; gambar lama dihapus setelah database berhasil diperbarui
        $gambarBaru = $adaFile ? simpan_upload($file, 'sampul', 600, 800) : null;
        if ($gambarBaru !== null) {
            $data['gambar'] = $gambarBaru;
        }

        if (! (new ProductModel())->update($id, $data)) {
            hapus_upload($gambarBaru, 'sampul');

            return redirect()->to('/buku-saya/' . $id . '/edit')->withInput()
                ->with('error', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }

        if ($gambarBaru !== null) {
            hapus_upload($buku['gambar'] ?? null, 'sampul');
        }

        return redirect()->to('/buku-saya')->with('success', 'Buku berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $buku = $this->bukuMilikSaya($id);

        try {
            $ok = (new ProductModel())->delete($id);
        } catch (\Throwable $e) {
            log_message('error', 'Hapus buku gagal: ' . $e->getMessage());
            $ok = false;
        }

        if (! $ok) {
            return redirect()->to('/buku-saya')
                ->with('error', 'Buku tidak bisa dihapus karena masih terkait data lain.');
        }

        hapus_upload($buku['gambar'] ?? null, 'sampul');

        return redirect()->to('/buku-saya')->with('success', 'Buku berhasil dihapus.');
    }

    // Ambil buku HANYA jika milik user yang login. Kalau bukan, tampil 404
    // (bukan 403, supaya orang lain tidak tahu buku itu ada).
    private function bukuMilikSaya(int $id): array
    {
        $buku = (new ProductModel())
            ->where('id', $id)
            ->where('user_id', (int) session()->get('user_id'))
            ->first();

        if ($buku === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $buku;
    }

    private function daftarKategori(): array
    {
        return db_connect()->table('categories')->orderBy('nama_kategori')->get()->getResultArray();
    }

    // Hanya kolom yang boleh diisi dari form. user_id dan gambar diatur terpisah.
    private function dataForm(): array
    {
        return [
            'nama_buku'   => trim((string) $this->request->getPost('nama_buku')),
            'penulis'     => trim((string) $this->request->getPost('penulis')),
            'category_id' => (int) $this->request->getPost('category_id'),
            'harga'       => (int) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')),
        ];
    }

    // Validasi di server. Mengembalikan daftar error (kosong jika lolos).
    private function periksa(bool $adaSampul): array
    {
        $rules = [
            'nama_buku'   => 'required|min_length[3]|max_length[150]',
            'penulis'     => 'required|min_length[2]|max_length[100]',
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'harga'       => 'required|is_natural_no_zero|less_than_equal_to[100000000]',
            'stok'        => 'required|is_natural|less_than_equal_to[100000]',
            'deskripsi'   => 'permit_empty|max_length[2000]',
        ];

        if ($adaSampul) {
            $rules['sampul'] = 'uploaded[sampul]|is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/png,image/webp]|max_size[sampul,1024]';
        }

        $pesan = [
            'nama_buku' => [
                'required'   => 'Nama buku wajib diisi.',
                'min_length' => 'Nama buku minimal 3 karakter.',
                'max_length' => 'Nama buku maksimal 150 karakter.',
            ],
            'penulis' => [
                'required'   => 'Nama penulis wajib diisi.',
                'min_length' => 'Nama penulis minimal 2 karakter.',
                'max_length' => 'Nama penulis maksimal 100 karakter.',
            ],
            'category_id' => [
                'required'           => 'Kategori wajib dipilih.',
                'is_natural_no_zero' => 'Kategori tidak valid.',
                'is_not_unique'      => 'Kategori tidak ditemukan.',
            ],
            'harga' => [
                'required'           => 'Harga wajib diisi.',
                'is_natural_no_zero' => 'Harga harus berupa angka bulat lebih dari 0.',
                'less_than_equal_to' => 'Harga terlalu besar (maksimal Rp 100.000.000).',
            ],
            'stok' => [
                'required'           => 'Stok wajib diisi.',
                'is_natural'         => 'Stok harus berupa angka bulat, minimal 0.',
                'less_than_equal_to' => 'Stok terlalu besar (maksimal 100.000).',
            ],
            'deskripsi' => [
                'max_length' => 'Deskripsi maksimal 2000 karakter.',
            ],
            'sampul' => [
                'uploaded' => 'Sampul gagal diunggah. Pastikan ukurannya di bawah 1 MB.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Format sampul harus JPG, PNG, atau WebP.',
                'max_size' => 'Ukuran sampul maksimal 1 MB.',
            ],
        ];

        return $this->validate($rules, $pesan) ? [] : $this->validator->getErrors();
    }
}