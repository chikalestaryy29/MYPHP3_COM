<!DOCTYPE html>
<html>
<head>
    <title>Form Penilaian Siswa</title>
</head>
<body>
    <h2>Penilaian Siswa</h2>

    <!-- Form Input Nilai -->
    <form method="post" action=""> 
        <label for="nilai">Masukkan Nilai:</label>
        <input type="number" name="nilai" id="nilai" required> 
        <button type="submit">Cek Hasil</button>
    </form>

    <hr>

    <?php
    // Cek apakah form sudah dikirim
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nilai = $_POST["nilai"];

        // Kondisi if else
        if ($nilai >= 80) {
            echo "<p style='color: green;'>Selamat! Kamu lulus dengan nilai yang sangat baik.</p>";
        } elseif ($nilai >= 60) {
            echo "<p style='color: orange;'>Kamu lulus, tapi perlu lebih giat belajar.</p>";
        } else {
            echo "<p style='color: red;'>Maaf, kamu belum lulus. Tetap semangat!</p>";
        }
    }
    ?>
</body>
</html>
