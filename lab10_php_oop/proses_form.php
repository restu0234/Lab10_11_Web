<?php
function e($val)
{
    return htmlspecialchars((string)$val, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

$nama          = trim($_POST["nama"] ?? "");
$tanggal_lahir = trim($_POST["tanggal_lahir"] ?? "");
$email         = trim($_POST["email"] ?? "");
$pass          = $_POST["pass"] ?? "";
$jenis_kelamin = trim($_POST["jenis_kelamin"] ?? "");
$agama         = trim($_POST["agama"] ?? "");
$hobi          = $_POST["hobi"] ?? [];
$alamat        = trim($_POST["alamat"] ?? "");

$hobiList = is_array($hobi) ? implode(", ", array_map("e", $hobi)) : e($hobi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Input Form</title>
</head>
<body>
    <h2>Data yang Diterima (POST)</h2>
    <ul>
        <li><strong>Nama Lengkap:</strong> <?= e($nama) ?></li>
        <li><strong>Tanggal Lahir:</strong> <?= e($tanggal_lahir) ?></li>
        <li><strong>Email:</strong> <?= e($email) ?></li>
        <li><strong>Password:</strong> <?= $pass !== "" ? str_repeat("*", strlen($pass)) : "-" ?></li>
        <li><strong>Jenis Kelamin:</strong> <?= e($jenis_kelamin) ?></li>
        <li><strong>Agama:</strong> <?= e($agama) ?></li>
        <li><strong>Hobi:</strong> <?= $hobiList !== "" ? $hobiList : "-" ?></li>
        <li><strong>Alamat Lengkap:</strong> <?= nl2br(e($alamat)) ?></li>
    </ul>
    <a href="form_input.php">Kembali ke Form</a>
</body>
</html>