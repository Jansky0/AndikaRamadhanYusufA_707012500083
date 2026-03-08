<?php

$angka = 10;

if ($angka > 5) {
    echo"Angka Lebih dari 5"."<br>";
}

if ($angka < 5) {
    echo "Angka Lebih dari 5"."<br>";
}else{
    echo "Angka Kurang dari 5"."<br>";
}

$warna = "kuning";

switch ($warna) {
    case "merah";
        echo"Warna Merah"."<br>";
        break;
    case "kuning";
        echo "Warna kuning"."<br>";
        break;
    default:
        echo "Warna tidak diketahui"."<br>";
}

$umur = 18;
$status = ($umur >= 18) ? "Dewasa":"Anak-Anak"."<br>";
echo $status;

$username = $_GET['user'] ?? "Guest"."<br>";
echo $username;


?>