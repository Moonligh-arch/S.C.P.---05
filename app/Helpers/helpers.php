<?php

if (!function_exists('formatRupiah')) {
    function formatRupiah(float|int|null $angka): string
    {
        if ($angka === null) {
            return 'Rp 0';
        }

        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}
