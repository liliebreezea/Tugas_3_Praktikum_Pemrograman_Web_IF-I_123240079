<?php
require_once(__DIR__ . "/koneksi.php");

$id = $_POST["id"] ?? '';

if ($id) {
    $sql = "DELETE FROM mahasiswa WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data.";
    }
} else {
    echo "ID tidak ditemukan.";
}
?>