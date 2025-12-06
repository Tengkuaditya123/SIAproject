<?php
include 'koneksi.php';

// MODE EDIT
$edit_mode = false;
$edit_id = "";
$edit_nim = "";
$edit_matkul = "";
$edit_nilai = "";

// Jika tombol edit ditekan
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = $_GET['edit'];

    $get = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id='$edit_id'");
    $data_edit = mysqli_fetch_assoc($get);

    if ($data_edit) {
        $edit_nim     = $data_edit['nim'];
        $edit_matkul  = $data_edit['kode_matkul'];
        $edit_nilai   = $data_edit['nilai'];
    }
}

// Simpan / Update nilai
if (isset($_POST['simpan'])) {
    $nim         = $_POST['nim'];
    $kode_matkul = $_POST['kode_matkul'];
    $nilai       = strtoupper(trim($_POST['nilai']));

    if ($_POST['mode'] == "edit") {
        // UPDATE NILAI
        $id = $_POST['id'];
        mysqli_query($koneksi, "UPDATE nilai SET nim='$nim', kode_matkul='$kode_matkul', nilai='$nilai' WHERE id='$id'");
        $msg = "<div class='alert alert-success'>Nilai berhasil diupdate.</div>";
    } else {
        // CEK DUPLIKAT
        $cek = mysqli_query($koneksi, "SELECT * FROM nilai WHERE nim='$nim' AND kode_matkul='$kode_matkul'");
        if (mysqli_num_rows($cek) == 0) {
            mysqli_query($koneksi, "INSERT INTO nilai (nim, kode_matkul, nilai) VALUES ('$nim', '$kode_matkul', '$nilai')");
            $msg = "<div class='alert alert-success'>Nilai berhasil ditambahkan.</div>";
        } else {
            $msg = "<div class='alert alert-warning'>Nilai untuk mata kuliah ini sudah ada.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Nilai</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand">Sistem Informasi Akademik</a>
        <div class="d-flex">
            <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5 class="mb-0">Data Nilai Mahasiswa</h5>

            <div class="d-flex">
                <input id="search" class="form-control form-control-sm me-2" placeholder="Cari nama / NIM">
                <button id="btnSearch" class="btn btn-sm btn-primary">Cari</button>
            </div>
        </div>

        <div class="card-body">

            <?php if(isset($msg)) echo $msg; ?>

            <!-- FORM -->
            <form method="post" class="row g-2 mb-4">
                <input type="hidden" name="mode" value="<?= $edit_mode ? 'edit' : 'add'; ?>">
                <input type="hidden" name="id" value="<?= $edit_id; ?>">

                <div class="col-md-4">
                    <label class="form-label">Mahasiswa</label>
                    <select name="nim" class="form-select" required>
                        <option value="">Pilih Mahasiswa</option>
                        <?php
                        $mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama ASC");
                        while($r = mysqli_fetch_assoc($mhs)){
                            $sel = ($edit_nim == $r['nim']) ? 'selected' : '';
                            echo "<option value='".$r['nim']."' $sel>".$r['nim']." - ".$r['nama']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="kode_matkul" class="form-select" required>
                        <option value="">Pilih Mata Kuliah</option>
                        <?php
                        $mk = mysqli_query($koneksi, "SELECT * FROM matkul ORDER BY nama_matkul ASC");
                        while($r = mysqli_fetch_assoc($mk)){
                            $sel = ($edit_matkul == $r['kode_matkul']) ? 'selected' : '';
                            echo "<option value='".$r['kode_matkul']."' $sel>".$r['nama_matkul']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Nilai</label>
                    <input type="text" name="nilai" class="form-control"
                           value="<?= $edit_nilai; ?>" placeholder="A/B/C" maxlength="2" required>
                </div>

                <div class="col-md-2">
                    <button type="submit" name="simpan" class="btn btn-primary w-100">
                        <?= $edit_mode ? "Update" : "Simpan"; ?>
                    </button>
                </div>
            </form>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Mata Kuliah</th>
                        <th>Nilai</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>

                    <tbody id="nilaiTable">
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "
                        SELECT nilai.*, mahasiswa.nama, matkul.nama_matkul
                        FROM nilai
                        JOIN mahasiswa ON nilai.nim = mahasiswa.nim
                        JOIN matkul ON nilai.kode_matkul = matkul.kode_matkul
                        ORDER BY mahasiswa.nama ASC
                    ");

                    while ($row = mysqli_fetch_assoc($data)) {
                        echo "
                        <tr>
                            <td>$no</td>
                            <td>{$row['nim']}</td>
                            <td>{$row['nama']}</td>
                            <td>{$row['nama_matkul']}</td>
                            <td><span class='badge bg-secondary'>{$row['nilai']}</span></td>
                            <td>
                                <a href='nilai.php?edit={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='hapus_nilai.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Hapus data?\")'>Hapus</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                    ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('btnSearch').addEventListener('click', function(){
    const q = document.getElementById('search').value.toLowerCase();
    const rows = document.querySelectorAll('#nilaiTable tr');
    rows.forEach(r => {
        const txt = r.textContent.toLowerCase();
        r.style.display = txt.includes(q) ? '' : 'none';
    });
});
</script>

</body>
</html>
