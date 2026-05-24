<?php
// JANGAN session_start()!

// Path root project yang akurat
$root_path = dirname(__DIR__, 3) . '/';

// Include koneksi database yang benar
include $root_path . 'config/database.php';

// Cek id_mahasiswa
if (!isset($_GET['id_mahasiswa'])) {
    header('Location: ' . $root_path . 'index.php?page=mahasiswa');
    exit;
}

$id_mahasiswa = $_GET['id_mahasiswa'];
$id_mahasiswa = mysqli_real_escape_string($kon, $id_mahasiswa);

// Ambil data mahasiswa
$sql = "SELECT m.*, u.username 
        FROM tbl_mahasiswa m 
        LEFT JOIN tbl_user u ON m.kode_mahasiswa = u.kode_pengguna 
        WHERE m.id_mahasiswa = '$id_mahasiswa'";
$result = mysqli_query($kon, $sql);
$data = mysqli_fetch_array($result);

if (!$data) {
    echo "<script>
        alert('Data mahasiswa tidak ditemukan!');
        window.location = '" . $root_path . "index.php?page=mahasiswa';
    </script>";
    exit;
}

// Proses simpan username & password
if (isset($_POST['simpan_user'])) {
    $kode_mahasiswa = $data['kode_mahasiswa'];
    $username = trim($_POST['username']);
    $password_plain = trim($_POST['password']);
    $password = md5($password_plain);
    $nama = $data['nama'];
    $no_telp = $data['no_telp'];

    mysqli_query($kon, "START TRANSACTION");

    $cek_user = mysqli_query($kon, "SELECT * FROM tbl_user WHERE kode_pengguna = '$kode_mahasiswa'");
    if (mysqli_num_rows($cek_user) > 0) {
        $sql_update = "UPDATE tbl_user SET 
                       username = '$username',
                       password = '$password',
                       level = 'Mahasiswa'
                       WHERE kode_pengguna = '$kode_mahasiswa'";
    } else {
        $sql_update = "INSERT INTO tbl_user (kode_pengguna, username, password, level) 
                       VALUES ('$kode_mahasiswa', '$username', '$password', 'Mahasiswa')";
    }

    $update_user = mysqli_query($kon, $sql_update);
    $update_status = mysqli_query($kon, "UPDATE tbl_mahasiswa SET status_pendaftaran = 'diterima' WHERE id_mahasiswa = '$id_mahasiswa'");

    if ($update_user && $update_status) {
        mysqli_query($kon, "COMMIT");

        $phone = preg_replace('/^0/', '62', trim($no_telp));
        if (empty($phone) || $phone === '62') {
            // Jika nomor kosong, langsung kembali
            echo "<script>
                alert('Username & Password berhasil disimpan!\\n\\nTapi nomor WhatsApp kosong.');
                window.location.href = '" . $root_path . "index.php?page=mahasiswa&pengguna=berhasil';
            </script>";
            exit;
        }

        // Pesan WhatsApp
        $message = "Halo {$nama},%0A%0A" .
                   "Selamat! Pendaftaran magang Anda Di SAPACODEID telah *diterima*.%0A%0A" .
                   "Akun login Anda:%0A" .
                   "*Username:* {$username}%0A" .
                   "*Password:* {$password_plain}%0A%0A" .
                   "Silakan login di: http://absensimagang.test/login.php%0A%0A" .
                   "Terima kasih dan selamat bergabung!";

        $wa_link = "https://wa.me/{$phone}?text={$message}";

        // Halaman sukses dengan tombol WhatsApp besar (pasti jalan!)
        echo '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Berhasil Disimpan!</title>
            <link href="' . $root_path . 'template/css/bootstrap.min.css" rel="stylesheet">
            <link href="' . $root_path . 'template/css/font-awesome.min.css" rel="stylesheet">
            <style>
                body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 80px 20px; min-height: 100vh; }
                .success-box { max-width: 700px; margin: 0 auto; background: white; padding: 50px; border-radius: 20px; text-align: center; box-shadow: 0 15px 50px rgba(0,0,0,0.4); }
                .wa-btn { background: #25D366; color: white; padding: 18px 40px; font-size: 20px; border-radius: 50px; text-decoration: none; display: inline-block; margin: 30px 0; font-weight: bold; }
                .wa-btn:hover { background: #128C7E; color: white; transform: scale(1.05); transition: 0.3s; }
                .info { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class="success-box">
                <h1 style="color: green;"><i class="fa fa-check-circle fa-3x"></i></h1>
                <h2>Username & Password Berhasil Disimpan!</h2>
                <div class="info">
                    <p><strong>Mahasiswa:</strong> ' . htmlspecialchars($nama) . '</p>
                    <p><strong>Username:</strong> ' . htmlspecialchars($username) . '</p>
                    <p><strong>Password:</strong> ' . htmlspecialchars($password_plain) . '</p>
                    <p><strong>No. Telp:</strong> ' . htmlspecialchars($no_telp) . '</p>
                </div>
                <a href="' . $wa_link . '" target="_blank" class="wa-btn">
                    <i class="fa fa-whatsapp fa-2x"></i> Buka WhatsApp & Kirim Kredensial
                </a>
                <br><br>
                <a href="http://absensimagang.test/index.php?page=mahasiswa" class="btn btn-primary btn-lg">
                    <i class="fa fa-arrow-left"></i> Kembali ke Daftar Mahasiswa
                </a>
            </div>
        </body>
        </html>';
        exit;
    } else {
        mysqli_query($kon, "ROLLBACK");
        $error = "Gagal menyimpan data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Setting Akun Mahasiswa</title>
    <link href="<?php echo $root_path; ?>template/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $root_path; ?>template/css/font-awesome.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 50px; min-height: 100vh; }
        .container-box { max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
        .header h2 { color: #667eea; text-align: center; margin-bottom: 30px; }
        .info-box { background: #f8f9fa; border-left: 4px solid #667eea; padding: 15px; margin-bottom: 25px; border-radius: 8px; }
        .wa-info { background: #e8f5e8; border-left: 4px solid #25D366; padding: 15px; margin: 20px 0; border-radius: 8px; color: #1e7e34; }
    </style>
</head>
<body>
    <div class="container-box">
        <div class="header">
            <h2><i class="fa fa-user-plus"></i> Setting Akun Mahasiswa</h2>
            <p class="text-muted">Buat username & password untuk mahasiswa yang baru diterima.</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> <?= $error; ?></div>
        <?php endif; ?>

        <div class="info-box">
            <p><strong><i class="fa fa-user"></i> Nama:</strong> <?= htmlspecialchars($data['nama']); ?></p>
            <p><strong><i class="fa fa-university"></i> Universitas:</strong> <?= htmlspecialchars($data['universitas']); ?></p>
            <p><strong><i class="fa fa-id-card"></i> NIM:</strong> <?= htmlspecialchars($data['nim']); ?></p>
            <p><strong><i class="fa fa-phone"></i> No. Telp:</strong> <?= htmlspecialchars($data['no_telp']); ?></p>
        </div>

        <div class="wa-info">
            <i class="fa fa-whatsapp" style="color:#25D366; font-size:18px;"></i>
            <strong>Setelah simpan:</strong> Akan muncul tombol besar untuk buka WhatsApp.
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" 
                       value="<?= htmlspecialchars($data['username'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Password <span class="text-danger">*</span></label>
                <input type="text" name="password" class="form-control" required>
                <small class="text-muted">Password akan dikirim via WhatsApp</small>
            </div>

            <button type="submit" name="simpan_user" class="btn btn-success btn-lg btn-block">
                <i class="fa fa-save"></i> Simpan & Buka WhatsApp
            </button>

            <a href="http://absensimagang.test/index.php?page=mahasiswa" class="btn btn-default btn-block">
                <i class="fa fa-home"></i> Kembali ke Dashboard Admin
            </a>
        </form>
    </div>
</body>
</html>