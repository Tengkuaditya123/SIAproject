<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit;
}

// Tambah data
if (isset($_POST['tambah'])) {
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama'];
    $query = "INSERT INTO dosen (nidn, nama) VALUES ('$nidn', '$nama')";
    mysqli_query($koneksi, $query);
    header("Location: dosen.php");
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
    $nidn = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM dosen WHERE nidn='$nidn'");
    header("Location: dosen.php");
    exit;
}

// Update data
if (isset($_POST['update'])) {
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama'];
    mysqli_query($koneksi, "UPDATE dosen SET nama='$nama' WHERE nidn='$nidn'");
    header("Location: dosen.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dosen | SIA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #F6f9fc;
        }
        .table-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        }
        .navbar {
            border-radius: 0 0 15px 15px;
        }
        .btn-add {
            margin-bottom: 15px;
        }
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
        <h3>Data Dosen</h3>
        <!-- Tombol Tambah -->
        <button class="btn btn-success btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Dosen</button>

        <!-- Tabel Dosen -->
        <table class="table table-striped table-bordered">
            <thead class="table-primary text-center">
                <tr>
                    <th>NIDN</th>
                    <th>Nama Dosen</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $data = mysqli_query($koneksi, "SELECT * FROM dosen ORDER BY nama ASC");
            while ($row = mysqli_fetch_assoc($data)) {
                echo "<tr>
                        <td>{$row['nidn']}</td>
                        <td>{$row['nama']}</td>
                        <td class='text-center'>
                            <button class='btn btn-warning btn-sm' data-bs-toggle='modal' data-bs-target='#modalEdit{$row['nidn']}'>Edit</button>
                            <a href='?hapus={$row['nidn']}' onclick='return confirm(\"Yakin hapus data?\")' class='btn btn-danger btn-sm'>Hapus</a>
                        </td>
                      </tr>";
            ?>
            <!-- Modal Edit -->
            <div class="modal fade" id="modalEdit<?php echo $row['nidn']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title">Edit Data Dosen</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="nidn" value="<?php echo $row['nidn']; ?>">
                                <div class="mb-3">
                                    <label>Nama Dosen</label>
                                    <input type="text" name="nama" class="form-control" value="<?php echo $row['nama']; ?>" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="update" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Tambah Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>NIDN</label>
                        <input type="text" name="nidn" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Dosen</label>
                        <input type="text" name="nama" class="form-control" required>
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
