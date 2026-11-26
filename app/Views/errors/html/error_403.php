
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
            color: #1f2937;
        }
        .card {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 32px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }
        h1 {
            margin-top: 0;
            font-size: 28px;
        }
        p {
            color: #4b5563;
            margin-bottom: 20px;
        }
        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>403 - Akses Ditolak</h1>
        <p>Akun Anda tidak memiliki hak untuk membuka halaman ini.</p>
        <a href="<?= site_url('dashboard') ?>">Kembali ke Dashboard</a>
    </div>
</body>
</html>