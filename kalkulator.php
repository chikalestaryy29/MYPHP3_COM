<?php

if (isset($_POST["operator"])){
    $nilaiA = $_POST["nilaiA"];
    $nilaiB = $_POST["nilaiB"];
    $operator = $_POST["operator"];


    if ($operator == "+"){
        $hasil = $nilaiA + $nilaiB;
        echo $hasil;
    }
    
      else if ($operator == "-"){
        $hasil = $nilaiA - $nilaiB;
        echo $hasil;
    }

     else if ($operator == "*"){
        $hasil = $nilaiA * $nilaiB;
        echo $hasil;
    }
    

    else if ($operator == "/"){
        if ($nilaiB != 0){

        }else{
       echo "Tidak bisa dibagi dengan nol";
        }
    }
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
    <h1>Kalkulator</h1>
    <form action = "" method="post">
        <label for ="nilai">Nilai A</label>
    <input type="number" name="nilaiA" placeholder=".."><br><br>
    <label for ="nilai">Nilai B</label>
    <input type="number" name="nilaiB" placeholder=".."><br><br>
<input type="submit" name="operator" value="+">
<input type="submit" name="operator" value="-">
<input type="submit" name="operator" value="/">
<input type="submit" name="operator" value="*">
</form>
</body>
</html>