<?php
$db = new Database();
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$artikel = $id > 0 ? $db->getArtikelById($id) : null;

if (!$artikel) {
    echo '<div class="error">Data artikel tidak ditemukan.</div>';
    echo '<p><a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a></p>';
    return;
}

$listKategori = $db->getAllKategori();
$kategoriOptions = [];
foreach ($listKategori as $kat) {
    $kategoriOptions[$kat["nama_kategori"]] = $kat["nama_kategori"];
}
if (!isset($kategoriOptions[$artikel["kategori"]])) {
    $kategoriOptions[$artikel["kategori"]] = $artikel["kategori"];
}

$existingTags = array_filter(array_map("trim", explode(",", (string)$artikel["tag"])));

$data = [
    "judul"    => $artikel["judul"],
    "kategori" => $artikel["kategori"],
    "status"   => $artikel["status"],
    "tag"      => $existingTags,
    "isi"      => $artikel["isi"],
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["judul"]    = trim($_POST["judul"] ?? "");
    $data["kategori"] = trim($_POST["kategori"] ?? "");
    $data["status"]   = trim($_POST["status"] ?? "draft");
    $data["tag"]      = isset($_POST["tag"]) && is_array($_POST["tag"]) ? $_POST["tag"] : [];
    $data["isi"]      = trim($_POST["isi"] ?? "");

    if ($data["judul"] === "") {
        $errors[] = "Judul wajib diisi.";
    }
    if ($data["isi"] === "") {
        $errors[] = "Isi artikel wajib diisi.";
    }

    if (empty($errors)) {
        $tagStr = implode(", ", array_map("trim", $data["tag"]));
        if ($db->updateArtikel($id, $data["judul"], $data["kategori"], $data["status"], $tagStr, $data["isi"])) {
            echo '<div class="success">Artikel berhasil diperbarui. <a href="/lab10_php_oop/artikel/index">Lihat daftar</a></div>';
        } else {
            $errors[] = "Gagal memperbarui artikel.";
        }
    }
}
?>
<h2>Ubah Artikel</h2>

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
$form = new Form("", "Perbarui Artikel");
$form->addField("judul", "Judul", "text", [], true, $data["judul"]);
$form->addField("kategori", "Kategori", "select", $kategoriOptions, true, $data["kategori"]);
$form->addField("status", "Status", "radio", [
    "draft"   => "Draft",
    "publish" => "Publish"
], true, $data["status"]);
$form->addField("tag", "Tag", "checkbox", [
    "PHP"      => "PHP",
    "OOP"      => "OOP",
    "Database" => "Database"
], false, $data["tag"]);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $data["isi"]);
$form->displayForm();