<?php
namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;

class Peminjaman
{
    public function pinjam(Anggota $anggota, Buku $buku): string
    {
        return $anggota->nama . ' meminjam buku "' . $buku->judul . '".';
    }
}
