<?php
$nama = array("Haris","HAris","HARis","HARIs","HARIS");
$namaumur = array("Haris" => 19,"HAris" => 20,"HARis" => 21,"HARIs" => 22,"HARIS" => 23);
echo $nama[2]."<br>";

echo "Umur Haris : ";
echo $namaumur["Haris"];
"<br>";

$data = [
    ["Pael",30,"Teknik Industri"],
    ["Dika",50,"Teknik Perkapalan"]
];

echo $data[0][0]." ".$data[0][1]." ".$data[0][2]." ";

?>