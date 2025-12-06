<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($page_title) ? $page_title : 'SIA'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Lora:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/user-theme.css">
</head>
<body>

<!-- Topbar -->
<nav class="navbar topbar navbar-expand-lg" aria-label="Main navigation">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="dashboard.php">SIA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topbarNav" aria-controls="topbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="topbarNav">
      <ul class="navbar-nav ms-auto d-none d-lg-flex align-items-center">
        <li class="nav-item me-2"><a class="btn btn-light btn-sm" href="mahasiswa.php">Mahasiswa</a></li>
        <li class="nav-item me-2"><a class="btn btn-light btn-sm" href="dosen.php">Dosen</a></li>
        <li class="nav-item me-2"><a class="btn btn-light btn-sm" href="matkul.php">Mata Kuliah</a></li>
        <li class="nav-item me-2"><a class="btn btn-light btn-sm" href="nilai.php">Nilai</a></li>
        <li class="nav-item me-2">
          <button id="themeToggle" type="button" class="btn btn-sm btn-outline-secondary" aria-pressed="false" title="Toggle theme">🌙</button>
        </li>
        <li class="nav-item"><a href="logout.php" class="btn btn-danger btn-sm">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse" aria-label="Sidebar">
      <div class="position-sticky">
        <div class="sidebar-brand">SIA</div>
        <ul class="nav flex-column">
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="mahasiswa.php">Mahasiswa</a></li>
          <li class="nav-item"><a class="nav-link" href="dosen.php">Dosen</a></li>
          <li class="nav-item"><a class="nav-link" href="matkul.php">Mata Kuliah</a></li>
          <li class="nav-item"><a class="nav-link" href="nilai.php">Nilai</a></li>
          <li class="nav-item mt-3 px-3"><a href="logout.php" class="btn btn-danger btn-sm w-100">Logout</a></li>
        </ul>
      </div>
    </nav>

    <!-- Main content start -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

<!-- Logout modal shared -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Konfirmasi Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">Apakah Anda yakin ingin keluar dari halaman ini?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <a href="logout.php" class="btn btn-danger">Keluar</a>
      </div>
    </div>
  </div>
</div>
