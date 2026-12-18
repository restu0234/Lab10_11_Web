<?php $baseUrl = $baseUrl ?? '/lab10_php_oop'; ?>
<div class="home-page">
    <h1>Home</h1>
    <p>
        Selamat datang di aplikasi PHP modular dan OOP milik Tutuproject.
        Semua halaman menggunakan template bersama agar tampilan konsisten.
    </p>
    <p>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php/profil">Lihat Profil</a>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php/kontak">Hubungi Kami</a>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php/produk/demo">Demo Produk</a>
    </p>
</div>