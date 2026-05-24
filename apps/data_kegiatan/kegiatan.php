<?php
include 'config/database.php';
include 'config/function.php';

$id_mahasiswa = (int)$_SESSION["id_mahasiswa"];

$sql_mahasiswa = "SELECT * FROM tbl_mahasiswa WHERE id_mahasiswa=$id_mahasiswa LIMIT 1";
$hasil_mahasiswa = mysqli_query($kon, $sql_mahasiswa);
$data_mahasiswa = mysqli_fetch_array($hasil_mahasiswa);

$mulai_magang = $data_mahasiswa['mulai_magang'];
$akhir_magang = $data_mahasiswa['akhir_magang'];

function formatTanggalIndo($tanggal) {
    if (!$tanggal) return '-';
    $formatter = new IntlDateFormatter(
        'id_ID',
        IntlDateFormatter::LONG,
        IntlDateFormatter::NONE,
        'Asia/Jakarta',
        IntlDateFormatter::GREGORIAN
    );
    return $formatter->format(new DateTime($tanggal));
}

$tanggal_masuk = formatTanggalIndo($mulai_magang);
$tanggal_keluar = formatTanggalIndo($akhir_magang);
?>

<style>
.kegiatan-header {
    background: linear-gradient(135deg, rgba(107, 47, 255, 0.2), rgba(67, 24, 255, 0.2));
    backdrop-filter: blur(10px);
    border: 1px solid rgba(107, 47, 255, 0.3);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 25px;
}

.filter-row {
    display: flex;
    gap: 15px;
    align-items: end;
    flex-wrap: wrap;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #b8b8ff;
    margin-bottom: 8px;
}

.filter-input {
    width: 100%;
    padding: 12px 15px;
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(107, 47, 255, 0.3);
    border-radius: 12px;
    color: #fff;
    font-size: 14px;
    transition: all 0.3s ease;
}

.filter-input:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.08);
    border-color: #6B2FFF;
    box-shadow: 0 0 0 3px rgba(107, 47, 255, 0.2);
}

.btn-action-group {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
}

.btn-modern {
    padding: 14px 28px;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-tambah {
    background: linear-gradient(135deg, #00c9ff, #92fe9d);
    color: #fff;
    box-shadow: 0 8px 25px rgba(0, 201, 255, 0.4);
}

.btn-tambah:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(0, 201, 255, 0.6);
}

.btn-cetak {
    background: linear-gradient(135deg, #6B2FFF, #4318FF);
    color: #fff;
    box-shadow: 0 8px 25px rgba(107, 47, 255, 0.4);
}

.btn-cetak:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(107, 47, 255, 0.6);
}

.btn-cari {
    background: linear-gradient(135deg, #00c9ff, #92fe9d);
    color: #fff;
    box-shadow: 0 8px 25px rgba(0, 201, 255, 0.4);
    padding: 12px 24px;
}

.btn-cari:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(0, 201, 255, 0.6);
}

.table-kegiatan-container {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(107, 47, 255, 0.2);
    border-radius: 15px;
    padding: 25px;
    overflow-x: auto;
}

.table-kegiatan {
    width: 100%;
    margin-top: 20px;
    border-collapse: separate;
    border-spacing: 0 10px;
}

.table-kegiatan thead th {
    background: linear-gradient(135deg, #6B2FFF, #4318FF);
    color: #fff;
    font-weight: 600;
    padding: 15px;
    text-align: center;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}

.table-kegiatan thead th:first-child {
    border-radius: 10px 0 0 10px;
}

.table-kegiatan thead th:last-child {
    border-radius: 0 10px 10px 0;
}

.table-kegiatan tbody tr {
    background: rgba(255, 255, 255, 0.05);
    transition: all 0.3s ease;
}

.table-kegiatan tbody tr:hover {
    background: rgba(107, 47, 255, 0.2);
    transform: scale(1.01);
    box-shadow: 0 5px 20px rgba(107, 47, 255, 0.3);
}

.table-kegiatan tbody td {
    padding: 15px;
    color: #e0e0e0;
    border: none;
    font-size: 14px;
}

.table-kegiatan tbody tr td:first-child {
    border-radius: 10px 0 0 10px;
    text-align: center;
}

.table-kegiatan tbody tr td:last-child {
    border-radius: 0 10px 10px 0;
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
    .filter-row {
        flex-direction: column;
    }
    
    .filter-group {
        width: 100%;
    }
    
    .btn-action-group {
        flex-direction: column;
    }
    
    .btn-modern {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda"><em class="fa fa-home"></em></a></li>
        <li class="active">Kegiatan Harian</li>
    </ol>
</div>

<div class="row">
    <div class="col-md-12">
        <div id="div_periode" class='periode-alert' style="display:none;">
            <i class="fa fa-exclamation-triangle"></i>
            <strong>Periode Kegiatan Harian Telah Selesai</strong>
        </div>

        <?php if (isset($_GET['tambah']) && $_GET['tambah'] == 'berhasil'): ?>
            <div class='alert alert-success'>
                <i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Kegiatan Harian Berhasil Ditambahkan
            </div>
        <?php endif; ?>

        <div class="kegiatan-header">
            <h4 style="color: #fff; margin: 0 0 20px 0; font-weight: 600;">
                <i class="fa fa-filter"></i> Filter Kegiatan
            </h4>
            <form action="#" method="GET">
                <input type="hidden" name="page" value="kegiatan"/>
                <div class="filter-row">
                    <div class="filter-group">
                        <label>Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" class="filter-input" required>
                    </div>
                    <div class="filter-group">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" class="filter-input" required>
                    </div>
                    <div class="filter-group" style="flex: 0 0 auto;">
                        <button type="submit" class="btn-modern btn-cari">
                            <i class="fa fa-search"></i>
                            <span>Cari</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-kegiatan-container">
            <div class="btn-action-group">
                <button id_mahasiswa="<?= $id_mahasiswa; ?>" type="button" class="btn-modern btn-tambah" id="tombol_kegiatan">
                    <i class="fa fa-plus-circle"></i>
                    <span>Tambah Kegiatan</span>
                </button>
                <button id_mahasiswa="<?= $id_mahasiswa; ?>" class="btn-modern btn-cetak cetak_kegiatan" id="cetak_kegiatan">
                    <i class="fa fa-print"></i>
                    <span>Cetak Laporan</span>
                </button>
            </div>

            <table class="table-kegiatan">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 120px;">Hari</th>
                        <th style="width: 150px;">Tanggal</th>
                        <th style="width: 150px;">Jam</th>
                        <th>Kegiatan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (isset($_GET['tanggal_awal'], $_GET['tanggal_akhir'])) {
                    $tanggal_awal = $_GET["tanggal_awal"];
                    $tanggal_akhir = $_GET["tanggal_akhir"];
                    $sql_kegiatan = "
                        SELECT k.id_mahasiswa, k.tanggal,
                        GROUP_CONCAT(CONCAT(k.kegiatan, ' (', k.waktu_awal, ' - ', k.waktu_akhir, ')') SEPARATOR ', ') AS kegiatan
                        FROM tbl_kegiatan k
                        WHERE k.id_mahasiswa = $id_mahasiswa
                        AND k.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
                        GROUP BY k.id_mahasiswa, k.tanggal
                        ORDER BY k.tanggal DESC
                    ";
                } else {
                    $sql_kegiatan = "
                        SELECT k.id_mahasiswa, k.tanggal,
                        GROUP_CONCAT(CONCAT(k.kegiatan, ' (', k.waktu_awal, ' - ', k.waktu_akhir, ')') SEPARATOR ', ') AS kegiatan
                        FROM tbl_kegiatan k
                        WHERE k.id_mahasiswa = $id_mahasiswa
                        GROUP BY k.id_mahasiswa, k.tanggal
                        ORDER BY k.tanggal DESC
                    ";
                }

                $hasil_kegiatan = mysqli_query($kon, $sql_kegiatan);
                $no = 1;
                while ($data = mysqli_fetch_array($hasil_kegiatan)):
                ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++; ?></td>
                        <td style="text-align: center;"><?= MendapatkanHari(date('l', strtotime($data['tanggal']))); ?></td>
                        <td style="text-align: center;">
                            <?= date("d", strtotime($data['tanggal'])) . ' ' . MendapatkanBulan(date("m", strtotime($data['tanggal']))) . ' ' . date("Y", strtotime($data['tanggal'])); ?>
                        </td>
                        <td style="text-align: center;">
                            <?php
                            $array_kegiatan = explode(", ", $data['kegiatan']);
                            $waktu = [];
                            foreach ($array_kegiatan as $kgt) {
                                preg_match("/\((.*?)\)/", $kgt, $matches);
                                $waktu[] = $matches[1] ?? '';
                            }
                            echo implode(" | ", $waktu);
                            ?>
                        </td>
                        <td>
                            <?php
                            $array_kegiatan = explode(", ", $data['kegiatan']);
                            $kegiatan_nama = [];
                            foreach ($array_kegiatan as $kgt) {
                                $kgt_array = explode(" (", $kgt);
                                $kegiatan_nama[] = $kgt_array[0];
                            }
                            echo implode(", ", $kegiatan_nama);
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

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
$('#tombol_kegiatan').on('click', function() {
    var id_mahasiswa = $(this).attr("id_mahasiswa");
    $.ajax({
        url: 'apps/pengguna/form_kegiatan.php',
        method: 'POST',
        data: {id_mahasiswa: id_mahasiswa},
        success: function(data) {
            $('#tampil_data').html(data);
            $('#judul').html('<i class="fa fa-plus-circle"></i> Tambah Kegiatan Harian');
        },
        error: function(xhr, status, error) {
            console.log('Error:', error);
            alert('Gagal memuat form: ' + error);
        }
    });
    $('#modal').modal('show');
});

$('#cetak_kegiatan').on('click', function() {
    var id_mahasiswa = $(this).attr("id_mahasiswa");
    $.ajax({
        url: 'apps/data_kegiatan/cetak.php',
        method: 'POST',
        data: {id_mahasiswa: id_mahasiswa},
        success: function(data) {
            $('#tampil_data').html(data);
            $('#judul').html('<i class="fa fa-print"></i> Cetak Laporan Kegiatan');
        }
    });
    $('#modal').modal('show');
});

$(document).ready(function() {
    var hari = new Date().getDay();
    if (hari === 0 || hari === 6) {
        $('#tombol_kegiatan').attr('disabled', true);
    }

    var tanggal_keluar = new Date("<?= date('Y-m-d', strtotime($akhir_magang)); ?>");
    if (new Date() > tanggal_keluar) {
        $("#tombol_kegiatan").hide();
        $("#div_periode").show();
    } else {
        $("#div_periode").hide();
    }
});
</script>