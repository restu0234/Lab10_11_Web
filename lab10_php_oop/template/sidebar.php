<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$baseUrl = $baseUrl ?? '/lab10_php_oop';
$currentUser = $_SESSION['user'] ?? null;
$isLoggedIn = !empty($currentUser);
$displayName = is_array($currentUser)
    ? (string) ($currentUser['username'] ?? $currentUser['nama'] ?? 'User')
    : (string) ($currentUser ?? '');
?>

    
<nav class="sidebar">
    <div class="sidebar-top">
        <?php if ($isLoggedIn): ?>
            <div class="sidebar-user-box">
                <span class="sidebar-user-label">Pengguna Aktif</span>
                <div class="sidebar-user-name"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        <?php else: ?>
            <div class="sidebar-user-box guest">
                <span class="sidebar-user-label">Status Sesi</span>
                <div class="sidebar-user-name">Tamu (Belum Login)</div>
            </div>
        <?php endif; ?>
    </div>

    <div class="menu-title">Data Barang</div>
    <a href="/lab10_php_oop/barang/index">Daftar Barang</a>
    <a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>

    <div class="menu-title">Manajemen User</div>
    <a href="/lab10_php_oop/users/index">Daftar User</a>
    <a href="/lab10_php_oop/users/add">Tambah User</a>

    <div class="menu-title">Artikel</div>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>

    <div class="menu-title">Kategori</div>
    <a href="/lab10_php_oop/kategori/index">Daftar Kategori</a>
    <a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>

    <div class="sidebar-bottom">
        <?php if ($isLoggedIn): ?>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>/logout" class="logout-link" data-confirm="Yakin ingin logout?">Logout</a>
        <?php else: ?>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>/login" class="login-link">Login</a>
        <?php endif; ?>
    </div>
</nav>