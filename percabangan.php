<?php

//percabangan if
// $nilai = 50;

// if($nilai > 80){
// echo 'anda lulus'
// }

//percabangan if else
// $nilai = 50;

// if($nilai > 80){
//     echo'anda lulus';
// }else{
//     echo'anda tidak lulus';
//}

// percabangan if elself else
//$nilai =50;

// if($nilai >=90){
//     echo 'A';
// }elseif($nilai >=80){
//     echo'B';
// }elseif ($nilai >=70){
//     echo 'C';
// }else{
//     echo 'D';
//}

// percabangan switch/case
// $grade='B';


// switch($grade) {
//     case 'A';
//     echo 'Nilai anda sangat baik';
//     break;
//     case 'B';
//     echo 'Nilai anda sangat baik';
//     break;
//     case 'C';
//     echo 'Nilai anda sangat baik';
//     break;
//     case 'D';
//     echo 'Nilai anda sangat baik';
//     break;
//     default:
//     echo'Nilai anda sangat buruk';
//     break;
// }

//Percabangan Nested If
$nilai =40;
$absen =30;

if ($nilai >= 60){
    if ($absen <= 5){
    echo 'sukses';
}else{
    echo 'Tidak sukses';
}
}else{
    echo 'Maaf nilai anda tidak mencukupi';
}

?>