<?php

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl_waktu')) {
    /** 2026-11-14 13:20:00 -> 14/11/2026 13:20 */
    function tgl_waktu(?string $dt, bool $denganJam = true): string
    {
        if (! $dt) {
            return '-';
        }

        return date($denganJam ? 'd/m/Y H:i' : 'd/m/Y', strtotime($dt));
    }
}

if (! function_exists('status_class')) {
    function status_class(string $status): string
    {
        return $status === 'Lunas' ? 'paid' : ($status === 'Diblokir' ? 'blocked' : 'pending');
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        return '<span class="status ' . status_class($status) . '">' . esc($status) . '</span>';
    }
}

if (! function_exists('normalisasi_plat')) {
    /** "pa1234ab" / "PA  1234   AB" -> "PA 1234 AB" */
    function normalisasi_plat(string $plat): string
    {
        $p = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $plat));
        if (preg_match('/^([A-Z]{1,2})(\d{1,4})([A-Z]{0,3})$/', $p, $m)) {
            return trim($m[1] . ' ' . $m[2] . ' ' . $m[3]);
        }

        return strtoupper(trim(preg_replace('/\s+/', ' ', $plat)));
    }
}

if (! function_exists('admin')) {
    /** Data akun yang sedang login, atau nilai satu kuncinya */
    function admin(?string $key = null)
    {
        $u = session()->get('admin');

        return $key === null ? $u : ($u[$key] ?? null);
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return admin('role') === 'admin';
    }
}

if (! function_exists('bukti_url')) {
    /** URL gambar bukti: file unggahan (lewat route aman) atau URL https eksternal */
    function bukti_url(?string $bukti): ?string
    {
        if (! $bukti) {
            return null;
        }
        if (preg_match('/^[a-f0-9]{16,40}\.(jpg|jpeg|png|webp)$/', $bukti)) {
            return site_url('bukti/' . $bukti);
        }

        return str_starts_with($bukti, 'https://') ? $bukti : null;
    }
}

if (! function_exists('ferr')) {
    /** Pesan error validasi untuk satu kolom form */
    function ferr(string $key): string
    {
        $e = (array) session()->getFlashdata('errors');

        return isset($e[$key]) ? '<div class="invalid-feedback d-block">' . esc($e[$key]) . '</div>' : '';
    }
}

if (! function_exists('fcls')) {
    /** Kelas CSS is-invalid bila kolom ini bermasalah */
    function fcls(string $key): string
    {
        return isset(((array) session()->getFlashdata('errors'))[$key]) ? ' is-invalid' : '';
    }
}

if (! function_exists('barcode_code128_svg')) {
    /**
     * Barcode Code 128 (set B) sebagai SVG, dibuat murni di PHP (tanpa library/internet).
     * Cocok untuk teks ASCII 32-126, contoh kode bayar "BRIVA228400571623".
     */
    function barcode_code128_svg(string $teks, int $tinggi = 60, int $lebarPx = 300): string
    {
        static $pola = [
            '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312', '132212', '221213',
            '221312', '231212', '112232', '122132', '122231', '113222', '123122', '123221', '223211', '221132',
            '221231', '213212', '223112', '312131', '311222', '321122', '321221', '312212', '322112', '322211',
            '212123', '212321', '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
            '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121', '313121', '211331',
            '231131', '213113', '213311', '213131', '311123', '311321', '331121', '312113', '312311', '332111',
            '314111', '221411', '431111', '111224', '111422', '121124', '121421', '141122', '141221', '112214',
            '112412', '122114', '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
            '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112', '421211', '212141',
            '214121', '412121', '111143', '111341', '131141', '114113', '114311', '411113', '411311', '113141',
            '114131', '311141', '411131', '211412', '211214', '211232', '2331112',
        ];
        $teks = preg_replace('/[^\x20-\x7E]/', '', $teks);
        if ($teks === '') {
            return '';
        }
        $nilai = [104]; // Start B
        $cek   = 104;
        foreach (str_split($teks) as $i => $ch) {
            $v       = ord($ch) - 32;
            $nilai[] = $v;
            $cek    += $v * ($i + 1);
        }
        $nilai[] = $cek % 103; // checksum
        $nilai[] = 106;        // stop

        $x     = 10; // quiet zone 10 modul
        $rects = '';
        foreach ($nilai as $v) {
            $bar = true;
            foreach (str_split($pola[$v]) as $w) {
                if ($bar) {
                    $rects .= '<rect x="' . $x . '" y="0" width="' . $w . '" height="100"/>';
                }
                $x  += (int) $w;
                $bar = ! $bar;
            }
        }
        $total = $x + 10;

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $total . ' 100" preserveAspectRatio="none" '
            . 'width="' . $lebarPx . '" height="' . $tinggi . '" shape-rendering="crispEdges" role="img" aria-label="Barcode ' . esc($teks, 'attr') . '">'
            . '<rect x="0" y="0" width="' . $total . '" height="100" fill="#fff"/><g fill="#000">' . $rects . '</g></svg>';
    }
}

if (! function_exists('logo_url')) {
    /** URL logo dari public/assets/img/logo-{nama}.(png|jpg|jpeg|svg|webp); null bila belum ada */
    function logo_url(string $nama): ?string
    {
        foreach (['png', 'jpg', 'jpeg', 'svg', 'webp'] as $ext) {
            if (is_file(FCPATH . "assets/img/logo-{$nama}.{$ext}")) {
                return base_url("assets/img/logo-{$nama}.{$ext}");
            }
        }

        return null;
    }
}
