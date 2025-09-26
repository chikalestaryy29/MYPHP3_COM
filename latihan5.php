<?php
// Data guru
$guru = [
    ["nama" => "vira anggraini", "nip" => "00056", "mapel" => "Matematika", "hp" => "081234567890", "email" => "andi@example.com"],
    ["nama" => "tiara anggraini", "nip" => "0087", "mapel" => "Bahasa Inggris", "hp" => "082345678901", "email" => "budi@example.com"],
    ["nama" => "rodiah", "nip" => "002378", "mapel" => "Fisika", "hp" => "083456789012", "email" => "citra@example.com"],
    ["nama" => "Dewi Kartika", "nip" => "00782", "mapel" => "Kimia", "hp" => "084567890123", "email" => "dewi@example.com"],
    ["nama" => "joko", "nip" => "0081", "mapel" => "Biologi", "hp" => "085678901234", "email" => "eko@example.com"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>
</head>
<body>
    <h2>Data Guru</h2>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Mata Pelajaran</th>
            <th>No Handphone</th>
            <th>Email</th>
        </tr>

        <?php
        $no = 1;
        foreach ($guru as $data) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $data['nama'] . "</td>";
            echo "<td>" . $data['nip'] . "</td>";
            echo "<td>" . $data['mapel'] . "</td>";
            echo "<td>" . $data['hp'] . "</td>";
            echo "<td>" . $data['email'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
