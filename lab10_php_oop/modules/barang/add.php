<?php
// modules/barang/add.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl   = '/lab10_php_oop';
$error     = '';
$nama      = '';
$kategori  = 'Komputer';
$hargaJual = 0;
$hargaBeli = 0;
$stok      = 0;

$allowedKategori = ['Komputer', 'Elektronik', 'Hand Phone'];

$escape = function_exists('e')
    ? fn($val) => e((string) $val)
    : fn($val) => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim((string) ($_POST['nama'] ?? $_POST['nama_barang'] ?? ''));
    $kategori  = trim((string) ($_POST['kategori'] ?? 'Komputer'));
    $hargaJual = (int) ($_POST['harga_jual'] ?? $_POST['harga'] ?? 0);
    $hargaBeli = (int) ($_POST['harga_beli'] ?? $_POST['harga'] ?? 0);
    $stok      = (int) ($_POST['stok'] ?? 0);
    $gambarDb  = '';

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

            $fields = [];
            $values = [];

            if (in_array('nama', $columns, true)) {
                $fields[] = 'nama';
                $values[] = "'" . addslashes($nama) . "'";
            } elseif (in_array('nama_barang', $columns, true)) {
                $fields[] = 'nama_barang';
                $values[] = "'" . addslashes($nama) . "'";
            }

            if (in_array('kategori', $columns, true)) {
                $fields[] = 'kategori';
                $values[] = "'" . addslashes($kategori) . "'";
            }

            $hargaUtama = $hargaJual > 0 ? $hargaJual : $hargaBeli;
            if (in_array('harga_jual', $columns, true)) {
                $fields[] = 'harga_jual';
                $values[] = (string) $hargaJual;
            }
            if (in_array('harga_beli', $columns, true)) {
                $fields[] = 'harga_beli';
                $values[] = (string) $hargaBeli;
            }
            if (in_array('harga', $columns, true)) {
                $fields[] = 'harga';
                $values[] = (string) $hargaUtama;
            }

            if (in_array('stok', $columns, true)) {
                $fields[] = 'stok';
                $values[] = (string) $stok;
            }

            if (in_array('gambar', $columns, true)) {
                $fields[] = 'gambar';
                $values[] = "'" . addslashes($gambarDb) . "'";
            }

            $saved = false;
            if (!empty($fields)) {
                $sql = 'INSERT INTO data_barang (' . implode(', ', $fields) . ') VALUES (' . implode(', ', $values) . ')';
                $saved = (bool) $db->query($sql);
            } else {
                $namaFallback = $nama;
                $saved = (bool) $db->insertBarang($namaFallback, $stok, (float) $hargaUtama);
            }

            if ($saved) {
                if (function_exists('setFlash')) {
                    setFlash('success', 'Data barang berhasil ditambahkan.');
                } elseif (function_exists('flashSuccess')) {
                    flashSuccess('Data barang berhasil ditambahkan.');
                }

                $targetUrl = $baseUrl . '/barang/index';
                if (!headers_sent()) {
                    header('Location: ' . $targetUrl);
                    exit;
                }
                echo '<script>window.location.href = ' . json_encode($targetUrl) . ';</script>';
                exit;
            } else {
                $error = 'Gagal menyimpan data barang ke database.';
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Terjadi kesalahan saat menyimpan data barang.';
        }
    }
}
?>

<section class="content">
    <h2>Tambah Barang</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= $escape($error); ?></div>
    <?php endif; ?>

    <form method="post" action="<?= $escape($baseUrl); ?>/barang/tambah" enctype="multipart/form-data" class="form-box">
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
            <input type="file" id="file_gambar" name="file_gambar" accept="image/*">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="<?= $escape($baseUrl); ?>/barang/index" class="btn btn-outline">Kembali</a>
        </div>
    </form>
</section>