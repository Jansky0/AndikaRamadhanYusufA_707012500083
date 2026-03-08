<?php
// no 3
$data = [
    ["Pael", 19, "Teknik Informatika"],
    ["Haris", 19, "Teknik Elektro"],
    ["Maman", 25, "Manajemen"]
];

// no 2
$name = array("Rakha" => 17, "Haris" => 19, "Maman" => 25);

// no 1
$nama = array("Rakha ", "Haris ", "Maman");

echo $nama[0] . $name["Rakha"] . "<br>";
echo $nama[1] . "<br>";
echo $nama[2] . $name["Maman"] . "<br>";

// no 2
echo $name["Rakha"] . "<br>";
echo $name["Haris"] . "<br>";

// no 3
echo $data[0][0] . " - " . $data[0][1] . " - " . $data[0][2] . "<br>";
echo $data[1][0] . " - " . $data[1][1] . " - " . $data[1][2] . "<br>";
echo $data[2][0] . " - " . $data[2][1] . " - " . $data[2][2] . "<br>";

// no 4
function cetak($arr) {
    for ($x = 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x] <br>";
    }
}

$nama = array("Andi", "Budi", "Cecep");
cetak($nama);

// tambah satu nilai
echo "Setelah diadd satu buah nilai <br>";
$nama[] = "Zaim";
cetak($nama);

// tambah beberapa nilai
echo "Setelah diadd lebih dari satu buah nilai <br>";
array_push($nama, "Mega", "Caca");
cetak($nama);

// Menghapus elemen
echo "Setelah Menghapus elemen Pertama";
array_splice($nama,0,3);
cetak($nama);
?>