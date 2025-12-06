<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['username'])) {
    header("location: index.php");
    exit;
}

// Tambah data
if (isset($_POST['tambah'])) {
    $kode = $_POST['kode_matkul'];
    $nama = $_POST['nama_matkul'];
    $sks  = $_POST['sks'];

    mysqli_query($koneksi, "INSERT INTO matkul (kode_matkul, nama_matkul, sks) VALUES ('$kode', '$nama', '$sks')");
    header("location: matkul.php");
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM matkul WHERE kode_matkul='$kode'");
    header("location: matkul.php");
    exit;
}

// Update data
if (isset($_POST['update'])) {
    $kode = $_POST['kode_matkul'];
    $nama = $_POST['nama_matkul'];
    $sks  = $_POST['sks'];

    mysqli_query($koneksi, "UPDATE matkul SET nama_matkul='$nama', sks='$sks' WHERE kode_matkul='$kode'");
    header("location: matkul.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah | SIA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f6f9fc; }
        .table-container {
            background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        }
        .navbar { border-radius: 0 0 15px 15px; }
        .btn-add { margin-bottom: 15px; }
        .badge-sks { background-color: #0d6efd; color: #fff; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand">Sistem Infromasi Akademik</a>
        <div class="d-flex">
            <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="table-container">
        <h3>Data Mata Kuliah</h3>

        <!-- Tombol Tambah -->
        <button class="btn btn-success btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Mata Kuliah</button>

        <!-- Pencarian -->
        <div class="mb-3">
            <input type="text" id="search" class="form-control form-control-sm" placeholder="Cari kode atau nama mata kuliah">
        </div>

        <!-- Tabel -->
        <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-primary">
                <tr class="text-center">
                    <th style="width:50px;">No</th>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th style="width:80px;">SKS</th>
                    <th style="width:140px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="matkulTable">
            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM matkul ORDER BY nama_matkul ASC");
            while ($row = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td class="text-center"><?= $no ?></td>
                    <td><?= $row['kode_matkul'] ?></td>
                    <td><?= $row['nama_matkul'] ?></td>
                    <td class="text-center"><span class="badge badge-sks"><?= $row['sks'] ?></span></td>
                    <td class="text-center">
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['kode_matkul'] ?>">Edit</button>
                        <a href="?hapus=<?= $row['kode_matkul'] ?>" onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row['kode_matkul'] ?>" >
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h5 class="modal-title">Edit Data Mata Kuliah</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="kode_matkul" value="<?= $row['kode_matkul'] ?>">
                                    <div class="mb-3">
                                        <label>Nama Mata Kuliah</label>
                                        <input type="text" name="nama_matkul" class="form-control" value="<?= $row['nama_matkul'] ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>SKS</label>
                                        <input type="number" name="sks" class="form-control" value="<?= $row['sks'] ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="update" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php $no++; } ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Tambah Mata Kuliah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kode Mata Kuliah</label>
                        <input type="text" name="kode_matkul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Mata Kuliah</label>
                        <input type="text" name="nama_matkul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>SKS</label>
                        <input type="number" name="sks" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('search').addEventListener('keyup', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#matkulTable tr').forEach(r => {
        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
</body>
</html>
