<?php
// Data guru
$guru = [
    [
        "nama" => "redho arimeratno",
        "nip" => "19800",
        "mapel" => "pengembangan web",
        "hp" => "08120590856",
        "email" => "redho@gmail.com"
    ],
    [
        "nama" => "rodiah akhfani nst",
        "nip" => "19800",
        "mapel" => "pemograman web",
        "hp" => "081234567890",
        "email" => "rodiah@example.com"
    ],
    [
        "nama" => "erwin",
        "nip" => "10988",
        "mapel" => "basis data",
        "hp" => "081234567890",
        "email" => "erwin @gmail.com"
    ],
    [
        "nama" => "erna wiranda",
        "nip" => "19810",
        "mapel" => "PPKN",
        "hp" => "081345678901",
        "email" => "erna@gmail.com"
    ],
    [
        "nama" => "DIAN anggraini",
        "nip" => "19820",
        "mapel" => "pemograman web",
        "hp" => "081456789012",
        "email" => "dian@gmail.com"
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Tabel Data Guru</h2>

    <table>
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