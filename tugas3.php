<?php
// Membuat array
$buah = ["Apel", "Jeruk", "Mangga", "Pisang"];

// Menampilkan isi array
echo "Isi array awal:<br>";
print_r($buah);
echo "<br><br>";

// Menghitung panjang array
echo "Jumlah data: " . count($buah) . "<br><br>";

// Menambah data ke array (di akhir)
array_push($buah, "Anggur");
echo "Setelah tambah data (Anggur):<br>";
print_r($buah);
echo "<br><br>";

// Menambah data di awal array
array_unshift($buah, "Semangka");
echo "Setelah tambah data di awal (Semangka):<br>";
print_r($buah);
echo "<br><br>";

// Menghapus data terakhir
array_pop($buah);
echo "Setelah hapus data terakhir:<br>";
print_r($buah);
echo "<br><br>";

// Menghapus data pertama
array_shift($buah);
echo "Setelah hapus data pertama:<br>";
print_r($buah);
echo "<br><br>";

// Mengambil sebagian array (slice)
$sebagian = array_slice($buah, 1, 2);
echo "Sebagian array (index 1, 2 data):<br>";
print_r($sebagian);
echo "<br><br>";

// Menggabungkan array
$buah_lain = ["Durian", "Nanas"];
$gabung = array_merge($buah, $buah_lain);
echo "Gabungan array:<br>";
print_r($gabung);
echo "<br><br>";

// Mencari data dalam array
if (in_array("Mangga", $buah)) {
    echo "Mangga ditemukan dalam array<br>";
} else {
    echo "Mangga tidak ditemukan<br>";
}
echo "<br>";

// Menghapus data berdasarkan index
unset($buah[1]);
echo "Setelah hapus index ke-1:<br>";
print_r($buah);
echo "<br><br>";

// Mengurutkan array
sort($buah);
echo "Array setelah diurutkan:<br>";
print_r($buah);
echo "<br><br>";

// Operasi substr pada string pertama
$buah_pertama = $buah[0];
$substring = substr($buah_pertama, 0, 3);
echo "Substring dari '{ $buah_pertama }' (3 karakter pertama): " . $substring . "<br><br>";

// Looping array
echo "Menampilkan dengan foreach:<br>";
foreach ($buah as $item) {
    echo $item . "<br>";
}
?>