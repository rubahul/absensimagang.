<?php 
    session_start();
    if  (isset($_SESSION["id_pengguna"])){
        session_unset();
        session_destroy();
    }
    $pesan="";
    function input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include "config/database.php";
        $username = input($_POST["username"]);
        $password = input(md5($_POST["password"]));
        $tabel_admin= "SELECT * FROM tbl_user p
        INNER JOIN tbl_admin k ON k.kode_admin=p.kode_pengguna
        WHERE username='".$username."' and password='".$password."' LIMIT 1";
        $cek_tabel_admin = mysqli_query ($kon,$tabel_admin);
        $admin = mysqli_num_rows($cek_tabel_admin);
        $tabel_mahasiswa= "SELECT * FROM tbl_user p
        INNER JOIN tbl_mahasiswa m ON m.kode_mahasiswa=p.kode_pengguna
        WHERE username='".$username."' and password='".$password."' LIMIT 1";
        $cek_tabel_mahasiswa = mysqli_query ($kon,$tabel_mahasiswa);
        $mahasiswa = mysqli_num_rows($cek_tabel_mahasiswa);
        if ($admin>0){
            $row = mysqli_fetch_assoc($cek_tabel_admin);
            $_SESSION["id_pengguna"]=$row["id_user"];
            $_SESSION["kode_pengguna"]=$row["kode_pengguna"];
            $_SESSION["nama_admin"]=$row["nama"];
            $_SESSION["username"]=$row["username"];
            $_SESSION["level"]=$row["level"];
            $_SESSION["nip"]=$row["nip"];
            header("Location:index.php?page=beranda");
        } else if ($mahasiswa>0){
            $row = mysqli_fetch_assoc($cek_tabel_mahasiswa);
            $_SESSION["id_pengguna"]=$row["id_user"];
            $_SESSION["kode_pengguna"]=$row["kode_pengguna"];
            $_SESSION["id_mahasiswa"]=$row["id_mahasiswa"];
            $_SESSION["nama_mahasiswa"]=$row["nama"];
            $_SESSION["username"]=$row["username"];
            $_SESSION["universitas"]=$row["universitas"];
            $_SESSION["level"]=$row["level"];
            $_SESSION["foto"]=$row["foto"];
            $_SESSION["nim"]=$row["nim"];
            header("Location:index.php?page=beranda");
        } else {
            $pesan="<div class='alert alert-danger'>
                    <i class='fas fa-exclamation-circle'></i>
                    <strong>Error!</strong> Username atau Password Salah.
                    </div>";
        }
    }
?>

<?php
    include 'config/database.php';
    $query = mysqli_query($kon, "select * from tbl_site limit 1");
    $row = mysqli_fetch_array($query);
    $nama_instansi=$row['nama_instansi'];
    $logo=$row['logo'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="apps/pengaturan/logo/<?php echo $logo; ?>">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link rel="stylesheet" href="template/login/css/bootstrap.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="app.css">
    
    <title>Login | <?php echo $nama_instansi; ?></title>
</head>

<body>
    <div class="login-container">
        <div class="logo-container">
            <div class="logo-wrapper">
                <img src="apps/pengaturan/logo/<?php echo $logo; ?>" alt="Logo">
            </div>
            <h1 class="welcome-text">✨ Welcome Back</h1>
            <p class="subtitle-text">Sistem Absensi & Kegiatan Harian</p>
        </div>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST") echo $pesan; ?>

        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
            <div class="form-group">
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan username" required autocomplete="off"/>
                </div>
            </div>

            <div class="form-group">
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan password" required/>
                </div>
            </div>

            <button type="submit" name="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div class="divider">
            <span>ATAU</span>
        </div>

        <a href="register.php" class="btn-register">
            <i class="fas fa-user-plus"></i> Daftar Sebagai Mahasiswa Magang
        </a>

        <p class="footer-text">© 2025 Sistem Absensi & Kegiatan.</p>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>