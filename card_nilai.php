<?php
include 'koneksi.php';

$no = 1;
$data = mysqli_query($koneksi, "SELECT nilai.*, mahasiswa.nama, matkul.nama_matkul
                                FROM nilai
                                JOIN mahasiswa ON nilai.nim = mahasiswa.nim
                                JOIN matkul ON nilai.kode_matkul = matkul.kode_matkul
                                ORDER BY mahasiswa.nama ASC LIMIT 5");
?>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="p-3 bg-gradient" style="background: linear-gradient(135deg, #0dcaf0, #0bbcd9);">
        <h6 class="m-0 fw-bold text-white">
            <i class="bi bi-bar-chart-fill me-1"></i> Data Nilai
        </h6>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0 align-middle text-center">
            <thead>
                <tr class="text-info fw-semibold" style="font-size: 13px; letter-spacing:.5px;">
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Mata Kuliah</th>
                    <th>Nilai</th>
                </tr>
            </thead>

            <tbody style="font-size: 14px;">
            <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td class="fw-semibold"><?= $no ?></td>
                    <td><?= $row['nim'] ?></td>
                    <td class="text-start px-3"><?= $row['nama'] ?></td>
                    <td class="text-start px-3"><?= $row['nama_matkul'] ?></td>
                    <td class="fw-bold"><?= $row['nilai'] ?></td>
                </tr>
            <?php $no++; } ?>
            </tbody>
        </table>
    </div>

    <div class="p-2 text-end">
        <a href="nilai.php" class="text-info small fw-semibold text-decoration-none">
            Lihat semua →
        </a>
    </div>
</div>

<!-- OPTIONAL: Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
