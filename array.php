<?php

// //array numaric yang dimana indexnya adalah angka
// $days = ["sunday", "monday", "tuesday", "thursday", "friday", "saturday"];

// //menampilkan satu data 
// //echo $days[5];

// //menampilkan semua data sekaligus
// foreach ($days as $hari){
//     echo "$hari <br>";
// }

//array asosiatif yang dimana indexnya
//dapat kita beri nama sendiri
$siswa = [
    "nama" => "cipengg",
    "nisn" => "0081109",
    "jurusan" => "RPL",
    "alamat" => "pulau gambar",
];

//menampilkan satu data
//echo $siswa ["nama"];

//menampilkan semua data sekaligus
foreach ($siswa as $siswi) {
    echo "$siswi<br>"; 
}
?>