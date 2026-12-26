<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $helpers = ['form'];

    public function index()
    {
        return view('auth/login', ['captchaSoal' => $this->buatCaptcha()]);
    }

    public function attempt()
    {
        // 1. Batasi percobaan login: maks 5 kali per menit per alamat IP
        $throttler = service('throttler');
        $ipKey     = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $this->request->getIPAddress());
        if ($throttler->check('login_' . $ipKey, 5, MINUTE) === false) {
            return redirect()->to('/login')->withInput()
                ->with('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . $throttler->getTokenTime() . ' detik.');
        }

        // 2. Validasi bentuk input
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
            'captcha'  => 'required',
        ];
        $pesan = [
            'email'    => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.'],
            'password' => ['required' => 'Password wajib diisi.'],
            'captcha'  => ['required' => 'Kode CAPTCHA wajib diisi.'],
        ];
        if (! $this->validate($rules, $pesan)) {
            return redirect()->to('/login')->withInput()->with('errors', $this->validator->getErrors());
        }

        // 3. Cek CAPTCHA (kode benar di session hanya berlaku sekali, peka huruf besar/kecil)
        $kodeBenar = session()->get('captcha_jawaban');
        session()->remove('captcha_jawaban');
        $kodeUser = trim((string) $this->request->getPost('captcha'));
        if (! is_string($kodeBenar) || $kodeUser === '' || ! hash_equals($kodeBenar, $kodeUser)) {
            return redirect()->to('/login')->withInput()->with('error', 'Kode CAPTCHA salah. Silakan coba lagi.');
        }

        // 4. Cari user + cocokkan password
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $user  = (new UserModel())->where('email', $email)->first();

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            // Pesan SAMA untuk "email tidak ada" dan "password salah"
            return redirect()->to('/login')->withInput()->with('error', 'Email atau password salah.');
        }

        // 5. Berhasil: ganti ID sesi (cegah session fixation), lalu simpan data seperlunya
        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'nama'      => $user['nama'],
            'role'      => $user['role'],
            'foto'      => $user['foto'] ?? null,
        ]);

        $tujuan = session()->get('url_tujuan') ?? '/dashboard';
        session()->remove('url_tujuan');

        return redirect()->to($tujuan)->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function register()
    {
        return view('auth/register', ['captchaSoal' => $this->buatCaptcha()]);
    }

    public function store()
    {
        $rules = [
            'nama'             => 'required|min_length[3]|max_length[100]',
            'alamat'           => 'required|min_length[5]|max_length[255]',
            'email'            => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'telepon'          => 'required|max_length[20]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        // Foto bersifat opsional, tetapi jika dipilih harus lolos pemeriksaan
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
                'is_unique'   => 'Email sudah terdaftar. Gunakan email lain.',
                'max_length'  => 'Email maksimal 120 karakter.',
            ],
            'telepon' => [
                'required'   => 'Nomor telepon wajib diisi.',
                'max_length' => 'Nomor telepon terlalu panjang.',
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
                'uploaded' => 'Foto gagal diunggah. Pastikan ukurannya di bawah 2 MB.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Format foto harus JPG, PNG, atau WebP.',
                'max_size' => 'Ukuran foto maksimal 2 MB.',
            ],
        ];

        $valid  = $this->validate($rules, $pesan);
        $errors = $valid ? [] : $this->validator->getErrors();

        // Format nomor telepon (dibersihkan dulu dari spasi, strip, titik, dan tanda kurung)
        $telepon = preg_replace('/[\s\-\.\(\)]/', '', (string) $this->request->getPost('telepon'));
        if (! isset($errors['telepon']) && ! telepon_valid($telepon)) {
            $errors['telepon'] = 'Nomor telepon tidak valid. Contoh: 081234567890.';
        }

        // CAPTCHA: kode benar disimpan di session server dan hanya berlaku sekali
        $kodeBenar = session()->get('captcha_jawaban');
        session()->remove('captcha_jawaban');
        $kodeUser = trim((string) $this->request->getPost('captcha'));
        if (! is_string($kodeBenar) || $kodeUser === '' || ! hash_equals($kodeBenar, $kodeUser)) {
            $errors['captcha'] = 'Kode CAPTCHA salah. Silakan coba lagi.';
        }

        if ($errors !== []) {
            return redirect()->to('/register')->withInput()->with('errors', $errors);
        }

        // Simpan foto (jika ada), lalu simpan akun
        $namaFoto = $adaFoto ? simpan_upload($file, 'profil', 600) : null;

        $id = (new UserModel())->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'alamat'   => trim((string) $this->request->getPost('alamat')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'telepon'  => $telepon,
            'foto'     => $namaFoto,
            'password' => (string) $this->request->getPost('password'), // di-hash otomatis oleh UserModel
            'role'     => 'user', // dipaksa 'user'; JANGAN ambil dari input POST
        ]);

        if ($id === false) {
            hapus_upload($namaFoto, 'profil');

            return redirect()->to('/register')->withInput()
                ->with('error', 'Akun gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }

    // Kode 5 huruf acak; kode asli disimpan di session server, bukan di halaman
    private function buatCaptcha(): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz';
        $kode  = '';

        for ($i = 0; $i < 5; $i++) {
            $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
        }

        session()->set('captcha_jawaban', $kode);

        return $kode;
    }
}