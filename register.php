<?php
session_start();
if (isset($_POST['daftar_mahasiswa'])) {
    include 'config/database.php';
    
    function input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        mysqli_query($kon,"START TRANSACTION");

        $nama=input($_POST["nama"]);
        $universitas=input($_POST["universitas"]);
        $jurusan=input($_POST["jurusan"]);
        $nim=input($_POST["nim"]);
        $mulai_magang=input($_POST["mulai_magang"]);
        $akhir_magang=input($_POST["akhir_magang"]);
        $email=input($_POST["email"]);
        $no_telp=input($_POST["no_telp"]);
        $alamat=input($_POST["alamat"]);
        
        $ekstensi_diperbolehkan = array('png','jpg','jpeg','gif');
        $foto = $_FILES['foto']['name'];
        $x = explode('.', $foto);
        $ekstensi = strtolower(end($x));
        $ukuran = $_FILES['foto']['size'];
        $file_tmp = $_FILES['foto']['tmp_name'];

        // Generate kode mahasiswa yang unik
        $query = mysqli_query($kon, "SELECT max(id_mahasiswa) as id_terbesar FROM tbl_mahasiswa");
        $ambil = mysqli_fetch_array($query);
        $id_mahasiswa = $ambil['id_terbesar'];
        $id_mahasiswa++;
        $huruf = "M";
        $kode_mahasiswa = $huruf . sprintf("%03s", $id_mahasiswa);

        // Cek apakah kode sudah ada di tbl_user, jika ada increment terus sampai dapat yang unik
        $cek_kode = mysqli_query($kon, "SELECT kode_pengguna FROM tbl_user WHERE kode_pengguna = '$kode_mahasiswa'");
        while(mysqli_num_rows($cek_kode) > 0) {
            $id_mahasiswa++;
            $kode_mahasiswa = $huruf . sprintf("%03s", $id_mahasiswa);
            $cek_kode = mysqli_query($kon, "SELECT kode_pengguna FROM tbl_user WHERE kode_pengguna = '$kode_mahasiswa'");
        }

        // Simpan ke tbl_user
        $sql_user = "INSERT INTO tbl_user (kode_pengguna) VALUES ('$kode_mahasiswa')";
        $simpan_pengguna = mysqli_query($kon, $sql_user);

        if (!empty($foto)){
            if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
                move_uploaded_file($file_tmp, 'apps/mahasiswa/foto/'.$foto);
                $sql = "INSERT INTO tbl_mahasiswa (kode_mahasiswa, nama, universitas, jurusan, nim, mulai_magang, akhir_magang, alamat, no_telp, foto, email, status_pendaftaran) VALUES
                ('$kode_mahasiswa','$nama','$universitas','$jurusan','$nim','$mulai_magang','$akhir_magang','$alamat','$no_telp','$foto','$email','pending')";
            }
        } else {
            $foto = "foto_default.png";
            $sql = "INSERT INTO tbl_mahasiswa (kode_mahasiswa, nama, universitas, jurusan, nim, mulai_magang, akhir_magang, alamat, no_telp, foto, email, status_pendaftaran) VALUES
            ('$kode_mahasiswa','$nama','$universitas','$jurusan','$nim','$mulai_magang','$akhir_magang','$alamat','$no_telp','$foto','$email','pending')";
        }

        $simpan_mahasiswa = mysqli_query($kon, $sql);
        
        if ($simpan_pengguna && $simpan_mahasiswa) {
            mysqli_query($kon,"COMMIT");
            $pesan_sukses = true;
        } else {
            mysqli_query($kon,"ROLLBACK");
            $pesan_gagal = true;
        }
    }
}

// Get logo dari database
include 'config/database.php';
$query = mysqli_query($kon, "SELECT * FROM tbl_site LIMIT 1");
$row = mysqli_fetch_array($query);
$nama_instansi = $row['nama_instansi'];
$logo = $row['logo'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="apps/pengaturan/logo/<?php echo $logo; ?>">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Mahasiswa | <?php echo $nama_instansi; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(107, 47, 255, 0.15) 0%, transparent 70%);
            top: -300px;
            right: -300px;
            animation: pulse 4s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(67, 24, 255, 0.1) 0%, transparent 70%);
            bottom: -200px;
            left: -200px;
            animation: pulse 6s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .particle {
            position: fixed;
            width: 4px;
            height: 4px;
            background: rgba(107, 47, 255, 0.6);
            border-radius: 50%;
            animation: float-particle 10s infinite;
            z-index: 0;
        }

        @keyframes float-particle {
            0%, 100% { transform: translateY(0) translateX(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100vh) translateX(100px); opacity: 0; }
        }

        .register-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(26, 26, 46, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(107, 47, 255, 0.3);
            border-radius: 25px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.5);
            padding: 50px 45px;
            position: relative;
            z-index: 10;
            animation: slideUp 0.7s ease-out;
        }

        .register-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6B2FFF, #4318FF, #00c9ff, #6B2FFF);
            background-size: 200% 100%;
            animation: gradient-flow 3s linear infinite;
            border-radius: 25px 25px 0 0;
        }

        @keyframes gradient-flow {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .register-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-wrapper {
            width: 90px;
            height: 90px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, #6B2FFF, #4318FF);
            border-radius: 50%;
            padding: 3px;
            box-shadow: 0 10px 30px rgba(107, 47, 255, 0.5);
        }

        .logo-inner {
            width: 100%;
            height: 100%;
            background: #1a1a2e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .logo-inner img {
            width: 60%;
            height: 60%;
            object-fit: contain;
        }

        .register-header h1 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #6B2FFF, #00c9ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .register-header p {
            color: #b8b8ff;
            font-size: 14px;
        }

        .alert {
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #10b981;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        .alert i {
            margin-right: 10px;
            font-size: 18px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #b8b8ff;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(107, 47, 255, 0.3);
            border-radius: 12px;
            font-size: 14px;
            color: #fff;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            border-color: #6B2FFF;
            box-shadow: 0 0 0 4px rgba(107, 47, 255, 0.2);
        }

        .form-control::placeholder {
            color: rgba(184, 184, 255, 0.4);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .file-upload-wrapper {
            position: relative;
        }

        .file-upload-input {
            display: none;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(107, 47, 255, 0.3);
            border-radius: 12px;
            color: rgba(184, 184, 255, 0.7);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload-label:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: #6B2FFF;
        }

        .file-upload-label i {
            color: #6B2FFF;
        }

        .preview-container {
            margin-top: 15px;
            text-align: center;
        }

        #preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 12px;
            border: 2px solid rgba(107, 47, 255, 0.3);
            object-fit: cover;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #6B2FFF 0%, #4318FF 100%);
            border: none;
            border-radius: 15px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 10px 30px rgba(107, 47, 255, 0.4);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(107, 47, 255, 0.6);
        }

        .btn-back {
            width: 100%;
            padding: 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(107, 47, 255, 0.3);
            border-radius: 15px;
            color: #b8b8ff;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: #6B2FFF;
            color: #00c9ff;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .register-container {
                padding: 35px 25px;
            }
            .register-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
    <div class="particle" style="left: 30%; animation-delay: 2s;"></div>
    <div class="particle" style="left: 50%; animation-delay: 4s;"></div>
    <div class="particle" style="left: 70%; animation-delay: 1s;"></div>
    <div class="particle" style="left: 90%; animation-delay: 3s;"></div>

    <div class="register-container">
        <div class="register-header">
            <div class="logo-wrapper">
                <div class="logo-inner">
                    <img src="apps/pengaturan/logo/<?php echo $logo; ?>" alt="Logo">
                </div>
            </div>
            <h1><i class="fas fa-graduation-cap"></i> PENDAFTARAN MAHASISWA MAGANG</h1>
            <p>Silakan isi formulir di bawah ini untuk mendaftar</p>
        </div>

        <?php if(isset($pesan_sukses)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Pendaftaran Berhasil!</strong><br>
                Silakan tunggu konfirmasi dari admin.
            </div>
        </div>
        <?php endif; ?>

        <?php if(isset($pesan_gagal)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Pendaftaran Gagal!</strong><br>
                Terjadi kesalahan. Silakan coba lagi.
            </div>
        </div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama Mahasiswa" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-university"></i> Universitas *</label>
                    <input type="text" name="universitas" class="form-control" placeholder="Nama Universitas" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-book"></i> Jurusan *</label>
                    <input type="text" name="jurusan" class="form-control" placeholder="Nama Jurusan" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-id-card"></i> NIM *</label>
                    <input type="text" name="nim" class="form-control" placeholder="Nomor Induk Mahasiswa" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> Mulai Magang *</label>
                    <input type="date" name="mulai_magang" class="form-control" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-calendar-check"></i> Akhir Magang *</label>
                    <input type="date" name="akhir_magang" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email *</label>
                    <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> No Telepon *</label>
                    <input type="text" name="no_telp" class="form-control" placeholder="08xxxxxxxxxx" required>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat Lengkap</label>
                <textarea class="form-control" name="alamat" placeholder="Alamat Lengkap"></textarea>
            </div>

            <div class="form-group">
                <label><i class="fas fa-camera"></i> Foto Profil</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="foto" id="foto" class="file-upload-input" accept="image/*">
                    <label for="foto" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span id="file-name">Pilih Foto (Opsional)</span>
                    </label>
                </div>
                <div class="preview-container">
                    <img id="preview" src="source/img/size.png" alt="Preview">
                </div>
            </div>

            <button type="submit" name="daftar_mahasiswa" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Daftar Sekarang
            </button>

            <a href="login.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Login
            </a>
        </form>
    </div>

    <script>
        document.getElementById('foto').addEventListener('change', function(e) {
            var fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih Foto (Opsional)';
            document.getElementById('file-name').textContent = fileName;

            if(e.target.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview').src = e.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</body>
</html>