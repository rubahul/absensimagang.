<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validasi apakah user sudah login
if (!isset($_SESSION["id_mahasiswa"])) {
    header("Location:../../login.php");
    exit;
}

if (isset($_POST['simpan_kegiatan'])) {

    include '../../config/database.php';

    function input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $id_mahasiswa = (int)$_SESSION["id_mahasiswa"];
        date_default_timezone_set("Asia/Jakarta");

        $kegiatan    = input($_POST["kegiatan"]);
        $waktu_awal  = input($_POST["waktu_awal"]);
        $waktu_akhir = input($_POST["waktu_akhir"]);
        $tanggal     = date("Y-m-d");

        // Validasi input
        if (empty($kegiatan) || empty($waktu_awal) || empty($waktu_akhir)) {
            header("Location:../../index.php?page=kegiatan&tambah=gagal");
            exit;
        }

        // Mulai transaksi
        mysqli_query($kon, "START TRANSACTION");

        $sql = "INSERT INTO tbl_kegiatan (id_mahasiswa, kegiatan, waktu_awal, waktu_akhir, tanggal) 
                VALUES ('$id_mahasiswa', '$kegiatan', '$waktu_awal', '$waktu_akhir', '$tanggal')";

        $simpan_kegiatan = mysqli_query($kon, $sql);

        if ($simpan_kegiatan) {
            mysqli_query($kon, "COMMIT");
            header("Location:../../index.php?page=kegiatan&tambah=berhasil");
        } else {
            mysqli_query($kon, "ROLLBACK");
            header("Location:../../index.php?page=kegiatan&tambah=gagal");
        }
    }
} else {
    // Jika diakses langsung tanpa POST
    header("Location:../../index.php?page=kegiatan");
}
?>