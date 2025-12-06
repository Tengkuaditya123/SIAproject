<?php 
include 'koneksi.php';

$no = 1;
$data = mysqli_query($koneksi, "SELECT kode_matkul, nama_matkul FROM matkul ORDER BY nama_matkul ASC LIMIT 5");
?>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="p-3 bg-gradient" style="background: linear-gradient(135deg, #0d6efd, #0b5ed7);">
        <h6 class="m-0 fw-bold text-white">
            <i class="bi bi-journal-bookmark-fill me-1"></i> Data Mata Kuliah
            <i class="bi bi-journal-bookmark-fill"></i>

        </h6>
    </div>

    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr style="font-size: 13px; letter-spacing: .5px;" class="text-primary fw-semibold">
                    <th class="text-center">No</th>
                    <th class="text-center">Kode</th>
                    <th>Nama Matkul</th>
                </tr>
            </thead>

            <tbody style="font-size: 14px;">
            <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td class="text-center fw-semibold"><?= $no ?></td>
                    <td class="text-center"><?= $row['kode_matkul'] ?></td>
                    <td><?= $row['nama_matkul'] ?></td>
                </tr>
            <?php $no++; } ?>
            </tbody>
        </table>
    </div>

    <div class="p-2 text-end">
        <a href="matkul.php" class="text-primary small fw-semibold text-decoration-none">
            Lihat semua →
        </a>
    </div>
</div>

<!-- OPTIONAL: Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
