<?php

//array asosiatif array didalam array
//$nilai = [20, 46, [67, 53, 62, 94, 11, [33, 49, 51, 82, 35]]]
//echo $nilai [2][5][0];


$students = [
   [
    "nama" => "A",
    "nis"  => "01",
    "jurusan" => "RPL"
   ],

   [
    "nama" => "B",
    "nis"  => "02",
    "jurusan" => "RPL"
   ],

   [
    "nama" => "C",
   "nis"   => "03",
   "jurusan" => "RPL"
   ],

   [
    "nama" => "D",
   "nis"   => "04",
   "jurusan" => "RPL"
   ],
];

//echo $students[1]["nama"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data siswa</title>
</head>
<body>
    <h1>Data Siswa</h1>

    <?php foreach ($students as $s) { ?>
    <ul>
        <li>Nama : <?= $s["nama"]; ?></li>
        <li>Nisn : <?= $s["nis"]; ?></li>
        <li>Jurusan : <?= $s["jurusan"]; ?></li>
    </ul>
     <?php }?>

    <table border="1" cellspacing="0" cellpadding="10" width="30%">
        <tr align="center">
            <th>No</th>
            <th>Nama</th>
            <th>NISN</th>
            <th>Jurusan</th>
    </tr>
     <?php $no=1; ?>
      <?php foreach ($students as $s) { ?>
       <tr align="center">
       <td><?= $no++; ?></td>
       <td><?= $s["nama"]; ?></td>
        <td><?= $s["nis"]; ?></td>
         <td><?= $s["jurusan"]; ?></td>
        <?php }?>
    </table>
</body>
</html>