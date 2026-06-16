<?php

if (!function_exists('terbilangRp')) {
    /**
     * Konversi angka rupiah ke teks Bahasa Indonesia.
     * Misal: 1_250_000 → "satu juta dua ratus lima puluh ribu"
     */
    function terbilangRp(int $n): string
    {
        if ($n < 0) return 'minus ' . terbilangRp(abs($n));
        if ($n === 0) return 'nol';

        $satuan = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan'];
        $belasan = ['sepuluh', 'sebelas', 'dua belas', 'tiga belas', 'empat belas', 'lima belas',
                    'enam belas', 'tujuh belas', 'delapan belas', 'sembilan belas'];

        $terbilangRatus = function (int $num) use (&$satuan, &$belasan): string {
            $out = '';
            if ($num >= 100) {
                $ratus = intdiv($num, 100);
                $out .= ($ratus === 1 ? 'seratus' : $satuan[$ratus] . ' ratus');
                $num %= 100;
                if ($num > 0) $out .= ' ';
            }
            if ($num >= 20) {
                $puluh = intdiv($num, 10);
                $out .= $satuan[$puluh] . ' puluh';
                $num %= 10;
                if ($num > 0) $out .= ' ' . $satuan[$num];
            } elseif ($num >= 10) {
                $out .= $belasan[$num - 10];
            } elseif ($num > 0) {
                $out .= $satuan[$num];
            }
            return $out;
        };

        $parts = [];
        $triliun = intdiv($n, 1_000_000_000_000);
        $n %= 1_000_000_000_000;
        $miliar = intdiv($n, 1_000_000_000);
        $n %= 1_000_000_000;
        $juta = intdiv($n, 1_000_000);
        $n %= 1_000_000;
        $ribu = intdiv($n, 1_000);
        $sisa = $n % 1_000;

        if ($triliun > 0) $parts[] = $terbilangRatus($triliun) . ' triliun';
        if ($miliar > 0) $parts[] = $terbilangRatus($miliar) . ' miliar';
        if ($juta > 0) $parts[] = $terbilangRatus($juta) . ' juta';
        if ($ribu > 0) $parts[] = ($ribu === 1 ? 'seribu' : $terbilangRatus($ribu) . ' ribu');
        if ($sisa > 0) $parts[] = $terbilangRatus($sisa);

        return implode(' ', $parts);
    }
}
