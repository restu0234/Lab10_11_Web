<?php
$baseUrl     = $baseUrl ?? '/lab10_php_oop';
$pesanKontak = '';
$errorKontak = '';
$namaKontak  = '';
$emailKontak = '';
$catatan     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKontak  = trim((string) ($_POST['nama'] ?? ''));
    $emailKontak = trim((string) ($_POST['email'] ?? ''));
    $catatan     = trim((string) ($_POST['pesan'] ?? ''));

    if ($namaKontak === '') {
        $errorKontak = 'Nama wajib diisi.';
    } elseif (!validasiEmail($emailKontak)) {
        $errorKontak = 'Alamat email tidak valid.';
    } elseif ($catatan === '') {
        $errorKontak = 'Pesan wajib diisi.';
    } else {
        $ringkasan = ringkasTeks($catatan, 60);
        $pesanKontak = 'Pesan berhasil divalidasi untuk ' . $namaKontak . ': "' . $ringkasan . '"';
    }
}
?>

<section class="content">
    <h2>Kontak</h2>
    <p>Silakan kirim pesan melalui formulir berikut.</p>

    <?php if ($errorKontak !== ''): ?>
        <div class="alert alert-error"><?php echo e($errorKontak); ?></div>
    <?php endif; ?>

    <?php if ($pesanKontak !== ''): ?>
        <div class="alert alert-success"><?php echo e($pesanKontak); ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo e($baseUrl); ?>/index.php/kontak" class="form-box">
        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?php echo e($namaKontak); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo e($emailKontak); ?>" required>
        </div>
        <div class="form-group">
            <label for="pesan">Pesan</label>
            <textarea id="pesan" name="pesan" rows="4" required><?php echo e($catatan); ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Kirim Pesan</button>
        </div>
    </form>
</section>