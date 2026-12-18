<?php
// module/artikel/tambah.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = $baseUrl ?? '/lab10_php_oop';
$error   = '';

$escape = function_exists('e')
    ? fn($val) => e((string) $val)
    : fn($val) => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

if (empty($_SESSION['user'])) {
    $queryString = $_SERVER['QUERY_STRING'] ?? '';
    $_SESSION['intended_page'] = 'artikel/tambah' . ($queryString !== '' ? '?' . $queryString : '');
    if (function_exists('flashError')) {
        flashError('Silakan login terlebih dahulu untuk menambah data artikel.');
    }
    $_SESSION['flash'] = [
        'tipe'  => 'error',
        'pesan' => 'Silakan login terlebih dahulu untuk menambah data artikel.',
    ];

    $loginUrl = $baseUrl . '/login';
    if (!headers_sent()) {
        header('Location: ' . $loginUrl);
        exit;
    }
    echo '<script>window.location.href = ' . json_encode($loginUrl) . ';</script>';
    exit;
}

$db = new Database();
$listKategori = $db->getAllKategori();

$kategoriOptions = [];
foreach ($listKategori as $kat) {
    $kategoriOptions[$kat["nama_kategori"]] = $kat["nama_kategori"];
}
if (empty($kategoriOptions)) {
    $kategoriOptions = ["Umum" => "Umum", "Teknologi" => "Teknologi", "Tutorial" => "Tutorial"];
}

$data = [
    "judul"    => "",
    "kategori" => array_key_first($kategoriOptions),
    "status"   => "draft",
    "tag"      => [],
    "isi"      => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["judul"]    = trim((string) ($_POST["judul"] ?? ""));
    $data["kategori"] = trim((string) ($_POST["kategori"] ?? ""));
    $data["status"]   = trim((string) ($_POST["status"] ?? "draft"));
    $data["tag"]      = isset($_POST["tag"]) && is_array($_POST["tag"]) ? $_POST["tag"] : [];
    $data["isi"]      = trim((string) ($_POST["isi"] ?? ""));

    if ($data["judul"] === "") {
        $error = "Judul wajib diisi.";
    } elseif ($data["kategori"] === "") {
        $error = "Kategori wajib dipilih.";
    } elseif (!in_array($data["status"], ["draft", "publish"], true)) {
        $error = "Status tidak valid.";
    } elseif ($data["isi"] === "") {
        $error = "Isi artikel wajib diisi.";
    } else {
        try {
            $tagStr = implode(", ", array_map("trim", $data["tag"]));
            if ($db->insertArtikel($data["judul"], $data["kategori"], $data["status"], $tagStr, $data["isi"])) {
                if (function_exists('setFlash')) {
                    setFlash('success', 'Artikel berhasil disimpan.');
                } elseif (function_exists('flashSuccess')) {
                    flashSuccess('Artikel berhasil disimpan.');
                }

                $targetUrl = $baseUrl . '/artikel/index';
                if (!headers_sent()) {
                    header('Location: ' . $targetUrl);
                    exit;
                }
                echo '<script>window.location.href = ' . json_encode($targetUrl) . ';</script>';
                exit;
            } else {
                $error = "Gagal menyimpan artikel ke database.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = "Terjadi kesalahan saat menyimpan data artikel.";
        }
    }
}
?>
<section class="content">
    <h2>Tambah Artikel</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= $escape($error); ?></div>
    <?php endif; ?>

    <?php
    $form = new Form("", "Simpan Artikel");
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
    ?>
</section>