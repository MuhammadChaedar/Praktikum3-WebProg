<?php
require 'connection.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) header("Location: index.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];

    $sql = "UPDATE barang SET kode_barang = ?, nama_barang = ?, stok = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$kode, $nama, $stok, $id])) {
        session_start();
        $_SESSION['pesan'] = "Data barang berhasil diperbarui!";
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang - INVENTA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark"><i class="fas fa-edit me-2 text-warning"></i>Edit Barang</h3>
                    <p class="text-muted">Perbarui informasi barang</p>
                </div>
                
                <div class="card p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">KODE BARANG</label>
                            <input type="text" name="kode_barang" class="form-control" value="<?= htmlspecialchars($data['kode_barang']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">NAMA BARANG</label>
                            <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($data['nama_barang']) ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-secondary small fw-bold">JUMLAH STOK</label>
                            <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning shadow-sm">Simpan Perubahan</button>
                            <a href="index.php" class="btn btn-light text-muted">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>