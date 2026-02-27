<?php
session_start();
require 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM barang WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$id])) {
        $_SESSION['pesan'] = "Barang telah berhasil dihapus dari sistem.";
    } else {
        $_SESSION['error'] = "Gagal menghapus barang.";
    }
}

header("Location: index.php");
exit;