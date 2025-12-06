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
    $nim      = $_POST['nim'];
    $nama     = $_POST['nama'];
    $prodi    = $_POST['prodi'];
    $angkatan = $_POST['angkatan'];

    $query = "INSERT INTO mahasiswa (nim, nama, prodi, angkatan) VALUES ('$nim', '$nama', '$prodi', '$angkatan')";
    mysqli_query($koneksi, $query);
    header("location: mahasiswa.php");
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
    $nim = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'");
    header("location: mahasiswa.php");
    exit;
}

// Update data
if (isset($_POST['update'])) {
    $nim      = $_POST['nim'];
    $nama     = $_POST['nama'];
    $prodi    = $_POST['prodi'];
    $angkatan = $_POST['angkatan'];

    $query = "UPDATE mahasiswa SET nama='$nama', prodi='$prodi', angkatan='$angkatan' WHERE nim='$nim'";
    mysqli_query($koneksi, $query);
    header("location: mahasiswa.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa | SIA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f6f9fc; }
        .table-container {
            background: #fff; 
            padding: 20px; 
            border-radius: 18px; 
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        }
        .navbar { border-radius: 0 0 15px 15px; }
        .btn-add { margin-bottom: 15px; }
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
        <h3>Data Mahasiswa</h3>

        <!-- Tombol Tambah -->
        <button class="btn btn-success btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">
            Tambah Mahasiswa
        </button>

        <!-- Tabel Mahasiswa -->
        <table class="table table-striped table-bordered">
            <thead class="table-primary text-center">
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Angkatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY angkatan DESC");
                while ($row = mysqli_fetch_assoc($data)):
                ?>
                <tr>
                    <td><?= $row['nim'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['prodi'] ?></td>
                    <td><?= $row['angkatan'] ?></td>
                    <td class="text-center">
                        <!-- Tombol Edit -->
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['nim'] ?>">Edit</button>
                        <a href="?hapus=<?= $row['nim'] ?>" onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row['nim'] ?>">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h5 class="modal-title">Edit Data Mahasiswa</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="nim" value="<?= $row['nim'] ?>">
                                    <div class="mb-3">
                                        <label>Nama</label>
                                        <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Prodi</label>
                                        <input type="text" name="prodi" class="form-control" value="<?= $row['prodi'] ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Angkatan</label>
                                        <input type="number" name="angkatan" class="form-control" value="<?= $row['angkatan'] ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="update" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" name="nim" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Prodi</label>
                        <input type="text" name="prodi" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Angkatan</label>
                        <input type="number" name="angkatan" class="form-control" required>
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
</body>
</html>
