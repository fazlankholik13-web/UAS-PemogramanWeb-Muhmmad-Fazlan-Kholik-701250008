<?php
session_start();
require_once 'Inventaris.php';

// Instansiasi Object dari Class Inventaris
$inventarisApp = new Inventaris();
$notifikasi = null;

// Proses Input Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
        $kode     = $_POST['kode'] ?? '';
        $nama     = $_POST['nama'] ?? '';
        $kategori = $_POST['kategori'] ?? '';
        $stok     = $_POST['stok'] ?? 0;
        $harga    = $_POST['harga'] ?? 0;

        $notifikasi = $inventarisApp->tambahBarang($kode, $nama, $kategori, $stok, $harga);
    } elseif (isset($_POST['reset'])) {
        $inventarisApp->hapusSemua();
        $notifikasi = ["status" => true, "pesan" => "Seluruh data inventaris berhasil dikosongkan."];
    }
}

$dataBarang = $inventarisApp->getDaftarBarang();
$totalAset  = $inventarisApp->hitungTotalAset();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengelolaan Inventaris Barang</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">Sistem Pengelolaan Inventaris Barang</h2>
        <p class="text-muted">UAS Pemrograman Web 2 - OOP PHP & Bootstrap</p>
    </div>

    <!-- Notifikasi Validasi -->
    <?php if ($notifikasi !== null): ?>
        <div class="alert <?= $notifikasi['status'] ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show" role="alert">
            <?= $notifikasi['pesan'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Input Barang -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-semibold">
                    Tambah Data Barang
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode" class="form-control" placeholder="Contoh: BRG-001">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Laptop Asus">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Elektronik">Elektronik (Perawatan 5%)</option>
                                <option value="Furnitur">Furnitur (Perawatan 2%)</option>
                                <option value="ATK">ATK (Perawatan 1%)</option>
                                <option value="Lainnya">Lainnya (Perawatan 3%)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" value="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga Satuan (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="Contoh: 5000000">
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary w-100">Simpan Barang</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Output Inventaris -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Daftar Inventaris Barang</span>
                    <form method="POST" action="" class="m-0">
                        <button type="submit" name="reset" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus semua data?')">Reset Data</button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-secondary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                    <th>Biaya Perawatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($dataBarang)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">Belum ada data barang yang diinput.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; ?>
                                    <!-- Perulangan foreach untuk menampilkan data -->
                                    <?php foreach ($dataBarang as $barang): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><span class="badge bg-secondary"><?= $barang['kode'] ?></span></td>
                                            <td><?= $barang['nama'] ?></td>
                                            <td><?= $barang['kategori'] ?></td>
                                            <td><?= $barang['stok'] ?></td>
                                            <td>
                                                <?php if ($barang['status'] == 'Habis'): ?>
                                                    <span class="badge bg-danger">Habis</span>
                                                <?php elseif ($barang['status'] == 'Stok Menipis'): ?>
                                                    <span class="badge bg-warning text-dark">Stok Menipis</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Tersedia</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>Rp <?= number_format($barang['harga'], 0, ',', '.') ?></td>
                                            <td class="fw-semibold">Rp <?= number_format($barang['subtotal'], 0, ',', '.') ?></td>
                                            <td class="text-muted">Rp <?= number_format($barang['perawatan'], 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-info fw-bold">
                                    <td colspan="7" class="text-end">Total Nilai Keseluruhan Aset:</td>
                                    <td colspan="2">Rp <?= number_format($totalAset, 0, ',', '.') ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>