<?php
// module/kategori/tambah.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl      = $baseUrl ?? '/lab10_php_oop';
$error        = '';
$namaKategori = '';
$keterangan   = '';

$escape = function_exists('e')
    ? fn($val) => e((string) $val)
    : fn($val) => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

if (empty($_SESSION['user'])) {
    $queryString = $_SERVER['QUERY_STRING'] ?? '';
    $_SESSION['intended_page'] = 'kategori/tambah' . ($queryString !== '' ? '?' . $queryString : '');
    if (function_exists('flashError')) {
        flashError('Silakan login terlebih dahulu untuk menambah data kategori.');
    }
    $_SESSION['flash'] = [
        'tipe'  => 'error',
        'pesan' => 'Silakan login terlebih dahulu untuk menambah data kategori.',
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
    $keterangan   = trim((string) ($_POST['keterangan'] ?? ''));

    if ($namaKategori === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        try {
            if ($db->insertKategori($namaKategori, $keterangan)) {
                if (function_exists('setFlash')) {
                    setFlash('success', 'Kategori berhasil ditambahkan.');
                } elseif (function_exists('flashSuccess')) {
                    flashSuccess('Kategori berhasil ditambahkan.');
                }

                $targetUrl = $baseUrl . '/kategori/index';
                if (!headers_sent()) {
                    header('Location: ' . $targetUrl);
                    exit;
                }
                echo '<script>window.location.href = ' . json_encode($targetUrl) . ';</script>';
                exit;
            } else {
                $error = 'Gagal menyimpan kategori (pastikan nama tidak duplikat).';
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Terjadi kesalahan saat menyimpan data kategori.';
        }
    }
}
?>

<section class="content">
    <h2>Tambah Kategori</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= $escape($error); ?></div>
    <?php endif; ?>

    <form method="post" action="<?= $escape($baseUrl); ?>/kategori/tambah" class="form-box">
        <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="<?= $escape($namaKategori); ?>" required>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="3"><?= $escape($keterangan); ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Kategori</button>
            <a href="<?= $escape($baseUrl); ?>/kategori/index" class="btn btn-outline">Kembali</a>
        </div>
    </form>
</section>