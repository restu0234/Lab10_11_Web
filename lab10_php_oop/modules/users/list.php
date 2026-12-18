<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
// modules/users/list.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = '/lab10_php_oop';
$isLoggedIn = !empty($_SESSION['user']);
$currentUserId = (int) ($_SESSION['user']['id'] ?? 0);
$db = new Database();

$escape = function_exists('e')
    ? fn($val) => e((string) $val)
    : fn($val) => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

$users = [];
if ($isLoggedIn) {
    try {
        $res = $db->query('SELECT * FROM users ORDER BY id ASC');
        if ($res) {
            $users = $res->fetch_all(MYSQLI_ASSOC);
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
?>

<section class="content">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
        <h2>Daftar Pengguna</h2>
        <?php if ($isLoggedIn): ?>
            <a href="<?= $escape($baseUrl); ?>/users/add" class="btn">Tambah Pengguna</a>
        <?php endif; ?>
    </div>

    <?php if (function_exists('renderFlash')) { renderFlash(); } ?>

    <?php if (!$isLoggedIn): ?>
        <div class="alert alert-warning">
            Silakan login terlebih dahulu untuk melihat daftar pengguna.
        </div>
        <p>
            <a href="<?= $escape($baseUrl); ?>/login" class="btn">Login</a>
        </p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php $no = 1; foreach ($users as $u): ?>
                        <?php
                        $userId   = (int) ($u['id'] ?? 0);
                        $username = (string) ($u['username'] ?? $u['nama'] ?? '');
                        $role     = (string) ($u['role'] ?? '-');
                        $created  = (string) ($u['created_at'] ?? '-');
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $escape($username); ?></td>
                            <td><?= $escape($role); ?></td>
                            <td><?= $escape($created); ?></td>
                            <td>
                                <?php if ($userId === $currentUserId && $userId > 0): ?>
                                    <span>Akun aktif</span>
                                <?php else: ?>
                                    <a href="<?= $escape($baseUrl); ?>/users/delete?id=<?= $userId; ?>" onclick="return confirm('Hapus akun <?= $escape($username); ?>?');">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Belum ada pengguna</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>