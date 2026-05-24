<?php
session_start();
include '../../config/database.php';

if ($_SESSION["level"] != 'Admin' && $_SESSION["level"] != 'admin') {
    exit('unauthorized');
}

if (!isset($_POST['id_mahasiswa'])) {
    exit('error');
}

$id_mahasiswa = mysqli_real_escape_string($kon, $_POST['id_mahasiswa']);

$sql = "UPDATE tbl_mahasiswa SET status_pendaftaran = 'diterima' WHERE id_mahasiswa = '$id_mahasiswa'";

if (mysqli_query($kon, $sql)) {
    echo 'berhasil';
} else {
    echo 'gagal';
}
?>