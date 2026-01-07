<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kontak - PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📬 Form Kontak</h1>
        <p class="subtitle">Kirimkan pesan Anda kepada kami</p>

        <div class="info-box">
            <p><strong>Ketentuan:</strong></p>
            <p>• Nama minimal 3 karakter<br>• Pesan minimal 10 karakter</p>
        </div>

        <!-- PENTING: action="process.php" method="POST" -->
        <form action="process.php" method="POST">
            <div class="form-group">
                <label for="name">Nama Lengkap:</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Masukkan nama Anda"
                    required
                >
            </div>

            <div class="form-group">
                <label for="message">Pesan:</label>
                <textarea 
                    id="message" 
                    name="message" 
                    placeholder="Tuliskan pesan Anda di sini..."
                    required
                ></textarea>
            </div>

            <button type="submit">Kirim Pesan</button>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>