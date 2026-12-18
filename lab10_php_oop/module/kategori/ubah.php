<?php
$db = new Database();
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$kategori = $id > 0 ? $db->getKategoriById($id) : null;

if (!$kategori) {
    echo '<div class="error">Data kategori tidak ditemukan.</div>';
    echo '<p><a href="/lab10_php_oop/kategori/index">Kembali ke Daftar Kategori</a></p>';
    return;
}

$namaKategori = $kategori["nama_kategori"];
$keterangan   = $kategori["keterangan"];
$errors       = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $namaKategori = trim($_POST["nama_kategori"] ?? "");
    $keterangan   = trim($_POST["keterangan"] ?? "");

    if ($namaKategori === "") {
        $errors[] = "Nama kategori wajib diisi.";
    }

    if (empty($errors)) {
        if ($db->updateKategori($id, $namaKategori, $keterangan)) {
            echo '<div class="success">Kategori berhasil diperbarui. <a href="/lab10_php_oop/kategori/index">Lihat daftar</a></div>';
        } else {
            $errors[] = "Gagal memperbarui kategori.";
        }
    }
}
?>
<h2>Ubah Kategori</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php
$form = new Form("", "Perbarui Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $namaKategori);
$form->addField("keterangan", "Keterangan", "textarea", [], false, $keterangan);
$form->displayForm();