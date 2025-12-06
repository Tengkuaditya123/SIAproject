<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | SIA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .card-custom {
            font-size: 13px;
            width: 100%;
            box-shadow: 0 3px 8px rgba(0,0,0,0.25);
            border-radius: 10px;
        }
        .card-custom table {
            font-size: 12px;
        }
        .card-custom .card-body {
            padding: 0.5rem;
        }
        .card-custom .text-end a {
            font-size: 12px;
        }
        .card-custom .table th,
        .card-custom .table td {
            padding: 0.25rem 0.5rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Sistem Informasi Akademik</a>
        <div class="d-flex">
            <a href="mahasiswa.php" class="btn btn-light btn-sm me-2">Mahasiswa</a>
            <a href="dosen.php" class="btn btn-light btn-sm me-2">Dosen</a>
            <a href="matkul.php" class="btn btn-light btn-sm me-2">Mata Kuliah</a>
            <a href="nilai.php" class="btn btn-light btn-sm me-2">Nilai</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="p-4 rounded-4 mb-4 shadow-sm" 
         style="background: linear-gradient(135deg, #0d6efd, #0b5ed7); color: white;">
        
        <h3 class="fw-bold mb-1" style="letter-spacing: .5px;">
            👋 Selamat Datang, <?= $_SESSION['username']; ?>!
        </h3>

        <p class="mb-0" style="font-size: 14px; opacity: .9;">
            Silakan gunakan menu navigasi di atas untuk mengelola data akademik dengan mudah.
        </p>
    </div>
</div>

<div class="container mt-4">
    <div class="row g-3 mb-3">
        <!-- Baris 1 -->
        <div class="col-lg-6 col-md-12">
            <?php include 'card_matkul.php'; ?>
        </div>
        <div class="col-lg-6 col-md-12">
            <?php include 'card_dosen.php'; ?>
        </div>
    </div>

    <div class="row g-3">
        <!-- Baris 2 -->
        <div class="col-lg-6 col-md-12">
            <?php include 'card_mahasiswa.php'; ?>
        </div>
        <div class="col-lg-6 col-md-12">
            <?php include 'card_nilai.php'; ?>
        </div>
    </div>
</div>

</body>
</html>
