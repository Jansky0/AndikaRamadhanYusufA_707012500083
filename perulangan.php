<?php

for ($i = 1; $i <= 5; $i++) {
    echo "Ini Perulangan For: $i <br>";
}

$j = 1;
while ($j <= 5) {
    echo "Ini Perulangan While: $j <br>";
    $j++;
}

$k = 1;
do {
    echo "Ini Perulangan do/while: $k <br>";
    $k++;
} while ($k <= 5);

$daftarAngka = [1, 2, 3, 4, 5];
foreach ($daftarAngka as $num) {
    echo "Ini perulangan foreach: $num <br>";
}
echo "<br>";
?>