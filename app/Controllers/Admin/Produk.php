<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Produk extends BaseController
{
    protected $helpers = ['form'];

    // Daftar semua buku + pencarian judul/penulis + filter kategori
    public function index()
    {
        $cari   = trim((string) $this->request->getGet('q'));
        $filter = (int) $this->request->getGet('kategori');

        $model = new ProductModel();
        $model->withDetail();

        if ($cari !== '') {
            $model->groupStart()
                ->like('products.nama_buku', $cari)
                ->orLike('products.penulis', $cari)
                ->groupEnd();
        }

        if ($filter > 0) {
            $model->where('products.category_id', $filter);
        }

        $produk = $model->orderBy('products.created_at', 'DESC')->paginate(10);

        return view('admin_produk/index', [
            'produk'   => $produk,
            'pager'    => $model->pager,
            'cari'     => $cari,
            'filter'   => $filter,
            'kategori' => $this->daftarKategori(),
        ]);
    }
    
    public function tambah()
    {
        return view('admin_produk/form', [
            'produk'   => null,
            'kategori' => $this->daftarKategori(),
            'penjual'  => $this->daftarPenjual(),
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
            return redirect()->to('/admin/produk/tambah')->withInput()->with('errors', $errors);
        }

        $gambar = $adaFile ? simpan_upload($file, 'sampul', 600, 800) : null;

        $id = (new ProductModel())->insert($this->dataForm() + ['gambar' => $gambar]);

        if ($id === false) {
            hapus_upload($gambar, 'sampul');

            return redirect()->to('/admin/produk/tambah')->withInput()
                ->with('error', 'Buku gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to('/admin/produk')->with('success', 'Buku berhasil ditambahkan.');
    }


    public function edit(int $id)
    {
        return view('admin_produk/form', [
            'produk'   => $this->cariProduk($id),
            'kategori' => $this->daftarKategori(),
            'penjual'  => $this->daftarPenjual(),
        ]);
    }

    public function update(int $id)
    {
        $produk = $this->cariProduk($id);

        $file    = $this->request->getFile('sampul');
        $adaFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        $errors = $this->periksa($adaFile);
        if ($errors !== []) {
            return redirect()->to('/admin/produk/' . $id . '/edit')->withInput()->with('errors', $errors);
        }

        $data = $this->dataForm();

        // Simpan gambar baru dulu; gambar lama dihapus setelah database berhasil diperbarui
        $gambarBaru = $adaFile ? simpan_upload($file, 'sampul', 600, 800) : null;
        if ($gambarBaru !== null) {
            $data['gambar'] = $gambarBaru;
        }

        if (! (new ProductModel())->update($id, $data)) {
            hapus_upload($gambarBaru, 'sampul');

            return redirect()->to('/admin/produk/' . $id . '/edit')->withInput()
                ->with('error', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }

        if ($gambarBaru !== null) {
            hapus_upload($produk['gambar'] ?? null, 'sampul');
        }

        return redirect()->to('/admin/produk')->with('success', 'Buku berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $produk = $this->cariProduk($id);

        try {
            $ok = (new ProductModel())->delete($id);
        } catch (\Throwable $e) {
            log_message('error', 'Hapus buku gagal: ' . $e->getMessage());
            $ok = false;
        }

        if (! $ok) {
            return redirect()->to('/admin/produk')
                ->with('error', 'Buku tidak bisa dihapus karena masih terkait data lain.');
        }

        hapus_upload($produk['gambar'] ?? null, 'sampul');

        return redirect()->to('/admin/produk')
            ->with('success', 'Buku "' . $produk['nama_buku'] . '" berhasil dihapus.');
    }

    private function cariProduk(int $id): array
    {
        $produk = (new ProductModel())->find($id);

        if ($produk === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $produk;
    }

    private function daftarKategori(): array
    {
        return db_connect()->table('categories')->orderBy('nama_kategori')->get()->getResultArray();
    }

    private function daftarPenjual(): array
    {
        return db_connect()->table('users')->select('id, nama, email')->orderBy('nama')->get()->getResultArray();
    }

    // Kolom yang boleh diisi dari form. Gambar diatur terpisah.
    private function dataForm(): array
    {
        return [
            'nama_buku'   => trim((string) $this->request->getPost('nama_buku')),
            'penulis'     => trim((string) $this->request->getPost('penulis')),
            'user_id'     => (int) $this->request->getPost('user_id'),
            'category_id' => (int) $this->request->getPost('category_id'),
            'kondisi'     => (string) $this->request->getPost('kondisi'),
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
            'user_id'     => 'required|is_natural_no_zero|is_not_unique[users.id]',
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'kondisi'     => 'required|in_list[baru,bekas]',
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
            'user_id' => [
                'required'           => 'Penjual wajib dipilih.',
                'is_natural_no_zero' => 'Penjual tidak valid.',
                'is_not_unique'      => 'Penjual tidak ditemukan.',
            ],
            'category_id' => [
                'required'           => 'Kategori wajib dipilih.',
                'is_natural_no_zero' => 'Kategori tidak valid.',
                'is_not_unique'      => 'Kategori tidak ditemukan.',
            ],
            'kondisi' => [
                'required' => 'Kondisi wajib dipilih.',
                'in_list'  => 'Kondisi harus baru atau bekas.',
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