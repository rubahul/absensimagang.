<!-- absensimagang/index.php -->
<?php
session_start();
if (!$_SESSION["kode_pengguna"]) {
    header("Location:login.php");
} else {
    include 'config/database.php';
    $kode_pengguna = $_SESSION["kode_pengguna"];
    $username = $_SESSION["username"];
    $hasil = mysqli_query($kon, "select username from tbl_user where kode_pengguna='$kode_pengguna'");
    $data = mysqli_fetch_array($hasil);
    $username_db = $data['username'];
    if ($username != $username_db) {
        session_unset();
        session_destroy();
        header("Location:login.php");
    }
}
?>

<?php
include 'config/database.php';
$query = mysqli_query($kon, "select * from tbl_site limit 1");
$row = mysqli_fetch_array($query);
$nama_instansi = $row['nama_instansi'];
$logo = $row['logo'];
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="apps/pengaturan/logo/<?php echo $logo; ?>">
    <title><?php echo $nama_instansi; ?></title>
    <link href="template/css/bootstrap.min.css" rel="stylesheet">
    <link href="template/css/font-awesome.min.css" rel="stylesheet">
    <link href="template/css/datepicker3.css" rel="stylesheet">
    <link href="assets/css/jquery-ui.css" rel="stylesheet">
    <script src="template/js/jquery-2.2.3.min.js"></script>
    <script src="template/js/jquery-1.11.1.min.js"></script>
    <link href="src/font/font.css" rel="stylesheet" type="text/css">

    <!-- CUSTOM MODERN STYLES -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* NAVBAR MODERN */
        .navbar-custom {
            background: linear-gradient(135deg, #6B2FFF 0%, #4318FF 50%, #1a1a2e 100%) !important;
            border: none;
            box-shadow: 0 4px 20px rgba(107, 47, 255, 0.3);
            height: 65px;
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            color: #fff !important;
            font-size: 24px !important;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.8);
            transform: scale(1.05);
        }

        /* SIDEBAR MODERN */
        .sidebar {
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            position: fixed;
            left: 0;
            top: 65px;
            bottom: 0;
            width: 260px;
            padding: 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
            border-right: 1px solid rgba(107, 47, 255, 0.2);
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6B2FFF, #4318FF);
            border-radius: 10px;
        }

        /* PROFILE SIDEBAR */
        .profile-sidebar {
            background: linear-gradient(135deg, rgba(107, 47, 255, 0.2), rgba(67, 24, 255, 0.2));
            padding: 30px 20px;
            text-align: center;
            border-bottom: 2px solid rgba(107, 47, 255, 0.3);
            margin-bottom: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .profile-userpic {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }

        .profile-userpic img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 4px solid #6B2FFF;
            box-shadow: 0 0 20px rgba(107, 47, 255, 0.5);
            object-fit: cover;
            transition: all 0.3s ease;
            display: block;
        }

        .profile-userpic img:hover {
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(107, 47, 255, 0.8);
        }

        .profile-usertitle {
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            line-height: 1.4;
            margin: 0;
            width: 100%;
        }

        .profile-usertitle-name {
            color: #a8a8ff;
            font-size: 13px;
            font-weight: 400;
            margin-top: 5px;
            text-align: center;
        }

        /* MENU NAVIGATION */
        .menu {
            list-style: none;
            padding: 10px 0;
        }

        .menu li {
            margin: 5px 10px;
        }

        .menu li a {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: #b8b8ff;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 15px;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .menu li a:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(180deg, #6B2FFF, #4318FF);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .menu li a:hover {
            background: linear-gradient(135deg, rgba(107, 47, 255, 0.3), rgba(67, 24, 255, 0.3));
            color: #fff;
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(107, 47, 255, 0.4);
        }

        .menu li a:hover:before {
            transform: scaleY(1);
        }

        .menu li a.active {
            background: linear-gradient(135deg, #6B2FFF, #4318FF);
            color: #fff;
            box-shadow: 0 4px 20px rgba(107, 47, 255, 0.5);
        }

        .menu li a em {
            margin-right: 12px;
            font-size: 18px;
            width: 25px;
            text-align: center;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(107, 47, 255, 0.5), transparent);
            margin: 15px 0;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 260px;
            margin-top: 80px;
            padding: 25px;
            min-height: calc(100vh - 80px);
        }

        /* BREADCRUMB */
        .breadcrumb {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(107, 47, 255, 0.2);
            border-radius: 12px;
            padding: 12px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .breadcrumb li {
            color: #b8b8ff;
        }

        .breadcrumb li a {
            color: #6B2FFF;
            transition: all 0.3s ease;
        }

        .breadcrumb li a:hover {
            color: #fff;
            text-decoration: none;
        }

        .breadcrumb>.active {
            color: #fff;
        }

        /* PANEL MODERN */
        .panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(107, 47, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .panel:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(107, 47, 255, 0.4);
        }

        .panel-heading {
            background: linear-gradient(135deg, rgba(107, 47, 255, 0.3), rgba(67, 24, 255, 0.3));
            color: #fff;
            padding: 18px 25px;
            font-size: 18px;
            font-weight: 600;
            border-bottom: 2px solid rgba(107, 47, 255, 0.3);
        }

        .panel-body {
            padding: 25px;
            color: #e0e0e0;
        }

        /* TABLE MODERN */
        .table {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            background: linear-gradient(135deg, #6B2FFF, #4318FF);
            color: #fff;
            font-weight: 600;
            border: none;
            padding: 15px;
        }

        .table tbody tr {
            background: rgba(255, 255, 255, 0.02);
            border-bottom: 1px solid rgba(107, 47, 255, 0.1);
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(107, 47, 255, 0.15);
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 12px 15px;
            color: #e0e0e0;
            border: none;
        }

        /* BUTTONS */
        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6B2FFF, #4318FF);
            box-shadow: 0 4px 15px rgba(107, 47, 255, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(107, 47, 255, 0.6);
        }

        .btn-success {
            background: linear-gradient(135deg, #00c9ff, #92fe9d);
            box-shadow: 0 4px 15px rgba(0, 201, 255, 0.4);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 201, 255, 0.6);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            box-shadow: 0 4px 15px rgba(240, 147, 251, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            box-shadow: 0 4px 15px rgba(255, 65, 108, 0.4);
        }

        .btn-circle {
            border-radius: 50%;
            width: 38px;
            height: 38px;
            padding: 8px;
            font-size: 14px;
        }

        /* ALERTS */
        .alert {
            border-radius: 12px;
            border: none;
            backdrop-filter: blur(10px);
        }

        .alert-success {
            background: rgba(0, 201, 255, 0.2);
            color: #00c9ff;
            border: 1px solid rgba(0, 201, 255, 0.3);
        }

        .alert-danger {
            background: rgba(255, 65, 108, 0.2);
            color: #ff416c;
            border: 1px solid rgba(255, 65, 108, 0.3);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -260px;
                transition: margin 0.3s ease;
            }

            .sidebar.show {
                margin-left: 0;
            }

            .main {
                margin-left: 0;
            }

            .navbar-toggle {
                border-color: #fff;
            }

            .navbar-toggle .icon-bar {
                background-color: #fff;
            }
        }

        /* ANIMATION */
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

        .panel,
        .breadcrumb {
            animation: fadeInUp 0.6s ease;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-custom navbar-fixed-top" role="navigation">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#sidebar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#">Absensi Sapacode Id</a>
            </div>
        </div>
    </nav>

    <div id="sidebar-collapse" class="sidebar">
        <?php if ($_SESSION['level'] == 'Admin' or $_SESSION['level'] == 'admin'): ?>
            <div class="profile-sidebar">
                <div class="profile-userpic">
                    <img src="source/img/profile.png" class="img-responsive" alt="">
                </div>
                <div class="profile-usertitle">
                    <?php echo substr($_SESSION['nama_admin'], 0, 20); ?>
                    <div class="profile-usertitle-name">Administrator</div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($_SESSION['level'] == 'Mahasiswa' or $_SESSION['level'] == 'mahasiswa'): ?>
            <div class="profile-sidebar">
                <div class="profile-userpic">
                    <img src="apps/mahasiswa/foto/<?php echo $_SESSION['foto']; ?>" class="img-responsive" alt="">
                </div>
                <div class="profile-usertitle">
                    <?php echo substr($_SESSION['nama_mahasiswa'], 0, 20); ?>
                    <div class="profile-usertitle-name">Mahasiswa</div>
                </div>
            </div>
        <?php endif; ?>

        <div class="divider"></div>

        <ul class="nav menu">
            <li><a href='index.php?page=beranda'><em class='fa fa-home'></em> Beranda</a></li>

            <?php if ($_SESSION["level"] == "Admin" or $_SESSION['level'] == 'admin'): ?>
                <li><a href="index.php?page=mahasiswa"><em class="fa fa-users"></em> Data Mahasiswa</a></li>
                <li><a href="index.php?page=data_absensi"><em class="fa fa-calendar"></em> Data Absensi</a></li>
                <li><a href="index.php?page=data_kegiatan"><em class="fa fa-book"></em> Data Kegiatan</a></li>
                <li><a href="index.php?page=admin"><em class="fa fa-user"></em> Administrator</a></li>
                <li><a href="index.php?page=pengaturan"><em class="fa fa-gear"></em> Pengaturan</a></li>
            <?php endif; ?>

            <?php if ($_SESSION["level"] == "Mahasiswa" or $_SESSION["level"] == "mahasiswa"): ?>
                <li><a href="index.php?page=absen"><em class="fa fa-calendar-check-o"></em> Absensi</a></li>
                <li><a href="index.php?page=riwayat"><em class="fa fa-history"></em> Riwayat Absensi</a></li>
                <li><a href="index.php?page=kegiatan"><em class="fa fa-book"></em> Kegiatan Harian</a></li>
                <li><a href="index.php?page=profil"><em class="fa fa-user-circle-o"></em> Profil</a></li>
            <?php endif; ?>

            <li><a href="logout.php" id="keluar"><em class="fa fa-sign-out"></em> Keluar</a></li>
        </ul>
    </div>

    <div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
        <?php
        // ========== ROUTING KHUSUS UNTUK SETTING USER PENDAFTARAN ==========
        // Ini harus di cek SEBELUM routing biasa
        if(isset($_GET['action']) && $_GET['action'] == 'setting_user' && isset($_GET['id_mahasiswa'])){
            include 'apps/mahasiswa/pendaftaran/setting_user_pendaftaran.php';
        }
        // =====================================================================
        // ROUTING HALAMAN BIASA
        else if (isset($_GET['page'])) {
            $page = $_GET['page'];
            switch ($page) {
                case 'beranda':
                    include "apps/beranda/index.php";
                    break;
                case 'admin':
                    include "apps/admin/index.php";
                    break;
                case 'mahasiswa':
                    include "apps/mahasiswa/index.php";
                    break;
                case 'data_absensi':
                    include "apps/data_absensi/index.php";
                    break;
                case 'data_kegiatan':
                    include "apps/data_kegiatan/index.php";
                    break;
                case 'pengaturan':
                    include "apps/pengaturan/index.php";
                    break;
                case 'absen':
                    include "apps/pengguna/absen.php";
                    break;
                case 'riwayat':
                    include "apps/data_absensi/riwayat.php";
                    break;
                case 'kegiatan':
                    include "apps/data_kegiatan/kegiatan.php";
                    break;
                case 'profil':
                    include "apps/pengguna/profil.php";
                    break;
                default:
                    echo "<center><h3 style='color:#fff;'>Maaf. Halaman Tidak Di Temukan !</h3></center>";
                    break;
            }
        }
        ?>
    </div>

    <script src="template/js/bootstrap.min.js"></script>
    <script src="template/js/chart.min.js"></script>
    <script src="template/js/chart-data.js"></script>
    <script src="template/js/easypiechart.js"></script>
    <script src="template/js/easypiechart-data.js"></script>
    <script src="template/js/bootstrap-datepicker.js"></script>
    <script src="template/js/custom.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css">
    <script src="/assets/chart/chart.js"></script>

    <script>
        $('#keluar').on('click', function () {
            konfirmasi = confirm("Apakah Anda Yakin Ingin Keluar?")
            if (konfirmasi) {
                return true;
            } else {
                return false;
            }
        });

        // Toggle sidebar on mobile
        $('.navbar-toggle').on('click', function () {
            $('.sidebar').toggleClass('show');
        });

        // Active menu highlight
        $(document).ready(function () {
            var url = window.location.href;
            $('.menu li a').each(function () {
                if (url.indexOf($(this).attr('href')) !== -1) {
                    $(this).addClass('active');
                }
            });
        });
    </script>
</body>

</html>