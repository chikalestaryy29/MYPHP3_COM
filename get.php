<?php

echo "Halaman GET";
echo "<br>";

if (isset($_GET["nama"]) && isset($_GET["umur"])){
    echo $_GET["nama"];
    echo "<br>";
    echo $_GET["umur"];
}else{
    echo "parameter nama dan umur harus di isi";
}

?>