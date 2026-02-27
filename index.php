<?php
require 'connection.php';
session_start();

$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search != '') {
    $stmt = $pdo->prepare("SELECT * FROM barang WHERE nama_barang LIKE ? OR kode_barang LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM barang ORDER BY id DESC");
}
$barang = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt_alert = $pdo->query("SELECT COUNT(*) as total FROM barang WHERE stok < 5");
$stok_rendah = $stmt_alert->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Inventory - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#"><i class="fas fa-boxes me-2"></i>INVENTA</a>
        <div class="d-flex align-items-center">
            <span class="badge bg-danger rounded-pill me-3"><i class="fas fa-bell me-1"></i> <?= $stok_rendah ?> Stok Rendah</span>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold">Manajemen Barang</h2>
            <p class="text-muted">Kelola stok barang gudang Anda dengan lebih mudah.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="tambah.php" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i>Tambah Barang
            </a>
        </div>
    </div>

    <div class="toast-container position-fixed top-0 end-0 p-3">
    <?php if (isset($_SESSION['pesan'])): ?>
        <div id="liveToast" class="toast align-items-center text-white bg-success border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['pesan']; ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        <?php unset($_SESSION['pesan']); ?>
    <?php endif; ?>
</div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama barang atau kode..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100 rounded-3">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card p-2">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($barang as $row): ?>
                    <tr>
                        <td class="ps-4"><?= $no++ ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $row['kode_barang'] ?></span></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= $row['stok'] ?></td>
                        <td>
                            <?php if ($row['stok'] < 5): ?>
                                <span class="badge bg-soft-danger text-danger status-badge" style="background-color: #ffe5e5;">Hampir Habis</span>
                            <?php else: ?>
                                <span class="badge bg-soft-success text-success status-badge" style="background-color: #e5f9e5;">Tersedia</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning border-0"><i class="fas fa-edit"></i></a>
                            <button class="btn btn-sm btn-outline-danger border-0" data-bs-toggle="modal" data-bs-target="#del<?= $row['id'] ?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>

                    <div class="modal fade" id="del<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-body p-4 text-center">
                                    <i class="fas fa-exclamation-triangle text-danger fa-3x mb-3"></i>
                                    <h4 class="fw-bold">Hapus Barang?</h4>
                                    <p class="text-muted">Yakin ingin menghapus <strong><?= $row['nama_barang'] ?></strong>? Data tidak bisa dikembalikan.</p>
                                    <div class="mt-4">
                                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Batal</button>
                                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger px-4">Ya, Hapus</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>