<?php

class Buku
{
    public static string $namaPerpustakaan = "Perpustakaan Kota";
    public static int $jumlahDibuat = 0;
    private static array $daftarBuku = [];
    public static function judulValid(string $judul): bool
    {
        return trim($judul) !== "";
    }

    public static function tambahBuku(string $judul, int $tahunTerbit, string $penulis): bool
    {
        if (!self::judulValid($judul)) {
            return false;
        }

        self::$daftarBuku[] = [
            'judul' => $judul,
            'tahunTerbit' => $tahunTerbit,
            'penulis' => $penulis,
            'sedangDipinjam' => false
        ];

        self::$jumlahDibuat++;
        return true;
    }

    public static function getJumlahDibuat(): int
    {
        return self::$jumlahDibuat;
    }

    public static function pinjamBuku(int $index): void
    {
        if (isset(self::$daftarBuku[$index])) {
            self::$daftarBuku[$index]['sedangDipinjam'] = true;
        }
    }

    public static function getSemuaBuku(): array
    {
        return self::$daftarBuku;
    }
}