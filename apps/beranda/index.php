<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda">
                <em class="fa fa-home"></em>
            </a></li>
        <li class="active">Beranda</li>
    </ol>
</div>

<?php 
    include 'config/database.php';
    $query = mysqli_query($kon, "select * from tbl_site limit 1");    
    $row = mysqli_fetch_array($query);
    
    // Query untuk statistik (hanya untuk Admin)
    if ($_SESSION['level']=='Admin' or $_SESSION['level']=='admin') {
        $total_mahasiswa = mysqli_num_rows(mysqli_query($kon, "SELECT * FROM tbl_mahasiswa"));
        $total_admin = mysqli_num_rows(mysqli_query($kon, "SELECT * FROM tbl_admin"));
        $total_absensi = mysqli_num_rows(mysqli_query($kon, "SELECT * FROM tbl_absensi"));
        $total_kegiatan = mysqli_num_rows(mysqli_query($kon, "SELECT * FROM tbl_kegiatan"));
    }
?>

<style>
    .dashboard-card {
        background: linear-gradient(135deg, rgba(107, 47, 255, 0.1), rgba(67, 24, 255, 0.1));
        backdrop-filter: blur(10px);
        border: 1px solid rgba(107, 47, 255, 0.3);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 25px;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .dashboard-card:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #6B2FFF, #4318FF, #00c9ff);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(107, 47, 255, 0.5);
        border-color: rgba(107, 47, 255, 0.6);
    }

    .dashboard-card:hover:before {
        transform: scaleX(1);
    }

    .card-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 20px;
        transition: all 0.4s ease;
    }

    .dashboard-card:hover .card-icon {
        transform: scale(1.15) rotate(10deg);
    }

    .card-icon.purple {
        background: linear-gradient(135deg, #6B2FFF, #4318FF);
        box-shadow: 0 8px 25px rgba(107, 47, 255, 0.5);
    }

    .card-icon.blue {
        background: linear-gradient(135deg, #00c9ff, #0066ff);
        box-shadow: 0 8px 25px rgba(0, 201, 255, 0.5);
    }

    .card-icon.green {
        background: linear-gradient(135deg, #00c9ff, #92fe9d);
        box-shadow: 0 8px 25px rgba(0, 201, 255, 0.5);
    }

    .card-icon.pink {
        background: linear-gradient(135deg, #f093fb, #f5576c);
        box-shadow: 0 8px 25px rgba(240, 147, 251, 0.5);
    }

    .card-number {
        font-size: 42px;
        font-weight: 700;
        color: #fff;
        margin: 15px 0 10px 0;
        text-shadow: 0 4px 15px rgba(107, 47, 255, 0.5);
    }

    .card-label {
        font-size: 16px;
        color: #b8b8ff;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .welcome-card {
        background: linear-gradient(135deg, rgba(107, 47, 255, 0.2), rgba(67, 24, 255, 0.2));
        backdrop-filter: blur(10px);
        border: 1px solid rgba(107, 47, 255, 0.3);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .welcome-card:before {
        content: '✨';
        position: absolute;
        font-size: 120px;
        right: -20px;
        top: -30px;
        opacity: 0.1;
    }

    .welcome-title {
        font-size: 32px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 15px;
        text-shadow: 0 4px 15px rgba(107, 47, 255, 0.5);
    }

    .welcome-subtitle {
        font-size: 18px;
        color: #e0e0e0;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .info-box {
        background: linear-gradient(135deg, rgba(0, 201, 255, 0.1), rgba(146, 254, 157, 0.1));
        border: 1px solid rgba(0, 201, 255, 0.3);
        border-radius: 15px;
        padding: 25px;
        margin-top: 20px;
        border-left: 4px solid #00c9ff;
    }

    .info-box p {
        color: #e0e0e0;
        font-size: 15px;
        line-height: 1.8;
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dashboard-card {
        animation: fadeInUp 0.6s ease;
    }

    .dashboard-card:nth-child(1) { animation-delay: 0.1s; }
    .dashboard-card:nth-child(2) { animation-delay: 0.2s; }
    .dashboard-card:nth-child(3) { animation-delay: 0.3s; }
    .dashboard-card:nth-child(4) { animation-delay: 0.4s; }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="welcome-card">
            <?php if ($_SESSION['level']=='Admin' or $_SESSION['level']=='admin'):?>
                <h2 class="welcome-title">👋 Selamat Datang, <?php echo $_SESSION["nama_admin"]; ?>!</h2>
            <?php endif; ?>
            
            <?php if ($_SESSION['level']=='Mahasiswa' or $_SESSION['level']=='mahasiswa'):?>
                <h2 class="welcome-title">👋 Selamat Datang, <?php echo $_SESSION["nama_mahasiswa"]; ?>!</h2>
            <?php endif; ?>
            
            <p class="welcome-subtitle">
                Selamat datang di <strong>Sistem Absensi dan Kegiatan Harian</strong> Mahasiswa PKL <?php echo $row['nama_instansi'];?>
            </p>
            
            <div class="info-box">
                <p>
                    <i class="fa fa-info-circle"></i> 
                    Sistem ini memungkinkan para Mahasiswa PKL untuk melakukan absensi dan mencatat kegiatan harian secara online dengan mudah dan efisien. Gunakan menu di sidebar untuk mengakses fitur-fitur yang tersedia.
                </p>
            </div>
        </div>
    </div>
</div>

<?php if ($_SESSION['level']=='Admin' or $_SESSION['level']=='admin'): ?>
<div class="row">
    <div class="col-md-12">
        <h3 style="color: #fff; margin-bottom: 25px; font-weight: 600;">
            <i class="fa fa-bar-chart"></i> Statistik Dashboard
        </h3>
    </div>
</div>

<div class="stats-grid">
    <div class="dashboard-card">
        <div class="card-icon purple">
            <i class="fa fa-users" style="color: #fff;"></i>
        </div>
        <div class="card-number"><?php echo $total_mahasiswa; ?></div>
        <div class="card-label">Total Mahasiswa</div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon blue">
            <i class="fa fa-calendar-check-o" style="color: #fff;"></i>
        </div>
        <div class="card-number"><?php echo $total_absensi; ?></div>
        <div class="card-label">Total Absensi</div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon green">
            <i class="fa fa-book" style="color: #fff;"></i>
        </div>
        <div class="card-number"><?php echo $total_kegiatan; ?></div>
        <div class="card-label">Total Kegiatan</div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon pink">
            <i class="fa fa-user-circle" style="color: #fff;"></i>
        </div>
        <div class="card-number"><?php echo $total_admin; ?></div>
        <div class="card-label">Total Administrator</div>
    </div>
</div>
<?php endif; ?>

<?php if ($_SESSION['level']=='Mahasiswa' or $_SESSION['level']=='mahasiswa'): ?>
<div class="row" style="margin-top: 30px;">
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="card-icon purple">
                <i class="fa fa-calendar-check-o" style="color: #fff;"></i>
            </div>
            <div class="card-label" style="margin-top: 15px;">Absensi Hari Ini</div>
            <a href="index.php?page=absen" class="btn btn-primary btn-block" style="margin-top: 20px;">
                <i class="fa fa-check-circle"></i> Lakukan Absensi
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="card-icon blue">
                <i class="fa fa-history" style="color: #fff;"></i>
            </div>
            <div class="card-label" style="margin-top: 15px;">Riwayat Absensi</div>
            <a href="index.php?page=riwayat" class="btn btn-primary btn-block" style="margin-top: 20px;">
                <i class="fa fa-list"></i> Lihat Riwayat
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="card-icon green">
                <i class="fa fa-book" style="color: #fff;"></i>
            </div>
            <div class="card-label" style="margin-top: 15px;">Kegiatan Harian</div>
            <a href="index.php?page=kegiatan" class="btn btn-primary btn-block" style="margin-top: 20px;">
                <i class="fa fa-pencil"></i> Catat Kegiatan
            </a>
        </div>
    </div>
</div>
<?php endif; ?>