<?php
// modules/barang/list.php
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

$ringkas = function_exists('ringkasTeks')
    ? fn($val, $limit = 30) => ringkasTeks((string) $val, (int) $limit)
    : function ($val, $limit = 30) {
        $val = (string) $val;
        return mb_strlen($val) > $limit ? mb_substr($val, 0, $limit) . '...' : $val;
    };

$barangs = $db->getAllBarang();
$flash = function_exists('getFlash') ? getFlash() : ($_SESSION['flash'] ?? null);
if (!function_exists('getFlash') && isset($_SESSION['flash'])) {
    unset($_SESSION['flash']);
}
?>

<section class="content">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
        <h2>Data Barang</h2>
        <a href="<?= $escape($isLoggedIn ? $baseUrl . '/barang/tambah' : $baseUrl . '/login'); ?>" class="btn">Tambah Barang</a>
    </div>

    <?php if (!empty($flash) && is_array($flash)): ?>
        <div class="alert alert-<?= $escape((string) ($flash['tipe'] ?? 'info')); ?>">
            <?= $escape((string) ($flash['pesan'] ?? '')); ?>
        </div>
    <?php endif; ?>

    <table>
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
            <?php if (!empty($barangs)): ?>
                <?php $no = 1; foreach ($barangs as $row): ?>
                    <?php
                    $idBarang   = (int) ($row['id_barang'] ?? $row['id'] ?? 0);
                    $namaBarang = (string) ($row['nama_barang'] ?? $row['nama'] ?? '');
                    $kategori   = (string) ($row['kategori'] ?? 'Komputer');
                    $hargaJual  = (float) ($row['harga'] ?? $row['harga_jual'] ?? 0);
                    $hargaBeli  = (float) ($row['harga_beli'] ?? $row['harga'] ?? 0);
                    $stok       = (int) ($row['stok'] ?? 0);

                    $gambarRaw = trim((string) ($row['gambar'] ?? ''));
                    if ($gambarRaw !== '' && strpos($gambarRaw, '/') === false) {
                        $gambarPath = 'uploads/barang/' . $gambarRaw;
                    } else {
                        $gambarPath = ltrim($gambarRaw, '/');
                    }
                    $fullGambar = __DIR__ . '/../../' . $gambarPath;
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <?php if ($gambarPath !== '' && is_file($fullGambar)): ?>
                                <img src="<?= $escape($baseUrl . '/' . $gambarPath); ?>" alt="<?= $escape($namaBarang); ?>" width="60">
                            <?php else: ?>
                                <?= $escape($ringkas($namaBarang, 30)); ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $escape($namaBarang); ?></td>
                        <td><?= $escape($kategori); ?></td>
                        <td><?= $escape($rupiah($hargaJual)); ?></td>
                        <td><?= $escape($rupiah($hargaBeli)); ?></td>
                        <td><?= $stok; ?></td>
                        <td>
                            <?php if ($isLoggedIn): ?>
                                <a href="<?= $escape($baseUrl); ?>/barang/ubah?id=<?= $idBarang; ?>">Ubah</a>
                                |
                                <a href="<?= $escape($baseUrl); ?>/barang/delete?id=<?= $idBarang; ?>" class="btn-delete" data-confirm="Hapus data ini?" onclick="return confirm('Hapus data ini?');">Hapus</a>
                            <?php else: ?>
                                <a href="<?= $escape($baseUrl); ?>/login">Login untuk Ubah/Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">Belum ada data</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>