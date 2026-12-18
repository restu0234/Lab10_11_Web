<?php
// index.php

if (!headers_sent() && ob_get_level() === 0) {
    ob_start();
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';

if (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
}
if (file_exists(__DIR__ . '/helpers/functions.php')) {
    require_once __DIR__ . '/helpers/functions.php';
}

$baseUrl = '/lab10_php_oop';

// Route halaman lama (menggunakan views/header.php & views/footer.php)
$legacyRoutes = [
    'home'          => __DIR__ . '/views/home.php',
    'profil'        => __DIR__ . '/views/profil.php',
    'kontak'        => __DIR__ . '/views/kontak.php',
    'login'         => __DIR__ . '/views/login.php',
    'barang/list'   => __DIR__ . '/modules/barang/list.php',
    'barang/add'    => __DIR__ . '/modules/barang/add.php',
    'barang/edit'   => __DIR__ . '/modules/barang/edit.php',
    'barang/delete' => __DIR__ . '/modules/barang/delete.php',
    'users/list'    => __DIR__ . '/modules/users/list.php',
    'users/add'     => __DIR__ . '/modules/users/add.php',
    'users/delete'  => __DIR__ . '/modules/users/delete.php',
];

// Route modul baru Praktikum 10 (menggunakan template/header.php & template/footer.php)
$modularRoutes = [
    'barang/index'    => __DIR__ . '/modules/barang/index.php',
    'barang/tambah'   => __DIR__ . '/modules/barang/add.php',
    'barang/ubah'     => __DIR__ . '/modules/barang/edit.php',
    'users/index'     => __DIR__ . '/modules/users/list.php',
    'users/list'      => __DIR__ . '/modules/users/list.php',
    'users/tambah'    => __DIR__ . '/modules/users/add.php',
    'users/add'       => __DIR__ . '/modules/users/add.php',
    'users/delete'    => __DIR__ . '/modules/users/delete.php',
    'artikel/index'   => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah'  => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah'    => __DIR__ . '/module/artikel/ubah.php',
    'kategori/index'  => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah'   => __DIR__ . '/module/kategori/ubah.php',
    'produk/demo'     => __DIR__ . '/class/produk.php',
    'produk/demo'     => __DIR__ . '/views/produk_demo.php',
];

$routes = $legacyRoutes + $modularRoutes;

$protectedRoutes = [
    'barang/add',
    'barang/tambah',
    'barang/edit',
    'barang/ubah',
    'barang/delete',
    'users/index',
    'users/list',
    'users/tambah',
    'users/add',
    'users/delete',
    'artikel/ubah',
    'kategori/ubah',
];




$pathInfo = $_SERVER['PATH_INFO'] ?? '';
if (is_string($pathInfo) && trim($pathInfo, '/') !== '') {
    $segments = array_values(array_filter(explode('/', trim($pathInfo, '/'))));
    $page = (count($segments) >= 2) ? ($segments[0] . '/' . $segments[1]) : $segments[0];
} else {
    $rawPage = $_GET['page'] ?? 'home';
    $page = is_string($rawPage) ? trim($rawPage, '/') : '';
    if ($page === '') {
        $page = 'home';
    }
}
$contentFile = $routes[$page] ?? __DIR__ . '/views/home.php';

if ($page === 'logout') {
    unset($_SESSION['user']);
    if (function_exists('flashSuccess')) {
        flashSuccess('Anda telah logout.');
    }
    header('Location: ' . $baseUrl . '/login');
    exit;
}$contentFile = $routes[$page] ?? __DIR__ . '/views/home.php';


$isDeleteQuery = isset($_GET['hapus']) && trim((string) $_GET['hapus']) !== '';
$requiresLogin = in_array($page, $protectedRoutes, true) || $isDeleteQuery;

$isNotFound = false;
$useModularLayout = array_key_exists($page, $modularRoutes) || in_array($page, ['login', 'home', 'profil', 'kontak'], true);

if (!array_key_exists($page, $routes) || !file_exists($routes[$page])) {
    http_response_code(404);
    $isNotFound = true;
    $useModularLayout = true; // 404 memakai template/header.php & template/footer.php
    $contentFile = file_exists(__DIR__ . '/views/404.php') ? __DIR__ . '/views/404.php' : null;
} elseif ($requiresLogin && empty($_SESSION['user'])) {
    $queryString = $_SERVER['QUERY_STRING'] ?? '';
    $_SESSION['intended_page'] = $page . ($queryString !== '' ? '?' . $queryString : '');
    if (function_exists('flashError')) {
        flashError('Silakan login terlebih dahulu untuk mengubah atau menghapus data.');
    }
    $_SESSION['flash'] = [
        'tipe'  => 'error',
        'pesan' => 'Silakan login terlebih dahulu untuk mengubah atau menghapus data.',
    ];
    header('Location: ' . $baseUrl . '/login');
    exit;
} else {
    $contentFile = $routes[$page];
}

// Endpoint hapus tanpa layout
if (!$isNotFound && in_array($page, ['barang/delete', 'users/delete'], true)) {
    require $contentFile;
    exit;
}

if ($useModularLayout) {
    $headerFile = __DIR__ . '/template/header.php';
    $footerFile = __DIR__ . '/template/footer.php';
} else {
    $headerFile = __DIR__ . '/views/header.php';
    $footerFile = __DIR__ . '/views/footer.php';
}

require_once $headerFile;

if ($isNotFound) {
    if ($contentFile !== null) {
        require $contentFile;
    } else {
        echo '<h2>404 Modul atau halaman tidak ditemukan</h2>';
        echo '<p>Route <code>' . htmlspecialchars($page, ENT_QUOTES, 'UTF-8') . '</code> tidak terdaftar.</p>';
    }
} else {
    require $contentFile;
}

require_once $footerFile;

if (ob_get_level() > 0) {
    ob_end_flush();
}