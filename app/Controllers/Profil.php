<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{
    protected $helpers = ['form'];

    // Halaman lihat profil (hanya baca)
    public function index()
    {
        $akun = (new UserModel())->find((int) session()->get('user_id'));

        if ($akun === null) {
            return $this->akunHilang();
        }

        return view('profil/index', ['akun' => $akun]);
    }

    // Form edit profil
    public function edit()
    {
        $akun = (new UserModel())->find((int) session()->get('user_id'));

        if ($akun === null) {
            return $this->akunHilang();
        }

        return view('profil/edit', ['akun' => $akun]);
    }

    public function update()
    {
        // ID diambil dari session, bukan dari form/URL: user hanya bisa mengubah akunnya sendiri
        $uid   = (int) session()->get('user_id');
        $model = new UserModel();
        $akun  = $model->find($uid);

        if ($akun === null) {
            return $this->akunHilang();
        }

        $rules = [
            'nama'    => 'required|min_length[3]|max_length[100]',
            'alamat'  => 'required|min_length[5]|max_length[255]',
            'email'   => 'required|valid_email|max_length[120]|is_unique[users.email,id,' . $uid . ']',
            'telepon' => 'required|max_length[20]',
        ];

        // Foto opsional; jika dipilih harus lolos pemeriksaan
        $file    = $this->request->getFile('foto');
        $adaFoto = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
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
            'foto' => [
                'uploaded' => 'Foto gagal diunggah. Pastikan ukurannya di bawah 1 MB.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Format foto harus JPG, PNG, atau WebP.',
                'max_size' => 'Ukuran foto maksimal 1 MB.',
            ],
        ];

        $valid  = $this->validate($rules, $pesan);
        $errors = $valid ? [] : $this->validator->getErrors();

        $telepon = preg_replace('/[\s\-\.\(\)]/', '', (string) $this->request->getPost('telepon'));
        if (! isset($errors['telepon']) && ! telepon_valid($telepon)) {
            $errors['telepon'] = 'Nomor telepon tidak valid. Contoh: 081234567890.';
        }

        if ($errors !== []) {
            return redirect()->to('/profil/edit')->withInput()->with('errors', $errors);
        }

        // Role, password, dan ID sengaja tidak diambil dari form ini
        $data = [
            'nama'    => trim((string) $this->request->getPost('nama')),
            'alamat'  => trim((string) $this->request->getPost('alamat')),
            'email'   => strtolower(trim((string) $this->request->getPost('email'))),
            'telepon' => $telepon,
        ];

        // Simpan foto baru dulu; foto lama dihapus setelah database berhasil diperbarui
        $fotoBaru = $adaFoto ? simpan_upload($file, 'profil', 600) : null;
        if ($fotoBaru !== null) {
            $data['foto'] = $fotoBaru;
        }

        if (! $model->update($uid, $data)) {
            hapus_upload($fotoBaru, 'profil');

            return redirect()->to('/profil/edit')->withInput()
                ->with('error', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }

        if ($fotoBaru !== null) {
            hapus_upload($akun['foto'] ?? null, 'profil');
        }

        // Samakan data di session agar sidebar dan navbar langsung berubah
        session()->set([
            'nama' => $data['nama'],
            'foto' => $fotoBaru ?? ($akun['foto'] ?? null),
        ]);

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function password()
    {
        $uid = (int) session()->get('user_id');

        // Batasi percobaan: maks 5 kali per menit per akun
        $throttler = service('throttler');
        if ($throttler->check('pw_' . $uid, 5, MINUTE) === false) {
            return redirect()->to('/profil/edit')
                ->with('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . $throttler->getTokenTime() . ' detik.');
        }

        $rules = [
            'password_lama'         => 'required',
            'password_baru'         => 'required|min_length[8]|max_length[72]',
            'password_baru_confirm' => 'required|matches[password_baru]',
        ];
        $pesan = [
            'password_lama' => ['required' => 'Password lama wajib diisi.'],
            'password_baru' => [
                'required'   => 'Password baru wajib diisi.',
                'min_length' => 'Password baru minimal 8 karakter.',
                'max_length' => 'Password baru maksimal 72 karakter.',
            ],
            'password_baru_confirm' => [
                'required' => 'Konfirmasi password baru wajib diisi.',
                'matches'  => 'Konfirmasi password tidak sama dengan password baru.',
            ],
        ];

        // Tanpa withInput(): isi kolom password tidak dikembalikan ke form
        if (! $this->validate($rules, $pesan)) {
            return redirect()->to('/profil/edit')->with('errors', $this->validator->getErrors());
        }

        $akun = (new UserModel())->find($uid);
        if ($akun === null) {
            return $this->akunHilang();
        }

        $lama = (string) $this->request->getPost('password_lama');
        $baru = (string) $this->request->getPost('password_baru');

        if (! password_verify($lama, $akun['password'])) {
            return redirect()->to('/profil/edit')->with('errors', ['password_lama' => 'Password lama salah.']);
        }

        if ($lama === $baru) {
            return redirect()->to('/profil/edit')
                ->with('errors', ['password_baru' => 'Password baru tidak boleh sama dengan password lama.']);
        }

        // Di-hash di sini langsung agar tidak bergantung pada callback model (hindari hash ganda)
        $ok = db_connect()->table('users')
            ->where('id', $uid)
            ->update(['password' => password_hash($baru, PASSWORD_DEFAULT)]);

        if (! $ok) {
            return redirect()->to('/profil/edit')->with('error', 'Password gagal diganti. Silakan coba lagi.');
        }

        // Ganti ID sesi setelah perubahan kredensial
        session()->regenerate();

        return redirect()->to('/profil')->with('success', 'Password berhasil diganti.');
    }

    private function akunHilang()
    {
        session()->destroy();

        return redirect()->to('/login')->with('error', 'Akun tidak ditemukan. Silakan login ulang.');
    }
}