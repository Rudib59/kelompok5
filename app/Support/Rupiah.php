<?php

namespace App\Support;

/**
 * Format nominal mengikuti bahasa aktif.
 *   id -> Rp1.000.000   (pemisah ribuan titik)
 *   en -> Rp1,000,000   (pemisah ribuan koma)
 */
class Rupiah
{
    public static function format(int|float|string|null $nilai, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        [$desimal, $ribuan] = $locale === 'en' ? ['.', ','] : [',', '.'];

        return 'Rp' . number_format((float) $nilai, 0, $desimal, $ribuan);
    }
}
