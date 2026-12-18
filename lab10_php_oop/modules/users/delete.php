<?php
// modules/users/delete.php
$baseUrl = '/lab10_php_oop';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$currentUserId = (int) ($_SESSION['user']['id'] ?? 0);

if ($id <= 0) {
    if (function_exists('flashError')) {
        flashError('ID pengguna tidak valid.');
    }
    header('Location: ' . $baseUrl . '/users/index');
    exit;
}

if ($id === $currentUserId) {
    if (function_exists('flashError')) {
        flashError('Anda tidak dapat menghapus akun yang sedang digunakan login.');
    }
    header('Location: ' . $baseUrl . '/users/index');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, username FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $userTarget = $stmt->fetch();

    if (!$userTarget) {
        if (function_exists('flashError')) {
            flashError('Data pengguna tidak ditemukan.');
        }
        header('Location: ' . $baseUrl . '/users/index');
        exit;
    }

    $delStmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $delStmt->execute([':id' => $id]);

    if (function_exists('flashSuccess')) {
        flashSuccess('Akun "' . (string) ($userTarget['username'] ?? '') . '" berhasil dihapus.');
    }
} catch (Throwable $e) {
    error_log('Gagal menghapus user: ' . $e->getMessage());
    if (function_exists('flashError')) {
        flashError('Terjadi kesalahan saat menghapus akun.');
    }
}

header('Location: ' . $baseUrl . '/users/index');
exit;