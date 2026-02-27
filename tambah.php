<?php
require 'connection.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = trim($_POST['kode_barang']);
    $nama = trim($_POST['nama_barang']);
    $stok = $_POST['stok'];

    if (empty($kode) || empty($nama)) {
        $error = "Semua kolom wajib diisi!";
    } else {
        $sql = "INSERT INTO barang (kode_barang, nama_barang, stok) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$kode, $nama, $stok])) {
            session_start();
            $_SESSION['pesan'] = "Barang baru berhasil ditambahkan!";
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang - INVENTA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary"><i class="fas fa-plus-circle me-2"></i>Tambah Barang</h3>
                    <p class="text-muted">Masukkan detail barang baru ke sistem.</p>
                </div>
                
                <div class="card p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">KODE BARANG</label>
                            <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: ELK-01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">NAMA BARANG</label>
                            <input type="text" name="nama_barang" class="form-control" placeholder="Nama lengkap barang" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-secondary small fw-bold">JUMLAH STOK</label>
                            <input type="number" name="stok" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Barang</button>
                            <a href="index.php" class="btn btn-light text-muted">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>