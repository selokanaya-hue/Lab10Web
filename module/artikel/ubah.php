<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArtikel($id);

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}

$error = "";
$data = ["judul" => $artikel["judul"], "isi" => $artikel["isi"], "status" => $artikel["status"]];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["judul"]  = trim($_POST["judul"] ?? "");
    $data["isi"]    = trim($_POST["isi"] ?? "");
    $data["status"] = $_POST["status"] ?? "draft";

    if ($data["judul"] === "" || $data["isi"] === "") {
        $error = "Judul dan isi wajib diisi.";
    } elseif (!in_array($data["status"], ["draft", "publish"], true)) {
        $error = "Status tidak valid.";
    } elseif ($db->updateArtikel($id, $data["judul"], $data["isi"], $data["status"])) {
        header("Location: /lab10_php_oop/artikel/index");
        exit;
    } else {
        $error = "Data gagal diubah.";
    }
}

$form = new Form("", "Update Artikel"); // action kosong = tetap ke URL ?id=...
$form->addField("judul", "Judul", "text", [], ["required" => true, "default" => $data["judul"]]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true, "default" => $data["isi"]]);
$form->addField("status", "Status", "select",
    ["draft" => "Draft", "publish" => "Publish"], ["default" => $data["status"]]);
?>
<h2>Ubah Artikel</h2>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
