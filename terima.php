<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: form_input.php"); exit; }
$hobi = $_POST["hobi"] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Hasil</title></head>
<body>
<h2>Data yang Dikirim</h2>
<ul>
  <li>Nama: <?= e($_POST["nama"] ?? "") ?></li>
  <li>Email: <?= e($_POST["email"] ?? "") ?></li>
  <li>Tanggal Lahir: <?= e($_POST["tgl_lahir"] ?? "") ?></li>
  <li>Jenis Kelamin: <?= e($_POST["jenis_kelamin"] ?? "") ?></li>
  <li>Agama: <?= e($_POST["agama"] ?? "") ?></li>
  <li>Hobi: <?= e(implode(", ", (array)$hobi)) ?></li>
  <li>Alamat: <?= nl2br(e($_POST["alamat"] ?? "")) ?></li>
</ul>
<a href="form_input.php">Kembali</a>
</body>
</html>
