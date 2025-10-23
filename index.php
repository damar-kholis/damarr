<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Biodata Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            /* gunakan kembali background dinosaurus yang pernah ditambahkan */
            background-image: url('ChatGPT Image 23 Okt 2025, 08.36.54.png');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            margin: 0;
            padding: 0;
            color: #ffffff;
        }
        /* overlay untuk keterbacaan */
        .page-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.55); pointer-events: none; z-index: 0; }
        .container { position: relative; z-index: 1; }
        .container {
            width: 450px;
            /* semi-transparan supaya background terlihat namun tetap kontras */
            background: rgba(255, 255, 255, 0);
            color: #fffdfdff; /* pastikan teks di panel berwarna gelap */
            margin: 50px auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 1);
            border: 1px solid rgba(38, 85, 31, 0.81);
            backdrop-filter: blur;
        }
        h2 {
            text-align: center;
            color: #ffffffff;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #ffffffff;
        }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid rgba(0,0,0,0.12);
            margin-top: 5px;
            background: rgba(0, 0, 0, 0.9);
            color: #ffffffff;
        }
        input[type="radio"] {
            width: auto;
        }
        .btn {
            width: 100%;
            padding: 10px;
            background: #275b2fff;
            color: white;
            border: none;
            border-radius: 8px;
            margin-top: 15px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #296f2fff;
        }
        .hasil {
            margin-top: 20px;
            padding: 15px;
            background: #000000ff;
            border-radius: 10px;
            color: #ffffffff;
        }
    </style>
</head>
<body>

<div class="page-overlay"></div>

<div class="container">
    <h2>Form Biodata</h2>
    <form method="POST">
        <label>Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" required>

    <label>Hobi:</label>
    <input type="text" name="hobi" required>

        <label>Jenis Kelamin:</label>
        <input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki
        <input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan

        <label>Alamat:</label>
        <textarea name="alamat" rows="3" required></textarea>

        <label>Agama:</label>
        <select name="agama" required>
            <option value="">-- Pilih Agama --</option>
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Katolik">Katolik</option>
            <option value="Hindu">Hindu</option>
            <option value="Buddha">Buddha</option>
            <option value="Konghucu">Konghucu</option>
        </select>

        <input type="submit" class="btn" name="btn_submit" value="Kirim">
    </form>

    <?php
    if (isset($_POST['btn_submit'])) {
    $nama = $_POST['nama_lengkap'];
    $hobi = $_POST['hobi'];
        $jk = $_POST['jenis_kelamin'];
        $alamat = $_POST['alamat'];
        $agama = $_POST['agama'];

        echo "<div class='hasil'>";
        echo "<h3>Hasil Biodata:</h3>";
        echo "<p><strong>Nama Lengkap:</strong> $nama</p>";
    echo "<p><strong>Hobi:</strong> $hobi</p>";
        echo "<p><strong>Jenis Kelamin:</strong> $jk</p>";
        echo "<p><strong>Alamat:</strong> $alamat</p>";
        echo "<p><strong>Agama:</strong> $agama</p>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
