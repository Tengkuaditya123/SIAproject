<?php
include 'koneksi.php';
session_start();

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);

    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($cek);

    if ($data) {
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama']     = $data['nama'];
        $_SESSION['role']     = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: admin/index.php");
        } elseif ($data['role'] == 'dosen') {
            header("Location: dosen/index.php");
        } else {
            header("Location: mahasiswa/index.php");
        }
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem Akademik</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body style="background: linear-gradient(135deg, #3b82f6, #60a5fa); height: 100vh; display: flex; align-items: center; justify-content: center;">

<div class="card p-4" style="width: 350px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
    <h4 class="text-center mb-3 text-primary">Login Akademik</h4>

    <?php if(isset($error)) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" autocomplete="username" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" autocomplete="current-password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>
