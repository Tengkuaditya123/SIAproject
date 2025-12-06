<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM nilai WHERE id='$id'");
header("location: nilai.php");
exit;



?>