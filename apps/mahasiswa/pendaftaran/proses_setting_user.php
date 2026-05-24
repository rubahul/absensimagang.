<?php
session_start();
include '../../config/database.php';

if (isset($_POST['simpan_user'])) {
    $id_mahasiswa = $_POST['id_mahasiswa'];
    $kode_mahasiswa = $_POST['kode_mahasiswa'];
    $username = trim($_POST['username']);
    $password_plain = trim($_POST['password']);
    $password = md5($password_plain);
    
    // Data untuk email
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $mulai_magang = date('d-m-Y', strtotime($_POST['mulai_magang']));
    $akhir_magang = date('d-m-Y', strtotime($_POST['akhir_magang']));
    
    mysqli_query($kon, "START TRANSACTION");
    
    // Update tbl_user
    $sql_update = "UPDATE tbl_user SET 
                   username = '$username',
                   password = '$password',
                   level = 'Mahasiswa'
                   WHERE kode_pengguna = '$kode_mahasiswa'";
    $update = mysqli_query($kon, $sql_update);
    
    // Update status mahasiswa jadi diterima
    $sql_status = "UPDATE tbl_mahasiswa SET status_pendaftaran = 'diterima' WHERE id_mahasiswa = '$id_mahasiswa'";
    $update_status = mysqli_query($kon, $sql_status);
    
    if ($update && $update_status) {
        mysqli_query($kon, "COMMIT");
        
        // Kirim email
        $to = $email;
        $subject = "Pendaftaran Magang Disetujui - Akun Anda Aktif";
        
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #6B2FFF, #4318FF); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .credentials { background: white; padding: 20px; margin: 20px 0; border-left: 4px solid #6B2FFF; border-radius: 5px; }
                .credentials strong { color: #6B2FFF; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
                .button { display: inline-block; background: #6B2FFF; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎉 Selamat! Pendaftaran Anda Disetujui</h1>
                </div>
                <div class='content'>
                    <p>Halo <strong>{$nama}</strong>,</p>
                    
                    <p>Kami dengan senang hati mengumumkan bahwa pendaftaran magang Anda telah <strong>DISETUJUI</strong>!</p>
                    
                    <div class='credentials'>
                        <h3>📝 Informasi Akun Anda:</h3>
                        <p><strong>Username:</strong> {$username}</p>
                        <p><strong>Password:</strong> {$password_plain}</p>
                        <p><strong>Mulai Magang:</strong> {$mulai_magang}</p>
                        <p><strong>Akhir Magang:</strong> {$akhir_magang}</p>
                    </div>
                    
                    <p>⚠️ <strong>PENTING:</strong> Harap simpan username dan password Anda dengan aman.</p>
                    
                    <p>Silakan login menggunakan akun Anda untuk mulai melakukan absensi dan mengisi kegiatan harian.</p>
                    
                    <a href='http://localhost/absensimagang/login.php' class='button'>Login Sekarang</a>
                    
                    <p style='margin-top: 30px;'>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami.</p>
                    
                    <p>Selamat magang! 🚀</p>
                    
                    <p>Hormat kami,<br><strong>Tim Absensi Magang</strong></p>
                </div>
                <div class='footer'>
                    <p>Email ini dikirim otomatis oleh sistem.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: noreply@absensimagang.com" . "\r\n";
        
        // Kirim email
        $email_sent = @mail($to, $subject, $message, $headers);
        
        if ($email_sent) {
            echo "berhasil";
        } else {
            echo "berhasil_no_email";
        }
    } else {
        mysqli_query($kon, "ROLLBACK");
        echo "gagal";
    }
} else {
    echo "tidak_ada_data";
}
?>