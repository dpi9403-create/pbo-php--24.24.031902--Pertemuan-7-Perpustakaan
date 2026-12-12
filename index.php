<?php
use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

require __DIR__ . '/vendor/autoload.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}
date_default_timezone_set('Asia/Jakarta');

$buku = new Buku('Laskar Pelangi');
$anggota = new Anggota('Siti');
$layanan = new Peminjaman();

echo "PERPUSTAKAAN\n";
echo "Buku       : ", $buku->judul, PHP_EOL;
echo "Dicatat    : ", $buku->getCreatedAt(), " WIB\n";
echo "Anggota    : ", $anggota->nama, PHP_EOL;
echo "Terdaftar  : ", $anggota->getCreatedAt(), " WIB\n";
echo $layanan->pinjam($anggota, $buku), PHP_EOL;
