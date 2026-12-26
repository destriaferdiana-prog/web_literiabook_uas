<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pengguna extends BaseController
{
    protected $helpers = ['form'];

    // Daftar pengguna + pencarian nama/email
    public function index()
    {
        $cari  = trim((string) $this->request->getGet('q'));
        $model = new UserModel();

        if ($cari !== '') {
            $model->groupStart()->like('nama', $cari)->orLike('email', $cari)->groupEnd();
        }

        $users = $model->orderBy('id', 'ASC')->paginate(10);

        return view('admin/index', [
            'users' => $users,
            'pager' => $model->pager,
            'cari'  => $cari,
        ]);
    }

    public function tambah()
    {
        return view('admin/form', ['akun' => null]);
    }

    public function simpan()
    {
        $file    = $this->request->getFile('foto');
        $adaFoto = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        $errors = $this->periksa(null, $adaFoto);
        if ($errors !== []) {
            return redirect()->to('/admin/pengguna/tambah')->withInput()->with('errors', $errors);
        }

        $foto = $adaFoto ? simpan_upload($file, 'profil', 600) : null;

        $id = (new UserModel())->insert($this->dataDasar() + [
            'foto'     => $foto,
            'password' => (string) $this->request->getPost('password'), // di-hash otomatis oleh UserModel
            'role'     => (string) $this->request->getPost('role'),     // sudah divalidasi: admin atau user
        ]);

        if ($id === false) {
            hapus_upload($foto, 'profil');

            return redirect()->to('/admin/pengguna/tambah')->withInput()
                ->with('error', 'Pengguna gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/form', ['akun' => $this->cariAkun($id)]);
    }

    public function update(int $id)
    {
        $akun = $this->cariAkun($id);

        $file    = $this->request->getFile('foto');
        $adaFoto = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        $errors = $this->periksa($id, $adaFoto);
        if ($errors !== []) {
            return redirect()->to('/admin/pengguna/' . $id . '/edit')->withInput()->with('errors', $errors);
        }

        // Role tidak ikut diubah di sini; perubahan role lewat ubahRole()
        $data = $this->dataDasar();

        // Simpan foto baru dulu; foto lama dihapus setelah database berhasil diperbarui
        $fotoBaru = $adaFoto ? simpan_upload($file, 'profil', 600) : null;
        if ($fotoBaru !== null) {
            $data['foto'] = $fotoBaru;
        }

        if (! (new UserModel())->update($id, $data)) {
            hapus_upload($fotoBaru, 'profil');

            return redirect()->to('/admin/pengguna/' . $id . '/edit')->withInput()
                ->with('error', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }

        // Password diganti hanya jika kolomnya diisi. Di-hash langsung di sini
        // agar tidak terkena hash ganda dari callback model.
        $passwordBaru = (string) $this->request->getPost('password');
        if ($passwordBaru !== '') {
            db_connect()->table('users')->where('id', $id)
                ->update(['password' => password_hash($passwordBaru, PASSWORD_DEFAULT)]);
        }

        if ($fotoBaru !== null) {
            hapus_upload($akun['foto'] ?? null, 'profil');
        }

        // Kalau admin mengedit akunnya sendiri, samakan data di session
        if ($id === (int) session()->get('user_id')) {
            session()->set([
                'nama' => $data['nama'],
                'foto' => $fotoBaru ?? ($akun['foto'] ?? null),
            ]);
        }

        return redirect()->to('/admin/pengguna')->with('success', 'Data pengguna berhasil diperbarui.');
    }
    // Form reset password untuk pengguna yang lupa password
    public function password(int $id)
    {
        return view('admin/password', ['akun' => $this->cariAkun($id)]);
    }

    public function simpanPassword(int $id)
    {
        $akun = $this->cariAkun($id);

        $rules = [
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        $pesan = [
            'password' => [
                'required'   => 'Password baru wajib diisi.',
                'min_length' => 'Password minimal 8 karakter.',
                'max_length' => 'Password maksimal 72 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak sama dengan password.',
            ],
        ];

        // Tanpa withInput(): isi kolom password tidak dikembalikan ke form
        if (! $this->validate($rules, $pesan)) {
            return redirect()->to('/admin/pengguna/' . $id . '/password')->with('errors', $this->validator->getErrors());
        }

        // Di-hash langsung di sini agar tidak terkena hash ganda dari callback model
        db_connect()->table('users')->where('id', $id)->update([
            'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/pengguna')
            ->with('success', 'Password ' . $akun['nama'] . ' berhasil direset.');
    }

    public function ubahRole(int $id)
    {
        $akun = $this->cariAkun($id);
        $role = (string) $this->request->getPost('role');

        if (! in_array($role, ['admin', 'user'], true)) {
            return redirect()->to('/admin/pengguna')->with('error', 'Role tidak valid.');
        }

        // Admin tidak boleh menurunkan role akunnya sendiri
        if ($id === (int) session()->get('user_id') && $role !== 'admin') {
            return redirect()->to('/admin/pengguna')->with('error', 'Anda tidak bisa menurunkan role akun Anda sendiri.');
        }

        if ($akun['role'] === $role) {
            return redirect()->to('/admin/pengguna')->with('success', 'Role tidak berubah.');
        }

        db_connect()->table('users')->where('id', $id)
            ->update(['role' => $role, 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('/admin/pengguna')
            ->with('success', 'Role ' . $akun['nama'] . ' diubah menjadi ' . $role . '.');
    }

    public function hapus(int $id)
    {
        $akun = $this->cariAkun($id);

        // Admin tidak boleh menghapus akunnya sendiri
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/pengguna')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        // Pengguna yang masih punya buku tidak dihapus agar tidak ada data yatim
        $jumlahBuku = db_connect()->table('products')->where('user_id', $id)->countAllResults();
        if ($jumlahBuku > 0) {
            return redirect()->to('/admin/pengguna')
                ->with('error', $akun['nama'] . ' masih memiliki ' . $jumlahBuku . ' buku. Hapus atau pindahkan bukunya dulu.');
        }

        try {
            $ok = (new UserModel())->delete($id);
        } catch (\Throwable $e) {
            log_message('error', 'Hapus pengguna gagal: ' . $e->getMessage());
            $ok = false;
        }

        if (! $ok) {
            return redirect()->to('/admin/pengguna')
                ->with('error', 'Pengguna tidak bisa dihapus karena masih terkait data lain.');
        }

        hapus_upload($akun['foto'] ?? null, 'profil');

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna ' . $akun['nama'] . ' berhasil dihapus.');
    }

    private function cariAkun(int $id): array
    {
        $akun = (new UserModel())->find($id);

        if ($akun === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $akun;
    }

    private function teleponBersih(): string
    {
        return preg_replace('/[\s\-\.\(\)]/', '', (string) $this->request->getPost('telepon'));
    }

    // Kolom yang boleh diisi dari form. Role, foto, dan password diatur terpisah.
    private function dataDasar(): array
    {
        return [
            'nama'    => trim((string) $this->request->getPost('nama')),
            'alamat'  => trim((string) $this->request->getPost('alamat')),
            'email'   => strtolower(trim((string) $this->request->getPost('email'))),
            'telepon' => $this->teleponBersih(),
        ];
    }

    // Validasi di server. $id = null berarti tambah baru. Mengembalikan daftar error.
    private function periksa(?int $id, bool $adaFoto): array
    {
        $unikEmail = $id === null ? 'is_unique[users.email]' : 'is_unique[users.email,id,' . $id . ']';
        $password  = (string) $this->request->getPost('password');

        $rules = [
            'nama'    => 'required|min_length[3]|max_length[100]',
            'alamat'  => 'required|min_length[5]|max_length[255]',
            'email'   => 'required|valid_email|max_length[120]|' . $unikEmail,
            'telepon' => 'required|max_length[20]',
        ];

        if ($id === null) {
            $rules['role'] = 'required|in_list[admin,user]';
        }

        // Password wajib saat tambah. Saat edit, hanya diperiksa kalau diisi.
        if ($id === null || $password !== '') {
            $rules['password']         = 'required|min_length[8]|max_length[72]';
            $rules['password_confirm'] = 'required|matches[password]';
        }

        if ($adaFoto) {
            $rules['foto'] = 'uploaded[foto]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,1024]';
        }

        $pesan = [
            'nama' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'alamat' => [
                'required'   => 'Alamat wajib diisi.',
                'min_length' => 'Alamat minimal 5 karakter.',
                'max_length' => 'Alamat maksimal 255 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah dipakai akun lain.',
                'max_length'  => 'Email maksimal 120 karakter.',
            ],
            'telepon' => [
                'required'   => 'Nomor telepon wajib diisi.',
                'max_length' => 'Nomor telepon terlalu panjang.',
            ],
            'role' => [
                'required' => 'Role wajib dipilih.',
                'in_list'  => 'Role harus admin atau user.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 8 karakter.',
                'max_length' => 'Password maksimal 72 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak sama dengan password.',
            ],
            'foto' => [
                'uploaded' => 'Foto gagal diunggah. Pastikan ukurannya di bawah 1 MB.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Format foto harus JPG, PNG, atau WebP.',
                'max_size' => 'Ukuran foto maksimal 1 MB.',
            ],
        ];

        $valid  = $this->validate($rules, $pesan);
        $errors = $valid ? [] : $this->validator->getErrors();

        if (! isset($errors['telepon']) && ! telepon_valid($this->teleponBersih())) {
            $errors['telepon'] = 'Nomor telepon tidak valid. Contoh: 081234567890.';
        }

        return $errors;
    }
}