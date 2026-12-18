<?php
// modules/barang/delete.php
$baseUrl = '/lab10_php_oop';
$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0 && $db->deleteBarang($id)) {
    if (function_exists('flashSuccess')) {
        flashSuccess('Data barang berhasil dihapus.');
    }
} else {
    if (function_exists('flashError')) {
        flashError('Data barang gagal dihapus atau ID tidak valid.');
    }
}

header('Location: ' . $baseUrl . '/barang/index');
exit;