<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;
use InvalidArgumentException;
use RuntimeException;

class CppService
{
    public function biaya(int $tarif, int $hari): int
    {
        if ($tarif < 1 || $tarif > 1_000_000_000 || $hari < 1 || $hari > 30) {
            throw new InvalidArgumentException('Tarif atau durasi salah.');
        }

        $hasil = Process::path(base_path())
            ->timeout(10)
            ->input("$tarif $hari\n")
            ->run(['wsl.exe', '--exec', './storage/app/cek-wsl']);

        $hasil->throw();
        $angka = trim($hasil->output());
        if (! ctype_digit($angka)) {
            throw new RuntimeException('Keluaran C++ tidak valid.');
        }

        return (int) $angka;
    }
}
