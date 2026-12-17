<?php

require __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$buku = new Buku('Pulang dan Pergi', 'Tere Liye');
$anggota = new Anggota('Andi');

$peminjaman = new Peminjaman();
echo $peminjaman->pinjam($anggota, $buku) . PHP_EOL;
echo "Anggota terdaftar pada: " . $anggota->getCreatedAt() . PHP_EOL;