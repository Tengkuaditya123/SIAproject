<?php
include 'koneksi.php';

$no = 1;
$data = mysqli_query($koneksi, "SELECT nidn, nama FROM dosen ORDER BY nama ASC LIMIT 5");
?>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="p-3 bg-gradient" style="background: linear-gradient(135deg, #198754, #28a745);">
        <h6 class="text-white m-0 fw-bold">
            <i class="bi bi-people-fill me-1"></i> Data Dosen
        </h6>
    </div>

    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr class="text-success" style="font-size: 13px; letter-spacing: .5px;">
                    <th class="text-center">No</th>
                    <th class="text-center">NIDN</th>
                    <th>Nama</th>
                </tr>
            </thead>

            <tbody style="font-size: 14px;">
            <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td class="text-center fw-semibold"><?= $no ?></td>
                    <td class="text-center"><?= $row['nidn'] ?></td>
                    <td><?= $row['nama'] ?></td>
                </tr>
            <?php $no++; } ?>
            </tbody>
        </table>
    </div>

    <div class="p-2 text-end">
        <a href="dosen.php" class="text-success small fw-semibold text-decoration-none">
            Lihat semua →
        </a>
    </div>
</div>

<!-- OPTIONAL: Bootstrap Icons (jika belum ada) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
