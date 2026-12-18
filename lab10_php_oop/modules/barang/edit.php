<?php
// modules/barang/edit.php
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
    $_SESSION['intended_page'] = 'barang/ubah' . ($queryString !== '' ? '?' . $queryString : '');
    if (function_exists('flashError')) {
        flashError('Silakan login terlebih dahulu untuk mengubah data barang.');
    }
    $_SESSION['flash'] = [
        'tipe'  => 'error',
        'pesan' => 'Silakan login terlebih dahulu untuk mengubah data barang.',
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

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0 && isset($_POST['id'])) {
    $id = (int) $_POST['id'];
}

$data = $id > 0 ? $db->getBarangById($id) : null;

if (!$data) {
    echo '<section class="content">';
    echo '<div class="alert alert-error">Data barang tidak ditemukan.</div>';
    echo '<p><a href="' . $escape($baseUrl . '/barang/index') . '" class="btn btn-outline">Kembali ke Data Barang</a></p>';
    echo '</section>';
    return;
}

$allowedKategori = ['Komputer', 'Elektronik', 'Hand Phone', 'Umum', 'Peralatan'];

$nama      = (string) ($data['nama'] ?? $data['nama_barang'] ?? '');
$kategori  = (string) ($data['kategori'] ?? 'Komputer');
$hargaJual = (int) ($data['harga_jual'] ?? $data['harga'] ?? 0);
$hargaBeli = (int) ($data['harga_beli'] ?? $data['harga'] ?? 0);
$stok      = (int) ($data['stok'] ?? 0);
$gambarLama = (string) ($data['gambar'] ?? '');

if (!in_array($kategori, $allowedKategori, true)) {
    $kategori = 'Komputer';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim((string) ($_POST['nama'] ?? $_POST['nama_barang'] ?? ''));
    $kategori  = trim((string) ($_POST['kategori'] ?? 'Komputer'));
    $hargaJual = (int) ($_POST['harga_jual'] ?? $_POST['harga'] ?? 0);
    $hargaBeli = (int) ($_POST['harga_beli'] ?? $_POST['harga'] ?? 0);
    $stok      = (int) ($_POST['stok'] ?? 0);
    $gambarDb  = $gambarLama;

    if (!in_array($kategori, $allowedKategori, true)) {
        $kategori = 'Komputer';
    }

    if ($nama === '') {
        $error = 'Nama barang wajib diisi.';
    } elseif ($hargaJual < 0 || $hargaBeli < 0 || $stok < 0) {
        $error = 'Harga dan stok tidak boleh bernilai negatif.';
    } else {
        if (!empty($_FILES['file_gambar']['name'])) {
            $uploadError = (int) ($_FILES['file_gambar']['error'] ?? UPLOAD_ERR_NO_FILE);

            if ($uploadError !== UPLOAD_ERR_OK) {
                $error = 'Gagal mengunggah gambar (kode error: ' . $uploadError . ').';
            } else {
                $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                $origName   = basename((string) $_FILES['file_gambar']['name']);
                $ext        = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

                if (!in_array($ext, $allowedExt, true)) {
                    $error = 'Format gambar harus JPG, JPEG, PNG, WEBP, atau GIF.';
                } else {
                    $uploadDir = __DIR__ . '/../../assets/gambar/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }

                    $safeBase = preg_replace('/[^A-Za-z0-9._-]/', '_', pathinfo($origName, PATHINFO_FILENAME));
                    $filename = time() . '_' . $safeBase . '.' . $ext;
                    $destPath = $uploadDir . $filename;

                    if (move_uploaded_file((string) $_FILES['file_gambar']['tmp_name'], $destPath)) {
                        $gambarDb = 'assets/gambar/' . $filename;
                    } else {
                        $error = 'File gambar gagal dipindahkan ke folder tujuan.';
                    }
                }
            }
        }
    }

    if ($error === '') {
        try {
            $colsRes = $db->query("SHOW COLUMNS FROM data_barang");
            $columns = [];
            if ($colsRes) {
                while ($col = $colsRes->fetch_assoc()) {
                    $columns[] = $col['Field'];
                }
            }

            $pkCol = in_array('id_barang', $columns, true)
                ? 'id_barang'
                : (in_array('id', $columns, true) ? 'id' : 'id_barang');

            $sets = [];
            if (in_array('nama', $columns, true)) {
                $sets[] = "nama = '" . addslashes($nama) . "'";
            } elseif (in_array('nama_barang', $columns, true)) {
                $sets[] = "nama_barang = '" . addslashes($nama) . "'";
            }

            if (in_array('kategori', $columns, true)) {
                $sets[] = "kategori = '" . addslashes($kategori) . "'";
            }

            $hargaUtama = $hargaJual > 0 ? $hargaJual : $hargaBeli;
            if (in_array('harga_jual', $columns, true)) {
                $sets[] = 'harga_jual = ' . (int) $hargaJual;
            }
            if (in_array('harga_beli', $columns, true)) {
                $sets[] = 'harga_beli = ' . (int) $hargaBeli;
            }
            if (in_array('harga', $columns, true)) {
                $sets[] = 'harga = ' . (int) $hargaUtama;
            }

            if (in_array('stok', $columns, true)) {
                $sets[] = 'stok = ' . (int) $stok;
            }

            if (in_array('gambar', $columns, true) && $gambarDb !== '') {
                $sets[] = "gambar = '" . addslashes($gambarDb) . "'";
            }

            $saved = false;
            if (!empty($sets)) {
                $sql = 'UPDATE data_barang SET ' . implode(', ', $sets) . ' WHERE ' . $pkCol . ' = ' . (int) $id;
                $saved = (bool) $db->query($sql);
            } else {
                $saved = (bool) $db->updateBarang($id, $nama, $stok, (float) $hargaUtama);
            }

            if ($saved) {
                if (function_exists('setFlash')) {
                    setFlash('success', 'Data barang berhasil diperbarui.');
                } elseif (function_exists('flashSuccess')) {
                    flashSuccess('Data barang berhasil diperbarui.');
                }

                $targetUrl = $baseUrl . '/barang/index';
                if (!headers_sent()) {
                    header('Location: ' . $targetUrl);
                    exit;
                }
                echo '<script>window.location.href = ' . json_encode($targetUrl) . ';</script>';
                exit;
            } else {
                $error = 'Gagal memperbarui data barang.';
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Terjadi kesalahan saat memperbarui data barang.';
        }
    }
}
?>

<section class="content">
    <h2>Ubah Barang</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= $escape($error); ?></div>
    <?php endif; ?>

    <form method="post" action="<?= $escape($baseUrl); ?>/barang/ubah?id=<?= (int) $id; ?>" enctype="multipart/form-data" class="form-box">
        <input type="hidden" name="id" value="<?= (int) $id; ?>">

        <div class="form-group">
            <label for="nama">Nama Barang</label>
            <input type="text" id="nama" name="nama" value="<?= $escape($nama); ?>" required>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori">
                <?php foreach ($allowedKategori as $kat): ?>
                    <option value="<?= $escape($kat); ?>" <?= ($kategori === $kat) ? 'selected' : ''; ?>>
                        <?= $escape($kat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="harga_jual">Harga Jual</label>
            <input type="number" id="harga_jual" name="harga_jual" min="0" value="<?= (int) $hargaJual; ?>" required>
        </div>

        <div class="form-group">
            <label for="harga_beli">Harga Beli</label>
            <input type="number" id="harga_beli" name="harga_beli" min="0" value="<?= (int) $hargaBeli; ?>" required>
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" value="<?= (int) $stok; ?>" required>
        </div>

        <div class="form-group">
            <label for="file_gambar">File Gambar</label>
            <?php if ($gambarLama !== ''): ?>
                <div style="margin-bottom: 8px;">
                    <img src="<?= $escape($baseUrl . '/' . ltrim($gambarLama, '/')); ?>" alt="<?= $escape($nama); ?>" width="80">
                </div>
            <?php endif; ?>
            <input type="file" id="file_gambar" name="file_gambar" accept="image/*">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Perbarui Barang</button>
            <a href="<?= $escape($baseUrl); ?>/barang/index" class="btn btn-outline">Kembali</a>
        </div>
    </form>
</section>