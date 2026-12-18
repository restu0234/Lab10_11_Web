<?php
// helpers/functions.php

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('formatRupiah')) {
    function formatRupiah(float|int $nominal): string
    {
        return 'Rp ' . number_format((float) $nominal, 0, ',', '.');
    }
}

if (!function_exists('hitungDiskon')) {
    function hitungDiskon(float|int $harga, float|int $persenDiskon): float
    {
        $hargaBersih = (float) $harga;
        $diskon      = max(0.0, min(100.0, (float) $persenDiskon));
        $potongan    = $hargaBersih * ($diskon / 100);

        return max(0.0, $hargaBersih - $potongan);
    }
}

if (!function_exists('validasiEmail')) {
    function validasiEmail(string $email): bool
    {
        return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('ringkasTeks')) {
    function ringkasTeks(string $teks, int $panjangMaks = 100): string
    {
        $teksBersih = trim($teks);
        $batas      = max(1, $panjangMaks);

        if (mb_strlen($teksBersih, 'UTF-8') <= $batas) {
            return $teksBersih;
        }

        return rtrim(mb_substr($teksBersih, 0, $batas, 'UTF-8')) . '...';
    }
}
// Flash message functions  
if (!function_exists('setFlash')) {
    function setFlash(string $tipe, string $pesan): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash'] = [
            'tipe'  => $tipe,
            'pesan' => $pesan,
        ];
    }
}

if (!function_exists('getFlash')) {
    function getFlash(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        return $flash;
    }
}
if (!function_exists('setFlash')) {
    function setFlash(string $tipe, string $pesan): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash'] = [
            'tipe'  => $tipe,
            'pesan' => $pesan,
        ];
    }
}

if (!function_exists('getFlash')) {
    function getFlash(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
}

if (!function_exists('flashSuccess')) {
    function flashSuccess(string $pesan): void
    {
        setFlash('success', $pesan);
    }
}

if (!function_exists('flashError')) {
    function flashError(string $pesan): void
    {
        setFlash('error', $pesan);
    }
}

if (!function_exists('renderFlash')) {
    function renderFlash(): void
    {
        $flash = getFlash();
        if ($flash === null) {
            return;
        }
        $tipe  = (($flash['tipe'] ?? '') === 'error') ? 'error' : 'success';
        $pesan = (string) ($flash['pesan'] ?? '');
        echo '<div class="alert alert-' . e($tipe) . '">' . e($pesan) . '</div>';
    }
}


