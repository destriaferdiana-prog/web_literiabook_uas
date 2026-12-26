<?php

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('bintang')) {
    function bintang(float $rating): string
    {
        $r    = round($rating * 2) / 2;
        $html = '<span class="stars" title="' . number_format($rating, 1) . ' dari 5">';

        for ($i = 1; $i <= 5; $i++) {
            if ($r >= $i) {
                $html .= '<i class="bi bi-star-fill"></i>';
            } elseif ($r >= $i - 0.5) {
                $html .= '<i class="bi bi-star-half"></i>';
            } else {
                $html .= '<i class="bi bi-star"></i>';
            }
        }

        return $html . '</span>';
    }
}

if (! function_exists('url_sampul')) {
    // Alamat gambar sampul: dari galeri (img/...) atau dari unggahan (uploads/sampul/...)
    function url_sampul(string $gambar): string
    {
        if (str_starts_with($gambar, 'img/')) {
            return base_url(implode('/', array_map('rawurlencode', explode('/', $gambar))));
        }

        return base_url('uploads/sampul/' . rawurlencode($gambar));
    }
}

if (! function_exists('cover_html')) {
    function cover_html(array $b): string
    {
        $judul = esc($b['nama_buku']);

        if (! empty($b['gambar'])) {
            return '<img src="' . url_sampul($b['gambar']) . '" alt="Sampul ' . $judul . '" loading="lazy">';
        }

        $warna = ((int) $b['id']) % 6;

        return '<div class="cover-ph cover-ph-' . $warna . '"><i class="bi bi-book"></i>'
            . '<strong>' . $judul . '</strong><small>' . esc($b['penulis']) . '</small></div>';
    }
}

if (! function_exists('simpan_upload')) {
    function simpan_upload(\CodeIgniter\HTTP\Files\UploadedFile $file, string $folder, ?int $lebar = null, ?int $tinggi = null): string
    {
        $nama = $file->getRandomName();
        $file->move(FCPATH . 'uploads/' . $folder, $nama);

        if ($lebar !== null) {
            $path = FCPATH . 'uploads/' . $folder . '/' . $nama;

            try {
                $gambar = \Config\Services::image()->withFile($path);

                if ($tinggi === null) {
                    $ukuran = @getimagesize($path);
                    $sisi   = $ukuran !== false ? min($lebar, $ukuran[0], $ukuran[1]) : $lebar;
                    $gambar->fit($sisi, $sisi, 'center')->save($path, 90);
                } else {
                    $ukuran = @getimagesize($path);
                    if ($ukuran !== false && ($ukuran[0] > $lebar || $ukuran[1] > $tinggi)) {
                        $gambar->resize($lebar, $tinggi, true, 'auto')->save($path, 85);
                    }
                }
            } catch (\Throwable $e) {
                log_message('error', 'Resize gambar gagal: ' . $e->getMessage());
            }
        }

        return $nama;
    }
}

if (! function_exists('hapus_upload')) {
    function hapus_upload(?string $nama, string $folder): void
    {
        // Gambar galeri (img/...) adalah aset bawaan, jangan pernah dihapus
        if (! empty($nama) && ! str_starts_with($nama, 'img/')) {
            $path = FCPATH . 'uploads/' . $folder . '/' . basename($nama);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
if (! function_exists('telepon_valid')) {
    // Nomor Indonesia: 08xxxxxxxxxx, 628xxxxxxxxxx, atau +628xxxxxxxxxx (total 10-14 digit)
    function telepon_valid(string $nomor): bool
    {
        return (bool) preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $nomor);
    }
}

if (! function_exists('url_wa')) {
    // Ubah nomor telepon Indonesia menjadi link WhatsApp (https://wa.me/628...)
    function url_wa(?string $nomor, string $pesan = ''): string
    {
        $digit = preg_replace('/\D+/', '', (string) $nomor);
        if ($digit === '') {
            return '';
        }

        if (str_starts_with($digit, '0')) {
            $digit = '62' . substr($digit, 1);
        } elseif (str_starts_with($digit, '8')) {
            $digit = '62' . $digit;
        }

        $url = 'https://wa.me/' . $digit;
        if ($pesan !== '') {
            $url .= '?text=' . rawurlencode($pesan);
        }

        return $url;
    }
}