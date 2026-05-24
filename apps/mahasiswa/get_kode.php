<?php
include '../../config/database.php';

if (!isset($_POST['id_mahasiswa'])) {
    echo '';
    exit;
}

$id = mysqli_real_escape_string($kon, $_POST['id_mahasiswa']);
$sql = "SELECT kode_mahasiswa FROM tbl_mahasiswa WHERE id_mahasiswa = '$id'";
$hasil = mysqli_query($kon, $sql);
$data = mysqli_fetch_array($hasil);

echo $data ? $data['kode_mahasiswa'] : '';
?>