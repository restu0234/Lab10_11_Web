<?php
// modules/users/add.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = $baseUrl ?? '/lab10_php_oop';
$error = '';
$usernameInput = '';
$roleInput = 'admin';

$escape = function_exists('e')
    ? fn($val) => e((string) $val)
    : fn($val) => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim((string) ($_POST['username'] ?? ''));
    $passwordInput = (string) ($_POST['password'] ?? '');
    $roleInput     = trim((string) ($_POST['role'] ?? 'admin'));

    if (!in_array($roleInput, ['admin', 'user'], true)) {
        $roleInput = 'admin';
    }

    if ($usernameInput === '' || strlen($usernameInput) < 3) {
        $error = 'Username minimal 3 karakter.';
    } elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/', $usernameInput)) {
        $error = 'Username hanya boleh berisi huruf, angka, titik, underscore, atau strip.';
    } elseif (strlen($passwordInput) < 5) {
        $error = 'Password minimal 5 karakter.';
    } else {
        try {
            // Cek apakah username sudah dipakai
            $cekRes = $db->query("SELECT id FROM users WHERE username = '" . addslashes($usernameInput) . "' LIMIT 1");
            if ($cekRes && $cekRes->num_rows > 0) {
                $error = 'Username tersebut sudah terdaftar.';
            } else {
                $hashPassword = password_hash($passwordInput, PASSWORD_DEFAULT);

                // Deteksi kolom opsional pada tabel users
                $colsRes = $db->query("SHOW COLUMNS FROM users");
                $columns = [];
                if ($colsRes) {
                    while ($col = $colsRes->fetch_assoc()) {
                        $columns[] = $col['Field'];
                    }
                }

                $fields = ['username', 'password'];
                $values = [
                    "'" . addslashes($usernameInput) . "'",
                    "'" . addslashes($hashPassword) . "'",
                ];

                if (in_array('role', $columns, true)) {
                    $fields[] = 'role';
                    $values[] = "'" . addslashes($roleInput) . "'";
                }

                $sql = 'INSERT INTO users (' . implode(', ', $fields) . ') VALUES (' . implode(', ', $values) . ')';
                $saved = $db->query($sql);

                if ($saved) {
                    if (function_exists('flashSuccess')) {
                        flashSuccess('User "' . $usernameInput . '" berhasil ditambahkan.');
                    }

                    $targetUrl = $baseUrl . '/users/index';
                    if (!headers_sent()) {
                        header('Location: ' . $targetUrl);
                        exit;
                    }
                    echo '<script>window.location.href = ' . json_encode($targetUrl) . ';</script>';
                    exit;
                } else {
                    $error = 'Gagal menyimpan data user baru.';
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Terjadi kesalahan saat menyimpan data user.';
        }
    }
}
?>

<section class="content">
    <h2>Tambah User Login</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= $escape($error); ?></div>
    <?php endif; ?>

    <form method="post" action="<?= $escape($baseUrl); ?>/users/add" class="form-box">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= $escape($usernameInput); ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="admin" <?= $roleInput === 'admin' ? 'selected' : ''; ?>>admin</option>
                <option value="user" <?= $roleInput === 'user' ? 'selected' : ''; ?>>user</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan User</button>
            <a href="<?= $escape($baseUrl); ?>/users/index" class="btn btn-outline">Kembali</a>
        </div>
    </form>
</section>