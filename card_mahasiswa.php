<?php
include 'koneksi.php';

$no = 1;
$data = mysqli_query($koneksi, "SELECT nim, nama, prodi, angkatan FROM mahasiswa ORDER BY angkatan DESC LIMIT 5");
?>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="p-3 bg-gradient" style="background: linear-gradient(135deg, #ffc107, #ffb300);">
        <h6 class="m-0 fw-bold text-dark">
            <i class="bi bi-mortarboard-fill me-1"></i> Data Mahasiswa
        </h6>
    </div>

    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr style="font-size: 13px; letter-spacing: .5px;" class="text-warning fw-semibold">
                    <th class="text-center">No</th>
                    <th class="text-center">NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th class="text-center">Angkatan</th>
                </tr>
            </thead>

            <tbody style="font-size: 14px;">
            <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td class="text-center fw-semibold"><?= $no ?></td>
                    <td class="text-center"><?= $row['nim'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['prodi'] ?></td>
                    <td class="text-center"><?= $row['angkatan'] ?></td>
                </tr>
            <?php $no++; } ?>
            </tbody>
        </table>
    </div>

    <div class="p-2 text-end">
        <a href="mahasiswa.php" class="text-warning small fw-semibold text-decoration-none">
            Lihat semua →
        </a>
    </div>
</div>

<!-- OPTIONAL: Bootstrap Icons (jika belum ada) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
