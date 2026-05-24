<?php
include '../../config/database.php';

$id_mahasiswa = $_POST['id_mahasiswa'];
$sql = "SELECT * FROM tbl_mahasiswa WHERE id_mahasiswa='$id_mahasiswa'";
$hasil = mysqli_query($kon, $sql);
$data = mysqli_fetch_array($hasil);
?>

<style>
    .detail-container {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        border-radius: 15px;
        padding: 30px;
        color: #fff;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    }
    
    .detail-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(107, 47, 255, 0.3);
    }
    
    .detail-foto {
        text-align: center;
        margin-bottom: 25px;
    }
    
    .detail-foto img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 4px solid #6B2FFF;
        box-shadow: 0 0 30px rgba(107, 47, 255, 0.5);
        object-fit: cover;
    }
    
    .detail-row {
        display: flex;
        padding: 15px 20px;
        margin-bottom: 10px;
        background: rgba(255, 255, 255, 0.05);
        border-left: 4px solid #6B2FFF;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .detail-row:hover {
        background: rgba(107, 47, 255, 0.15);
        transform: translateX(5px);
    }
    
    .detail-label {
        font-weight: 600;
        color: #b8b8ff;
        min-width: 180px;
        display: flex;
        align-items: center;
    }
    
    .detail-label i {
        margin-right: 10px;
        color: #6B2FFF;
        width: 20px;
    }
    
    .detail-value {
        color: #fff;
        flex: 1;
    }
    
    .status-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-pending {
        background: linear-gradient(135deg, #f093fb, #f5576c);
    }
    
    .status-diterima {
        background: linear-gradient(135deg, #00c9ff, #92fe9d);
    }
    
    .status-ditolak {
        background: linear-gradient(135deg, #ff416c, #ff4b2b);
    }
</style>

<div class="detail-container">
    <div class="detail-header">
        <h3 style="color: #fff; margin-bottom: 5px;">
            <i class="fa fa-id-card"></i> Detail Mahasiswa Magang
        </h3>
        <p style="color: #b8b8ff; font-size: 14px; margin: 0;">Informasi Lengkap Mahasiswa</p>
    </div>

    <div class="detail-foto">
        <img src="apps/mahasiswa/foto/<?php echo $data['foto']; ?>" alt="Foto Mahasiswa">
    </div>

    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-user"></i> Nama Lengkap
        </div>
        <div class="detail-value">: <?php echo $data['nama']; ?></div>
    </div>

    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-id-card"></i> Nomor Induk Mahasiswa
        </div>
        <div class="detail-value">: <?php echo $data['nim']; ?></div>
    </div>

    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-university"></i> Universitas
        </div>
        <div class="detail-value">: <?php echo $data['universitas']; ?></div>
    </div>

    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-book"></i> Jurusan
        </div>
        <div class="detail-value">: <?php echo $data['jurusan']; ?></div>
    </div>

    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-calendar-check-o"></i> Mulai Magang
        </div>
        <div class="detail-value">: <?php echo date('d-m-Y', strtotime($data['mulai_magang'])); ?></div>
    </div>

    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-calendar-times-o"></i> Akhir Magang
        </div>
        <div class="detail-value">: <?php echo date('d-m-Y', strtotime($data['akhir_magang'])); ?></div>
    </div>

    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-phone"></i> No Telp
        </div>
        <div class="detail-value">: <?php echo $data['no_telp']; ?></div>
    </div>

    <?php if(isset($data['email']) && $data['email']): ?>
    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-envelope"></i> Email
        </div>
        <div class="detail-value">: <?php echo $data['email']; ?></div>
    </div>
    <?php endif; ?>

    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-map-marker"></i> Alamat
        </div>
        <div class="detail-value">: <?php echo $data['alamat']; ?></div>
    </div>

    <?php if(isset($data['status_pendaftaran'])): ?>
    <div class="detail-row">
        <div class="detail-label">
            <i class="fa fa-info-circle"></i> Status Pendaftaran
        </div>
        <div class="detail-value">
            : 
            <?php 
            $status = $data['status_pendaftaran'];
            $badge_class = '';
            $status_text = '';
            
            switch($status) {
                case 'pending':
                    $badge_class = 'status-pending';
                    $status_text = 'Menunggu Persetujuan';
                    break;
                case 'diterima':
                    $badge_class = 'status-diterima';
                    $status_text = 'Diterima';
                    break;
                case 'ditolak':
                    $badge_class = 'status-ditolak';
                    $status_text = 'Ditolak';
                    break;
                default:
                    $badge_class = 'status-diterima';
                    $status_text = 'Diterima';
            }
            ?>
            <span class="status-badge <?php echo $badge_class; ?>">
                <?php echo $status_text; ?>
            </span>
        </div>
    </div>
    <?php endif; ?>
</div>