<?php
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

echo "<br/>Mengambil semua nama buah (key) menggunakan fungsi array_keys() :<br/>";
$daftar_buah = array_keys($stok_buah);
foreach ($daftar_buah as $data => $buah) {
    echo "data ke-$data : $buah<br/>";
}

echo "<br/>Mengambil semua jumlah stok (value) menggunakan fungsi array_values() :<br/>";
$daftar_stok = array_values($stok_buah);
foreach ($daftar_stok as $data => $stok) {
    echo "data ke-$data : $stok<br/>";
}

echo "<br/>Mencari buah yang memiliki jumlah stok 80 menggunakan fungsi array_search() :<br/>";
$nama_buah = array_search(80, $stok_buah);
echo "Stok buah berjumlah 80 adalah milik : $nama_buah<br/>";

echo "<br/>Membalik urutan array menggunakan fungsi array_reverse() :<br/>";
$terbalik = array_reverse($stok_buah, true);
foreach ($terbalik as $buah => $stok) {
    echo "$buah : $stok<br/>";
}

echo "<br/>Menyaring buah yang stoknya melimpah (stok >= 75) menggunakan fungsi array_filter() :<br/>";
$stok_banyak = array_filter($stok_buah, function($stok) {
    return $stok >= 75;
});
foreach ($stok_banyak as $buah => $stok) {
    echo "$buah : $stok<br/>";
}
?>