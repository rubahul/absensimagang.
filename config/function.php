<?php
function MendapatkanBulan($bulan) {
    $bulan = (int)$bulan; // Tambahkan ini
    switch ($bulan) {
        case 1:  return "Januari";
        case 2:  return "Februari";
        case 3:  return "Maret";
        case 4:  return "April";
        case 5:  return "Mei";
        case 6:  return "Juni";
        case 7:  return "Juli";
        case 8:  return "Agustus";
        case 9:  return "September";
        case 10: return "Oktober";
        case 11: return "November";
        case 12: return "Desember";
        default: return "Bulan Tidak Valid";
    }
}

// Tambahkan fungsi baru ini
function MendapatkanAwalBulan($bulan) {
    return MendapatkanBulan($bulan);
}

function MendapatkanAkhirBulan($bulan) {
    return MendapatkanBulan($bulan);
}
?>

<?php
function MendapatkanHari($hari) {
    switch($hari) {
        case "Monday": return "Senin";
        case "Tuesday": return "Selasa";
        case "Wednesday": return "Rabu";
        case "Thursday": return "Kamis";
        case "Friday": return "Jumat";
        case "Saturday": return "Sabtu";
        case "Sunday": return "Minggu";
        default: return "Hari Tidak Valid";
    }
}
?>

<?php
function AbsensiOtomatis() {
    include 'database.php';

    $sql = "SELECT 
                tbl_mahasiswa.id_mahasiswa,
                tbl_mahasiswa.nama,
                tbl_mahasiswa.universitas,
                tbl_mahasiswa.mulai_magang,
                tbl_mahasiswa.akhir_magang,
                tbl_absensi.id_absensi,
                (CASE
                    WHEN tbl_absensi.status IS NULL THEN 'Belum Absensi'
                    WHEN tbl_absensi.status = 1 THEN 'Hadir'
                    WHEN tbl_absensi.status = 2 THEN 'Izin'
                    ELSE 'Tidak Hadir'
                END) AS status,
                (CASE
                    WHEN tbl_absensi.waktu IS NULL THEN 'Belum'
                    ELSE tbl_absensi.waktu
                END) AS waktu,
                DATE_FORMAT(CURDATE(), '%W') AS hari,
                CURDATE() AS tanggal
            FROM tbl_mahasiswa
            LEFT JOIN tbl_absensi ON tbl_absensi.id_mahasiswa = tbl_mahasiswa.id_mahasiswa
                AND tbl_absensi.tanggal = CURDATE()
            WHERE 
                DAYNAME(CURDATE()) NOT IN ('Saturday','Sunday')
                AND tbl_mahasiswa.mulai_magang <= CURDATE()
                AND tbl_mahasiswa.akhir_magang >= CURDATE()
            ORDER BY tbl_mahasiswa.nama ASC";

    return $sql;
}
?>

<?php
function PencarianAbsensi($nama, $tanggal_awal, $tanggal_akhir) {
    // Escape nama untuk mencegah SQL injection
    $nama = mysqli_real_escape_string($GLOBALS['kon'], $nama);
    
    // Base query
    $sql = "SELECT 
                tbl_absensi.id_absensi,
                tbl_absensi.id_mahasiswa,
                tbl_absensi.status,
                tbl_absensi.tanggal,
                tbl_absensi.waktu,
                tbl_mahasiswa.nama,
                tbl_mahasiswa.universitas
            FROM tbl_mahasiswa
            LEFT JOIN tbl_absensi ON tbl_absensi.id_mahasiswa = tbl_mahasiswa.id_mahasiswa
            WHERE tbl_mahasiswa.nama LIKE '%$nama%'";
    
    // Tambahkan filter tanggal hanya jika valid
    if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
        $sql .= " AND tbl_absensi.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
    }
    
    $sql .= " ORDER BY tbl_absensi.tanggal DESC";
    
    return $sql;
}
?>

<?php
function EditAbsensi($id_absensi) {
    include 'database.php';

    $sql = "SELECT 
                a.id_absensi,
                a.id_mahasiswa,
                a.status,
                a.waktu,
                a.tanggal,
                COALESCE(al.tanggal, a.tanggal) AS tanggal_alasan
            FROM tbl_absensi a
            LEFT JOIN tbl_alasan al 
                ON a.id_absensi = al.id_absensi
            WHERE a.id_absensi = '$id_absensi'";

    return $sql;
}
?>

<?php
function DataKegiatan() {
    include 'database.php';

    $sql = "SELECT 
                m.id_mahasiswa,
                m.nama,
                m.universitas,
                k.id_kegiatan,
                k.kegiatan,
                k.tanggal,
                DATE_FORMAT(k.tanggal, '%W') AS hari,
                CONCAT(SUBSTRING(k.waktu_awal, 1, 5), ' - ', SUBSTRING(k.waktu_akhir, 1, 5)) AS waktu
            FROM tbl_mahasiswa m
            JOIN tbl_kegiatan k ON m.id_mahasiswa = k.id_mahasiswa
            ORDER BY k.tanggal DESC";

    return $sql;
}
?>

<?php
function CariKegiatan($nama, $tanggal_awal, $tanggal_akhir) {
    include 'database.php';

    $sql = "SELECT 
                m.id_mahasiswa,
                m.nama,
                m.universitas,
                k.id_kegiatan,
                k.kegiatan,
                k.tanggal,
                DATE_FORMAT(k.tanggal, '%W') AS hari,
                CONCAT(SUBSTRING(k.waktu_awal, 1, 5), ' - ', SUBSTRING(k.waktu_akhir, 1, 5)) AS waktu
            FROM tbl_mahasiswa m
            JOIN tbl_kegiatan k ON m.id_mahasiswa = k.id_mahasiswa
            WHERE m.nama LIKE '%$nama%'
                AND k.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
            ORDER BY k.tanggal DESC";

    return $sql;
}
?>

<?php
function MenampilkanKegiatan($id_mahasiswa) {
    include 'database.php';

    $sql="SELECT 
            k.id_kegiatan,
            k.id_mahasiswa,
            DATE_FORMAT(k.tanggal, '%d-%M-%Y') AS tanggal,
            DAYNAME(k.tanggal) AS hari,
            GROUP_CONCAT(CONCAT(k.kegiatan, 
            ' (', k.waktu_awal, ' - ', k.waktu_akhir, ')') SEPARATOR ', ') AS kegiatan
        FROM tbl_kegiatan k
        WHERE k.id_mahasiswa = '$id_mahasiswa'
        GROUP BY k.tanggal, k.id_mahasiswa
        ORDER BY k.tanggal DESC";

    return $sql;
}
?>

<?php
function MencarikanKegiatan($id_mahasiswa, $tanggal_awal, $tanggal_akhir) {
    include 'database.php';

    $sql="SELECT 
            k.id_kegiatan,
            k.id_mahasiswa,
            DATE_FORMAT(k.tanggal, '%d-%M-%Y') AS tanggal,
            DAYNAME(k.tanggal) AS hari,
            GROUP_CONCAT(CONCAT(k.kegiatan, 
            ' (', k.waktu_awal, ' - ', k.waktu_akhir, ')') SEPARATOR ', ') AS kegiatan
        FROM tbl_kegiatan k
        WHERE k.id_mahasiswa = '$id_mahasiswa'
            AND k.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
        GROUP BY k.tanggal, k.id_mahasiswa
        ORDER BY k.tanggal DESC";

    return $sql;
}
?>

<?php
function StatusAbsensi($status){
    switch($status) {
        case 1: return "Hadir";
        case 2: return "Izin";
        case 3: return "Tidak Hadir";
        default: return "Belum Absensi";
    }
}
?>
