<?php

// function adalah suatu bentuk progran
// yang dimana dapat kita gunakan berulang kali

//build in function
//echo date ("d-M-Y");

//userdefined function
//membuat function
// function sapaUser ($nama = "user" ,$umur = 0): string{
//     return "selamat datang $nama, umur kamu $umur tahun";
// }

// //memanggil function
// echo sapaUser ( "anggun", 17);
// echo "<br>";
// echo sapaUser ( "bunga", 17);

//function mencari sebuah  penjumlahan
// function penjumlahan ($nilaiA, $nilaiB) {
//     $hasil = $nilaiA + $nilaiB;
//     return $hasil;
// }

// //memanggil function
// echo penjumlahan (20,50);
// echo "<br>";
// echo penjumlahan (100,60);

// buatla sebuah function untuk mencari luas lingkaran dan buatla
// sebuah function untuk mencari luas persegi panjang
// Function menghitung luas lingkaran (pakai diameter)
function luasLingkaran($diameter) {
    $phi = 3.14;
    $jariJari = $diameter / 2;
    return $phi * ($jariJari ** 2);
}

function luasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}


$diameterLingkaran = 16; 
$panjangPP = 9; 
$lebarPP = 3; 


$luasLingkaran = luasLingkaran($diameterLingkaran);
$luasPP = luasPersegiPanjang($panjangPP, $lebarPP);


echo "Luas lingkaran dengan diameter $diameterLingkaran cm adalah: $luasLingkaran cm²<br>";
echo "Luas persegi panjang dengan panjang $panjangPP cm dan lebar $lebarPP cm adalah: $luasPP cm²";
?>