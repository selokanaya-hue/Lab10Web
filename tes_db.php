<?php
require_once __DIR__ . '/class/Database.php';
try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    echo $db->insertUser("Kanaya", "kanaya@example.com") ? "Insert berhasil.<br>" : "Insert gagal.<br>";

    foreach ($db->getAllUsers() as $u) {
        echo htmlspecialchars($u["id"] . " - " . $u["nama"] . " - " . $u["email"]) . "<br>";
    }

    echo $db->deleteUser(1) ? "Delete berhasil." : "Delete gagal.";
} catch (Throwable $e) {
    echo "Gagal: " . htmlspecialchars($e->getMessage());
}
