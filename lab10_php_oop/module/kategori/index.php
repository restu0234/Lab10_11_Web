<?php
$db = new Database();

if (isset($_GET["hapus"])) {
    $idHapus = (int)$_GET["hapus"];
    if ($db->deleteKategori($idHapus)) {
        echo '<div class="success">Kategori berhasil dihapus.</div>';
    } else {
        echo '<div class="error">Gagal menghapus kategori.</div>';
    }
}

$daftarKategori = $db->getAllKategori();
?>
<h2>Daftar Kategori</h2>
<p><a href="/lab10_php_oop/kategori/tambah">+ Tambah Kategori</a></p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($daftarKategori)): ?>
            <tr><td colspan="4">Belum ada data kategori.</td></tr>
        <?php else: ?>
            <?php foreach ($daftarKategori as $row): ?>
                <tr>
                    <td><?= (int)$row["id"] ?></td>
                    <td><?= htmlspecialchars($row["nama_kategori"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["keterangan"], ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row["id"] ?>">Ubah</a> |
                        <a href="/lab10_php_oop/kategori/index?hapus=<?= (int)$row["id"] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>