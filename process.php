<?php
// process.php

// LANGKAH 1: Cek Request Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Error: Method tidak valid. Gunakan POST.');
}

// LANGKAH 2: Tangkap Data dari Form
$name = $_POST['name'] ?? '';
$message = $_POST['message'] ?? '';

// LANGKAH 3: Sanitasi Input (Keamanan)
// htmlspecialchars = mengubah karakter berbahaya menjadi aman
// trim = hapus spasi di awal dan akhir
$name = htmlspecialchars(trim($name), ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars(trim($message), ENT_QUOTES, 'UTF-8');

// LANGKAH 4: Array untuk Menyimpan Error
$errors = [];

// LANGKAH 5: Validasi - Cek Field Kosong
if (empty($name)) {
    $errors[] = 'Nama tidak boleh kosong!';
}

if (empty($message)) {
    $errors[] = 'Pesan tidak boleh kosong!';
}

// LANGKAH 6: Validasi - Cek Panjang Karakter
if (strlen($name) < 3) {
    $errors[] = 'Nama minimal harus 3 karakter!';
}

if (strlen($message) < 10) {
    $errors[] = 'Pesan minimal harus 10 karakter!';
}

// LANGKAH 7: Jika Ada Error, Tampilkan Halaman Error
if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Error - Validasi Gagal</title>
        <link rel="stylesheet" href="style.css">
        <style>
            .error-container {
                background: white;
                padding: 40px;
                border-radius: 15px;
                max-width: 500px;
                margin: 50px auto;
            }
            .error-list {
                background: #fee;
                border-left: 4px solid #e74c3c;
                padding: 15px 20px;
                margin: 20px 0;
            }
            .error-list li {
                color: #c0392b;
                margin: 8px 0;
            }
            .back-button {
                display: inline-block;
                padding: 12px 30px;
                background: #3498db;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <h1 style="color: #e74c3c;">❌ Validasi Gagal!</h1>
            <div class="error-list">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a href="index.php" class="back-button">← Kembali ke Form</a>
        </div>
    </body>
    </html>
    <?php
    exit; // Hentikan eksekusi
}

// LANGKAH 8: Jika Validasi Berhasil, Tampilkan Halaman Sukses
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sukses - Pesan Terkirim</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            max-width: 600px;
            margin: 50px auto;
            text-align: center;
        }
        .success-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        .message-box {
            background: #e8f5e9;
            border-left: 4px solid #27ae60;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
        }
        .back-button {
            display: inline-block;
            padding: 12px 30px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✅</div>
        <h1 style="color: #27ae60;">Pesan Berhasil Terkirim!</h1>
        <div class="message-box">
            <p><strong>Terima kasih <?php echo $name; ?>,</strong></p>
            <p>Pesan Anda: <em><?php echo $message; ?></em></p>
        </div>
        <a href="index.php" class="back-button">← Kirim Pesan Lagi</a>
    </div>
</body>
</html>