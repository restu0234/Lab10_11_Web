<?php
$db = new Database();

if (isset($_GET["hapus"])) {
    $idHapus = (int)$_GET["hapus"];
    if ($db->deleteArtikel($idHapus)) {
        echo '<div class="success">Artikel berhasil dihapus.</div>';
    } else {
        echo '<div class="error">Gagal menghapus artikel.</div>';
    }
}

$daftarArtikel = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<p><a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a></p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Isi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($daftarArtikel)): ?>
            <tr><td colspan="7">Belum ada data artikel.</td></tr>
        <?php else: ?>
            <?php foreach ($daftarArtikel as $row): ?>
                <tr>
                    <td><?= (int)$row["id"] ?></td>
                    <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["tag"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= nl2br(htmlspecialchars($row["isi"], ENT_QUOTES, "UTF-8")) ?></td>
                    <td>
                        <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row["id"] ?>" style="color: blue; back;">Ubah</a> |
                        <a href="/lab10_php_oop/artikel/index?hapus=<?= (int)$row["id"] ?>" onclick="return confirm('Hapus artikel ini?')" style="color: red; text-decoration: underline;">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>