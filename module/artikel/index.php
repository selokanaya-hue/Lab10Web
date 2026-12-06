<?php
$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus_id"])) {
    $db->deleteArtikel((int)$_POST["hapus_id"]);
    header("Location: /lab10_php_oop/artikel/index");
    exit;
}
$daftar = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
<br><br>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Judul</th><th>Status</th><th>Aksi</th></tr>
  <?php foreach ($daftar as $a): ?>
  <tr>
    <td><?= (int)$a["id"] ?></td>
    <td><?= htmlspecialchars($a["judul"]) ?></td>
    <td><?= htmlspecialchars($a["status"]) ?></td>
    <td>
      <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
      <form method="post" style="display:inline" onsubmit="return confirm('Hapus artikel ini?')">
        <input type="hidden" name="hapus_id" value="<?= (int)$a["id"] ?>">
        <button type="submit">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$daftar): ?>
  <tr><td colspan="4">Belum ada artikel.</td></tr>
  <?php endif; ?>
</table>
