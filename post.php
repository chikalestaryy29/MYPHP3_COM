<?php

if(isset($_POST["kirim"])){
    echo $_POST["nama"];
    echo "<br>";
    echo $_POST["umur"];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>post</title>
</head>
<body>
    <h1>Form input nama dan umur</h1>
    <form action = "" method="post">
    <div>
        <input type="text" name="nama" placeholder="Nama Kamu...">
   </div>
<div>
    <input type="text" name="umur" placeholder="Umur Kamu...">
</div>
<button type="submit" name="kirim">kirim</button>
</form>
</body>
</html>