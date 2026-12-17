<?php

namespace App\Models;

class Buku
{
    use Timestampable;

    public function __construct(
        public string $judul,
        public string $penulis = ''
    ) {
        $this->touch();
    }
}