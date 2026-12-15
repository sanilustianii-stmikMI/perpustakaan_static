<?php
require_once 'Buku.php';

echo "<h3>" . Buku::$namaPerpustakaan . "</h3>";

$tesValid1 = Buku::judulValid("OOP PHP");
echo "1. Validasi judul 'OOP PHP': " . ($tesValid1 ? "true" : "false") . "<br>";

$tesValid2 = Buku::judulValid("   ");
echo "2. Validasi judul kosong: " . ($tesValid2 ? "true" : "false") . "<br><br>";

Buku::tambahBuku("OOP PHP", 2024, "Budi Santoso");
Buku::tambahBuku("Belajar Database", 2025, "Siti Aminah");

echo "3. Hasil getJumlahDibuat(): " . Buku::getJumlahDibuat() . "<br>";
echo "4. Baca langsung Buku::\$jumlahDibuat: " . Buku::$jumlahDibuat . "<br><br>";

Buku::pinjamBuku(0); // Hanya meminjam buku pertama (index 0)

$semuaBuku = Buku::getSemuaBuku();
echo "5. Status masing-masing buku:<br>";
foreach ($semuaBuku as $index => $buku) {
    $status = $buku['sedangDipinjam'] ? "Sedang Dipinjam" : "Tersedia";
    echo "- Buku " . ($index + 1) . " ({$buku['judul']}): <b>{$status}</b><br>";
}