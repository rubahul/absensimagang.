<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    if ($_SESSION["level"]!='Admin' and $_SESSION["level"]!='admin'){
        echo"<br><div class='alert alert-danger'>Tidak Memiliki Hak Akses</div>";
        exit;
    }
?>

<style>
/* ================================================
   FIX TAMPILAN MODAL DATA ABSENSI
   ================================================ */

/* Modal Background & Container */
.modal-content {
    background-color: #1a1a2e !important;
    color: #ffffff !important;
    border: 2px solid #6B2FFF !important;
}

.modal-header {
    background: linear-gradient(135deg, #6B2FFF, #4318FF) !important;
    color: #ffffff !important;
    border-bottom: 2px solid #6B2FFF !important;
}

.modal-title {
    color: #ffffff !important;
    font-weight: 600 !important;
}

.modal-body {
    background-color: #1a1a2e !important;
    color: #ffffff !important;
}

.modal-footer {
    background-color: #16213e !important;
    border-top: 2px solid #6B2FFF !important;
}

/* Form Elements in Modal */
.modal .form-control {
    background-color: rgba(255, 255, 255, 0.1) !important;
    color: #ffffff !important;
    border: 2px solid rgba(107, 47, 255, 0.4) !important;
}

.modal .form-control:focus {
    background-color: rgba(255, 255, 255, 0.15) !important;
    border-color: #6B2FFF !important;
    color: #ffffff !important;
}

.modal .form-control::placeholder {
    color: rgba(255, 255, 255, 0.5) !important;
}

.modal label {
    color: #b8b8ff !important;
    font-weight: 600 !important;
}

/* Table Inside Modal */
.modal table {
    background-color: transparent !important;
}

.modal table thead {
    background: linear-gradient(135deg, #6B2FFF, #4318FF) !important;
}

.modal table thead th {
    color: #ffffff !important;
    font-weight: 600 !important;
    padding: 12px 8px !important;
    border: 1px solid rgba(107, 47, 255, 0.5) !important;
}

.modal table tbody tr {
    background-color: rgba(26, 26, 46, 0.6) !important;
}

.modal table tbody tr:hover {
    background-color: rgba(107, 47, 255, 0.2) !important;
}

.modal table tbody td {
    color: #ffffff !important;
    padding: 10px 8px !important;
    border: 1px solid rgba(107, 47, 255, 0.3) !important;
}

/* Status Badge Colors */
.modal .badge {
    padding: 5px 10px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
}

/* Buttons in Modal */
.modal .btn-info {
    background: linear-gradient(135deg, #00c9ff, #92fe9d) !important;
    border: none !important;
    color: #ffffff !important;
}

.modal .btn-success {
    background: linear-gradient(135deg, #56ab2f, #a8e063) !important;
    border: none !important;
    color: #ffffff !important;
}

.modal .btn-danger {
    background: linear-gradient(135deg, #ff416c, #ff4b2b) !important;
    border: none !important;
    color: #ffffff !important;
}

.modal .btn-primary {
    background: linear-gradient(135deg, #6B2FFF, #4318FF) !important;
    border: none !important;
    color: #ffffff !important;
}

/* Panel on Main Page */
.panel-default {
    background-color: rgba(26, 26, 46, 0.8) !important;
    border: 2px solid rgba(107, 47, 255, 0.4) !important;
}

.panel-heading {
    background: linear-gradient(135deg, #6B2FFF, #4318FF) !important;
    color: #ffffff !important;
    border-bottom: 2px solid #6B2FFF !important;
}

.panel-body {
    background-color: rgba(22, 33, 62, 0.6) !important;
}

/* Main Table Styling */
#dataTable {
    background-color: transparent !important;
}

#dataTable thead {
    background: linear-gradient(135deg, #6B2FFF, #4318FF) !important;
}

#dataTable thead th {
    color: #ffffff !important;
    font-weight: 600 !important;
    padding: 12px 8px !important;
    border: 1px solid rgba(107, 47, 255, 0.5) !important;
}

#dataTable tbody tr {
    background-color: rgba(26, 26, 46, 0.6) !important;
}

#dataTable tbody tr:hover {
    background-color: rgba(107, 47, 255, 0.2) !important;
}

#dataTable tbody td {
    color: #ffffff !important;
    padding: 10px 8px !important;
    border: 1px solid rgba(107, 47, 255, 0.3) !important;
}

/* Alert Messages */
.alert {
    color: #ffffff !important;
    border: none !important;
}

.alert-success {
    background: linear-gradient(135deg, #56ab2f, #a8e063) !important;
}

.alert-danger {
    background: linear-gradient(135deg, #ff416c, #ff4b2b) !important;
}

.alert-warning {
    background: linear-gradient(135deg, #f2994a, #f2c94c) !important;
}

/* Date Input Fix */
input[type="date"] {
    color-scheme: dark;
    background-color: rgba(255, 255, 255, 0.1) !important;
    color: #ffffff !important;
    border: 2px solid rgba(107, 47, 255, 0.4) !important;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
}

/* Breadcrumb */
.breadcrumb {
    background-color: rgba(26, 26, 46, 0.6) !important;
}

.breadcrumb li a {
    color: #6B2FFF !important;
}

.breadcrumb li.active {
    color: #ffffff !important;
}
</style>

<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda"><em class="fa fa-home"></em></a></li>
        <li class="active">Data Absensi</li>
    </ol>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Data Absensi
                <span class="pull-right clickable panel-toggle panel-button-tab-left">
                    <em class="fa fa-toggle-up"></em>
                </span>
            </div>

            <div class="panel-body">
                <div class="row">
                <form action="" method="GET">
                    <input type="hidden" name="page" value="data_absensi"/>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Nama Mahasiswa :</label>
                            <input type="text" name="nama" id="nama" class="form-control" placeholder="Cari Mahasiswa">
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Tanggal Awal :</label>
                            <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control">
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Tanggal Akhir :</label>
                            <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control">
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <br>
                            <button type="submit" class="btn btn-info">
                                <i class="fa fa-search"></i> Cari
                            </button>
                        </div>
                    </div>
                </form>
                </div>
            </div>

        </div>
    </div>
</div>


<div class="row">
<div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-body">

<?php
    if (isset($_GET['mulai'])) {
        if ($_GET['mulai']=='berhasil'){
            echo"<div class='alert alert-success'><strong>Berhasil!</strong> Data Absensi Berhasil Ditambah</div>";
        } else if ($_GET['mulai']=='gagal'){
            echo"<div class='alert alert-warning'><strong>Maaf!</strong> Data Absensi Sudah Ada</div>";
        }
    }
?>

        <div class="form-group">
            <button type="button" class="btn btn-success" id="tambah_absensi">
                <i class="fa fa-plus"></i> Absensi
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Universitas</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Hari</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

<?php
include '../../config/database.php';
include '../../config/function.php';

    // =============================
    //          QUERY FIX
    // =============================
    if (!empty($_GET['nama'])) {

        $nama = trim($_GET["nama"]);
        $tanggal_awal = $_GET["tanggal_awal"];
        $tanggal_akhir = $_GET["tanggal_akhir"];

        $sql = "
            SELECT a.*, m.nama, m.universitas
            FROM tbl_absensi a
            JOIN tbl_mahasiswa m ON a.id_mahasiswa = m.id_mahasiswa
            WHERE m.nama LIKE '%$nama%'
            AND a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
            ORDER BY a.tanggal DESC, a.waktu DESC
        ";

    } else {

        $sql = "
            SELECT a.*, m.nama, m.universitas
            FROM tbl_absensi a
            JOIN tbl_mahasiswa m ON a.id_mahasiswa = m.id_mahasiswa
            ORDER BY a.tanggal DESC, a.waktu DESC
        ";
    }

    $hasil = mysqli_query($kon, $sql);
    $no = 0;

    while ($data = mysqli_fetch_array($hasil)):
    $no++;
?>

<tr>
    <td><?= $no; ?></td>
    <td><?= $data['nama']; ?></td>
    <td><?= $data['universitas']; ?></td>
    <td><?= StatusAbsensi($data['status']); ?></td>
    <td><?= $data['waktu']; ?></td>
    <td><?= MendapatkanHari(date('l', strtotime($data['tanggal']))); ?></td>

    <td>
        <?php
            $tgl = date("d", strtotime($data['tanggal']));
            $bulan = date("m", strtotime($data['tanggal']));
            $tahun = date("Y", strtotime($data['tanggal']));
            echo $tgl.' '.MendapatkanBulan($bulan).' '.$tahun;
        ?>
    </td>

    <td style="white-space: nowrap; text-align: center;">
        <button id_mahasiswa="<?= $data['id_mahasiswa']; ?>" 
                id_absensi="<?= $data['id_absensi']; ?>" 
                class="absensi btn btn-success btn-xs"
                style="padding: 3px 8px; margin: 2px;"
                title="Absensi">
                <i class="fa fa-clock-o"></i>
        </button>

        <button id_mahasiswa="<?= $data['id_mahasiswa']; ?>" 
                class="cetak btn btn-primary btn-xs"
                style="padding: 3px 8px; margin: 2px;"
                title="Cetak">
                <i class="fa fa-print"></i>
        </button>
    </td>
</tr>

<?php endwhile; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>


<!-- Modal -->
<div class="modal fade" id="modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

        <div class="modal-header">
            <h4 class="modal-title" id="judul"></h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
            <div id="tampil_data"></div>  
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">
                <i class="fa fa-times"></i> Close
            </button>
        </div>

        </div>
    </div>
</div>


<script>
$('#tambah_absensi').on('click', function(){
    $.ajax({
        url: 'apps/data_absensi/tambah.php',
        method: 'post',
        success:function(data){
            $('#tampil_data').html(data);
            document.getElementById("judul").innerHTML='Tambah Absensi';
        }
    });
    $('#modal').modal('show');
});
</script>

<script>
$('.absensi').on('click', function(){
    var id_mahasiswa = $(this).attr("id_mahasiswa");
    var id_absensi = $(this).attr("id_absensi");

    $.ajax({
        url: 'apps/data_absensi/absensi.php',
        method: 'POST',
        data: {id_mahasiswa: id_mahasiswa, id_absensi: id_absensi},
        success:function(data){
            $('#tampil_data').html(data);
            document.getElementById("judul").innerHTML='Mulai Absensi';
        }
    });
    $('#modal').modal('show');
});
</script>

<script>
$('.cetak').on('click', function(){
    var id_mahasiswa = $(this).attr("id_mahasiswa");

    $.ajax({
        url: 'apps/data_absensi/cetak.php',
        method: 'POST',
        data: {id_mahasiswa: id_mahasiswa},
        success:function(data){
            $('#tampil_data').html(data);
            document.getElementById("judul").innerHTML='Cetak Absensi';
        }
    });

    $('#modal').modal('show');
});
</script>