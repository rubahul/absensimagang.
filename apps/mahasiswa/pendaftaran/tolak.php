<?php
session_start();
include '../../config/database.php';

if (isset($_POST['id_mahasiswa'])) {
    $id_mahasiswa = $_POST['id_mahasiswa'];
    
    $sql = "UPDATE tbl_mahasiswa SET status_pendaftaran = 'ditolak' WHERE id_mahasiswa = '$id_mahasiswa'";
    
    $update = mysqli_query($kon, $sql);
    
    if ($update) {
        echo "berhasil";
    } else {
        echo "gagal";
    }
}
?>