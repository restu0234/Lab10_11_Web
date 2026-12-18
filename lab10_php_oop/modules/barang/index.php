<?php
// modules/barang/index.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = $baseUrl ?? '/lab10_php_oop';
$isLoggedIn = !empty($_SESSION['user']);
$db = new Database();

$escape = function_exists('e')
    ? fn($val) => e((string) $val)
    : fn($val) => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

$rupiah = function_exists('formatRupiah')
    ? fn($val) => formatRupiah((float) $val)
    : fn($val) => 'Rp ' . number_format((float) $val, 0, ',', '.');

if (isset($_GET["hapus"])) {
    if (!$isLoggedIn) {
        $queryString = $_SERVER['QUERY_STRING'] ?? '';
        $_SESSION['intended_page'] = 'barang/index' . ($queryString !== '' ? '?' . $queryString : '');
        if (function_exists('flashError')) {
            flashError('Silakan login terlebih dahulu untuk menghapus data barang.');
        }
        header('Location: ' . $baseUrl . '/login');
        exit;
    }

    $idHapus = (int) $_GET["hapus"];
    if ($idHapus > 0 && $db->deleteBarang($idHapus)) {
        echo '<div class="alert-success">Data barang berhasil dihapus.</div>';
    } else {
        echo '<div class="alert-error">Data barang gagal dihapus atau ID tidak valid.</div>';
    }
}

$rows = $db->getAllBarang();
$flash = function_exists('getFlash') ? getFlash() : ($_SESSION['flash'] ?? null);
if (!function_exists('getFlash') && isset($_SESSION['flash'])) {
    unset($_SESSION['flash']);
}
?>
<h2>Data Barang</h2>

<?php if (!empty($flash) && is_array($flash)): ?>
    <div class="alert alert-<?= $escape((string) ($flash['tipe'] ?? 'info')); ?>">
        <?= $escape((string) ($flash['pesan'] ?? '')); ?>
    </div>
<?php endif; ?>

<p>
    <a class="btn-link" href="<?= $escape($isLoggedIn ? $baseUrl . '/barang/tambah' : $baseUrl . '/login'); ?>">+ Tambah Barang</a>
</p>

<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="8">Belum ada data pada tabel <code>data_barang</code>.</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($rows as $row): ?>
                <?php
                $idBarang   = (int) ($row["id_barang"] ?? $row["id"] ?? 0);
                $namaBarang = (string) ($row["nama_barang"] ?? $row["nama"] ?? "");
                $kategori   = (string) ($row["kategori"] ?? "Komputer");
                $hargaJual  = (float) ($row["harga_jual"] ?? $row["harga"] ?? 0);
                $hargaBeli  = (float) ($row["harga_beli"] ?? $row["harga"] ?? 0);
                $stok       = (int) ($row["stok"] ?? 0);

                $gambarRaw = trim((string) ($row["gambar"] ?? ""));
                if ($gambarRaw !== '' && strpos($gambarRaw, '/') === false) {
                    $gambarPath = 'uploads/barang/' . $gambarRaw;
                } else {
                    $gambarPath = ltrim($gambarRaw, '/');
                }
                $fullGambar = __DIR__ . '/../../' . $gambarPath;
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <?php if ($gambarPath !== '' && is_file($fullGambar)): ?>
                            <img src="<?= $escape($baseUrl . '/' . $gambarPath); ?>" alt="<?= $escape($namaBarang); ?>" width="60" style="border-radius:4px; object-fit:cover;">
                        <?php else: ?>
                            <span>-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $escape($namaBarang) ?></td>
                    <td><?= $escape($kategori) ?></td>
                    <td><?= $escape($rupiah($hargaJual)) ?></td>
                    <td><?= $escape($rupiah($hargaBeli)) ?></td>
                    <td><?= $stok ?></td>
                    <td>
                        <?php if ($isLoggedIn): ?>
                            <a href="<?= $escape($baseUrl); ?>/barang/ubah?id=<?= $idBarang ?>">Ubah</a> |
                            <a href="<?= $escape($baseUrl); ?>/barang/index?hapus=<?= $idBarang ?>" onclick="return confirm('Hapus data barang ini?')">Hapus</a>
                        <?php else: ?>
                            <a href="<?= $escape($baseUrl); ?>/login">Login untuk Ubah/Hapus</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>