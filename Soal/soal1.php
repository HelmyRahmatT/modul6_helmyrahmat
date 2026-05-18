<?php
// 1. Membuat array asosiatif awal (Tema: Stok Buah)
$stok_buah = array(
    "Mangga" => 75,
    "Jeruk"  => 65,
    "Apel"   => 80,
    "Sirsak" => 58,
    "Melon"  => 95
);

echo "Data awal array asosiatif :<br/>";
foreach ($stok_buah as $buah => $stok) {
    echo "$buah : $stok<br/>";
}

echo "<br/>Setelah diurutkan menggunakan fungsi sort() (Key berubah menjadi angka) :<br/>";
$temp = $stok_buah;
sort($temp);
foreach ($temp as $buah => $stok) {
    echo "$buah : $stok<br/>";
}

echo "<br/>Setelah diurutkan menggunakan fungsi rsort() (Key berubah menjadi angka) :<br/>";
$temp = $stok_buah;
rsort($temp);
foreach ($temp as $buah => $stok) {
    echo "$buah : $stok<br/>";
}

echo "<br/>Setelah diurutkan menggunakan fungsi asort() :<br/>";
$temp = $stok_buah;
asort($temp);
foreach ($temp as $buah => $stok) {
    echo "$buah : $stok<br/>";
}

echo "<br/>Setelah diurutkan menggunakan fungsi arsort() :<br/>";
$temp = $stok_buah;
arsort($temp);
foreach ($temp as $buah => $stok) {
    echo "$buah : $stok<br/>";
}

echo "<br/>Setelah diurutkan menggunakan fungsi ksort() :<br/>";
$temp = $stok_buah;
ksort($temp);
foreach ($temp as $buah => $stok) {
    echo "$buah : $stok<br/>";
}

echo "<br/>Setelah diurutkan menggunakan fungsi krsort() :<br/>";
$temp = $stok_buah;
krsort($temp);
foreach ($temp as $buah => $stok) {
    echo "$buah : $stok<br/>";
}
?>