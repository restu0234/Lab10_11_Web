<?php
// views/login.php
$baseUrl = '/lab10_php_oop';
$db = new Database();
$error = '';

$escape = function_exists('e')
    ? fn($val) => e((string) $val)
    : fn($val) => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $user = null;
    try {
        $res = $db->query("SELECT * FROM users");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $rowUsername = (string) ($row['username'] ?? $row['nama'] ?? '');
                if ($rowUsername === $username) {
                    $user = $row;
                    break;
                }
            }
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }

    $storedPassword = (string) ($user['password'] ?? '');
    $passwordValid = $user && (
        ($storedPassword !== '' && password_verify($password, $storedPassword)) ||
        ($storedPassword !== '' && hash_equals($storedPassword, $password))
    );

    if ($user && $passwordValid) {
        $_SESSION['user'] = [
            'id'       => (int) ($user['id'] ?? 0),
            'username' => (string) ($user['username'] ?? $user['nama'] ?? $username),
            'role'     => (string) ($user['role'] ?? 'user'),
        ];

        if (function_exists('flashSuccess')) {
            flashSuccess('Berhasil login sebagai ' . $_SESSION['user']['username'] . '.');
        }

        $intendedRaw = (string) ($_SESSION['intended_page'] ?? 'barang/index');
        unset($_SESSION['intended_page']);

        $parts = explode('?', $intendedRaw, 2);
        $routePart = trim($parts[0], '/');
        $queryPart = $parts[1] ?? '';

        if (!preg_match('/^[a-zA-Z0-9_\/-]+$/', $routePart)) {
            $routePart = 'barang/index';
        }

        $targetUrl = $baseUrl . '/' . $routePart . ($queryPart !== '' ? '?' . $queryPart : '');

        if (!headers_sent()) {
            header('Location: ' . $targetUrl);
            exit;
        }
        echo '<script>window.location.href = ' . json_encode($targetUrl) . ';</script>';
        exit;
    }

    $error = 'Username atau password tidak valid.';
}
?>

<style>
    .login-panel {
        max-width: 440px;
        background: #ffffff;
        border: 1px solid #d9e2ec;
        border-radius: 6px;
        padding: 24px;
        margin-top: 8px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
    }
    .login-panel h2 {
        margin: 0 0 6px;
        color: #102a43;
        font-size: 22px;
    }
    .login-subtitle {
        margin: 0 0 18px;
        color: #486581;
        font-size: 14px;
    }
    .login-field {
        margin-bottom: 14px;
    }
    .login-field label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #243b53;
        font-size: 14px;
    }
    .login-field input {
        width: 100%;
        box-sizing: border-box;
        padding: 9px 12px;
        border: 1px solid #bcccdc;
        border-radius: 4px;
        font-size: 14px;
        color: #102a43;
    }
    .login-field input:focus {
        outline: none;
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.14);
    }
    .login-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 18px;
    }
    .btn-primary-blue {
        background: #1d4ed8;
        color: #ffffff;
        border: none;
        padding: 9px 16px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-primary-blue:hover {
        background: #1e40af;
    }
    .btn-secondary-link {
        display: inline-block;
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        color: #334155;
        text-decoration: none;
        font-size: 14px;
        background: #f8fafc;
    }
    .btn-secondary-link:hover {
        background: #e2e8f0;
    }
    .login-alert {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        border-radius: 4px;
        padding: 10px 12px;
        margin-bottom: 14px;
        font-size: 14px;
    }
</style>

<div class="page-content">
    <div class="login-panel">
        <h2>Login</h2>
        <p class="login-subtitle">Silakan masuk untuk mengubah atau menghapus data.</p>

        <?php if (!empty($_SESSION['flash']) && is_array($_SESSION['flash'])): ?>
            <div class="login-alert">
                <?= $escape($_SESSION['flash']['pesan'] ?? ''); ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="login-alert"><?= $escape($error); ?></div>
        <?php endif; ?>

        <form method="post" action="<?= $escape($baseUrl); ?>/login">
            <div class="login-field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= $escape($_POST['username'] ?? ''); ?>" required autofocus>
            </div>
            <div class="login-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="login-actions">
                <button type="submit" class="btn-primary-blue">Masuk</button>
                <a href="<?= $escape($baseUrl); ?>/barang/index" class="btn-secondary-link">Kembali</a>
            </div>
        </form>
    </div>
</div>