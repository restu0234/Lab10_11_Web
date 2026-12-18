<?php
require_once __DIR__ . '/../class/produk.php';
?>
<section class="content">
    <h2>Demo Class Produk</h2>
    <?php
    $produk1 = new Produk("PRD-01", "Keyboard Mechanical", 450000, 10);
    $produk1->tampilkanInfo();
    echo "<br>";

    $produk1->ubahHarga(425000);
    $produk1->tambahStok(5);
    $produk1->tampilkanInfo();
    ?>
</section>