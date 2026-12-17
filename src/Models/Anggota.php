<?php

namespace App\Models;

class Anggota
{
    use Timestampable;

    public function __construct(
        public string $nama
    ) {
        $this->touch();
    }
}