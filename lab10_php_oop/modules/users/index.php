<?php
$db = new Database();

if (isset($_GET["hapus"])) {
    $idHapus = (int)$_GET["hapus"];
    if ($idHapus > 0 && $db->deleteUser($idHapus)) {
        echo '<div class="alert-success">Data user berhasil dihapus.</div>';
    } else {
        echo '<div class="alert-error">Data user gagal dihapus.</div>';
    }
}

$users = $db->getAllUsers();
?>
<h2>Data Users</h2>
<p>
    <a class="btn-link" href="/lab10_php_oop/user/tambah">+ Tambah User</a>
</p>

<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($users)): ?>
            <tr>
                <td colspan="4">Belum ada data pada tabel <code>users</code>.</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($users as $u): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars((string)($u["nama"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars((string)($u["email"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <a href="/lab10_php_oop/user/index?hapus=<?= (int)($u["id"] ?? 0) ?>" onclick="return confirm('Hapus user ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>