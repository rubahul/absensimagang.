<?php
session_start();
include '../../config/database.php';

if (isset($_POST['id_mahasiswa'])) {
    $id_mahasiswa = $_POST['id_mahasiswa'];
    
    // Update status menjadi diterima
    $sql = "UPDATE tbl_mahasiswa SET status_pendaftaran = 'diterima' WHERE id_mahasiswa = '$id_mahasiswa'";
    
    $update = mysqli_query($kon, $sql);
    
    if ($update) {
        // Redirect ke halaman setting username & password
        echo "redirect_setting|" . $id_mahasiswa;
    } else {
        echo "gagal";
    }
}
?>