<?php 
    if ($_SESSION["level"]!='Mahasiswa' and $_SESSION["level"]!='mahasiswa'){
    echo"<br><div class='alert alert-danger'>Tidak Memiliki Hak Akses</div>";
    exit;
    }
?>

<?php
    include 'config/database.php';
    $id_mahasiswa=$_SESSION["id_mahasiswa"];
    $sql="select * from tbl_mahasiswa where id_mahasiswa=$id_mahasiswa limit 1";
    $hasil=mysqli_query($kon,$sql);
    $data = mysqli_fetch_array($hasil);
    $nama=$data['nama'];
    $universitas=$data['universitas'];
    $nim=$data['nim'];
    $mulai_magang=$data['mulai_magang'];
    $akhir_magang=$data['akhir_magang'];
    $foto=$data['foto'];

function formatTanggalIndo($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $x = explode('-', $tanggal);
    return $x[2] . ' ' . $bulan[(int)$x[1]] . ' ' . $x[0];
}

$tanggal_masuk  = formatTanggalIndo($mulai_magang);
$tanggal_keluar = formatTanggalIndo($akhir_magang);
?>

<?php
    $sql="select * from tbl_setting_absensi limit 1";
    $query=mysqli_query($kon,$sql);
    $setting = mysqli_fetch_array($query);
    $mulai_absen=$setting['mulai_absen'];
    $akhir_absen=$setting['akhir_absen'];
?>

<style>
.absensi-container {
    max-width: 900px;
    margin: 0 auto;
}

.absensi-card {
    background: linear-gradient(135deg, rgba(107, 47, 255, 0.1), rgba(67, 24, 255, 0.1));
    backdrop-filter: blur(10px);
    border: 1px solid rgba(107, 47, 255, 0.3);
    border-radius: 20px;
    padding: 35px;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
}

.absensi-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #6B2FFF, #4318FF, #00c9ff);
}

.info-grid {
    display: grid;
    gap: 20px;
}

.info-row {
    display: grid;
    grid-template-columns: 220px 1fr;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid rgba(107, 47, 255, 0.15);
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 600;
    color: #b8b8ff;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-label i {
    color: #6B2FFF;
    font-size: 18px;
    width: 25px;
}

.info-value {
    color: #fff;
    font-size: 15px;
    font-weight: 500;
}

.status-badge {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.status-hadir {
    background: linear-gradient(135deg, #00c9ff, #92fe9d);
    color: #fff;
}

.status-belum {
    background: linear-gradient(135deg, #f093fb, #f5576c);
    color: #fff;
}

.status-libur {
    background: linear-gradient(135deg, #a8a8ff, #6B2FFF);
    color: #fff;
}

.btn-absensi {
    background: linear-gradient(135deg, #6B2FFF, #4318FF);
    border: none;
    color: #fff;
    padding: 16px 40px;
    border-radius: 15px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(107, 47, 255, 0.4);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 25px;
}

.btn-absensi:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(107, 47, 255, 0.6);
}

.btn-absensi:active {
    transform: translateY(-1px);
}

.btn-absensi i {
    font-size: 20px;
}

.periode-alert {
    background: linear-gradient(135deg, rgba(245, 87, 108, 0.2), rgba(240, 147, 251, 0.2));
    border: 1px solid rgba(245, 87, 108, 0.3);
    border-radius: 15px;
    padding: 18px 25px;
    color: #ff416c;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
}

.periode-alert i {
    font-size: 24px;
}

/* Responsive */
@media (max-width: 768px) {
    .info-row {
        grid-template-columns: 1fr;
        gap: 8px;
        padding: 12px 0;
    }
    
    .info-label {
        font-size: 14px;
    }
    
    .info-value {
        font-size: 14px;
        padding-left: 35px;
    }
    
    .absensi-card {
        padding: 25px 20px;
    }
}
</style>

<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda">
                <em class="fa fa-home"></em>
            </a></li>
        <li class="active">Absensi</li>
    </ol>
</div>

<div class="absensi-container">
    <div class="row">
        <div class="col-md-12">
            <div id="div_periode" class='periode-alert' style="display:none;">
                <i class="fa fa-exclamation-triangle"></i>
                <strong>Periode Absensi Telah Selesai</strong>
            </div>

            <?php
                if (isset($_GET['mulai'])) {
                    if ($_GET['mulai']=='berhasil'){
                        echo"<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Absensi Tercatat</div>";
                    } else if ($_GET['mulai']=='gagal'){
                        echo"<div class='alert alert-danger'><i class='fa fa-times-circle'></i> <strong>Maaf!</strong> Rentang Waktu Absensi Anda Belum Atau Lewat</div>";
                    }
                }
            ?>

            <div class="absensi-card">
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fa fa-user"></i>
                            Nama Mahasiswa
                        </div>
                        <div class="info-value"><?php echo $nama; ?></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="fa fa-id-card"></i>
                            Nomor Induk Mahasiswa
                        </div>
                        <div class="info-value"><?php echo $nim; ?></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="fa fa-university"></i>
                            Universitas
                        </div>
                        <div class="info-value"><?php echo $universitas; ?></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="fa fa-calendar"></i>
                            Tanggal
                        </div>
                        <div class="info-value">
                            <?php 
                                include 'config/function.php';
                                $tanggal_sekarang = date("d-m-Y");
                                $tgl = date("d", strtotime($tanggal_sekarang));
                                $bulan = date("m", strtotime($tanggal_sekarang));
                                $tahun = date("Y", strtotime($tanggal_sekarang));
                                echo $tgl.' '.MendapatkanBulan($bulan).' '.$tahun;
                            ?> 
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="fa fa-clock-o"></i>
                            Waktu
                        </div>
                        <div class="info-value">
                            <?php 
                                $tanggal_sekarang = date("Y-m-d");
                                $hari_sekarang = date("l", strtotime($tanggal_sekarang));
                                if ($hari_sekarang == "Saturday" || $hari_sekarang == "Sunday") {
                                    echo "<span class='status-badge status-libur'>Hari Libur</span>";
                                } else {
                                    $kueri = "SELECT waktu FROM tbl_absensi WHERE id_mahasiswa = '$id_mahasiswa' AND tanggal = '$tanggal_sekarang'";
                                    $result = mysqli_query($kon, $kueri);
                                    if (mysqli_num_rows($result) > 0) {
                                        $data = mysqli_fetch_assoc($result);
                                        echo $data['waktu'];
                                    } else {
                                        echo "<span class='status-badge status-belum'>Belum Absensi</span>";
                                    }
                                }
                            ?>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="fa fa-info-circle"></i>
                            Status
                        </div>
                        <div class="info-value">
                            <?php
                                $tanggal_sekarang = date("Y-m-d");
                                $hari_sekarang = date("l", strtotime($tanggal_sekarang));
                                if ($hari_sekarang == "Saturday" || $hari_sekarang == "Sunday") {
                                    echo "<span class='status-badge status-libur'>Hari Libur</span>";
                                } else {
                                    $kueri = "SELECT status FROM tbl_absensi WHERE id_mahasiswa = '$id_mahasiswa' AND tanggal = '$tanggal_sekarang'";
                                    $result = mysqli_query($kon, $kueri);
                                    if (mysqli_num_rows($result) > 0) {
                                        $data = mysqli_fetch_array($result);
                                        if ($data['status'] == 1) {
                                            echo "<span class='status-badge status-hadir'>Hadir</span>";
                                        } elseif ($data['status'] == 2) {
                                            echo "<span class='status-badge status-libur'>Izin</span>";
                                        } elseif ($data['status'] == 3) {
                                            echo "<span class='status-badge status-belum'>Tidak Hadir</span>";
                                        }
                                    } else {
                                        echo "<span class='status-badge status-belum'>Belum Absensi</span>";
                                    }
                                }
                            ?>
                        </div>
                    </div>
                </div>

                <div style="text-align: center;">
                    <button id_mahasiswa="<?php echo $id_mahasiswa; ?>" id="tombol_absensi" class="tombol_periode mulai_absensi btn-absensi">
                        <i class="fa fa-check-circle"></i>
                        <span>Lakukan Absensi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    $query = "SELECT mulai_absen, akhir_absen FROM tbl_setting_absensi";
    $result = mysqli_query($kon, $query);
    $data = mysqli_fetch_assoc($result);
    $mulai_absen = date("H:i:s", strtotime($data['mulai_absen']));
    $akhir_absen = date("H:i:s", strtotime($data['akhir_absen']));
?>

<div class="modal fade" id="modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="judul"></h4>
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
    $('.mulai_absensi').on('click',function(){
        var id_mahasiswa = $(this).attr("id_mahasiswa");
        $.ajax({
            url: 'apps/pengguna/mulai_absensi.php',
            method: 'post',
            data: {id_mahasiswa:id_mahasiswa},
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='<i class="fa fa-check-circle"></i> Mulai Absensi';
            }
        });
        $('#modal').modal('show');
    });
</script>

<script>
$(document).ready(function() {
    var tanggal_sekarang = new Date();
    var tanggal_keluar = new Date("<?php echo $tanggal_keluar; ?>");
    if (tanggal_sekarang > tanggal_keluar) {
        $(".tombol_periode").hide();
        $("#div_periode").show();
    } else {
        $("#div_periode").hide();
    }
});
</script>