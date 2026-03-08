<?php
    function Test($nama = "Dika") {
        echo "Hello, $nama <br>";
    }
    function itung(int $x = 0 , int $y = 0 ) {
        echo $x + $y . "<br>";
    }
    function hitung2(int $x = 0 , int $y = 0 ) {
        return $x + $y . "<br>";
    }
// Test();
// Test("Akuu");
itung(3, 2 );
echo hitung2(5, 7);
$z = hitung2(10, 15);
echo ("Hasilnya adalah $z");
?>