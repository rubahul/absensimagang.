<?php
session_start();
include '../../config/database.php';

$id_mahasiswa = $_POST['id_mahasiswa'];
$kode_mahasiswa = $_POST['kode_mahasiswa'];

// Ambil data mahasiswa
$sql = "SELECT m.*, u.username 
        FROM tbl_mahasiswa m 
        LEFT JOIN tbl_user u ON m.kode_mahasiswa = u.kode_pengguna 
        WHERE m.id_mahasiswa = '$id_mahasiswa'";
$result = mysqli_query($kon, $sql);
$data = mysqli_fetch_array($result);
?>

<form action="apps/mahasiswa/pendaftaran/proses_setting_user.php" method="POST" id="form_setting_user">
    <input type="hidden" name="id_mahasiswa" value="<?= $id_mahasiswa; ?>">
    <input type="hidden" name="kode_mahasiswa" value="<?= $kode_mahasiswa; ?>">
    <input type="hidden" name="email" value="<?= $data['email']; ?>">
    <input type="hidden" name="nama" value="<?= $data['nama']; ?>">
    <input type="hidden" name="mulai_magang" value="<?= $data['mulai_magang']; ?>">
    <input type="hidden" name="akhir_magang" value="<?= $data['akhir_magang']; ?>">
    
    <!-- Tambahkan hidden untuk no_telp dan nama -->
    <input type="hidden" id="no_telp" value="<?= $data['no_telp']; ?>">
    <input type="hidden" id="nama_mahasiswa" value="<?= $data['nama']; ?>">
    
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group">
                <label>Username :</label>
                <input type="text" name="username" class="form-control" 
                       placeholder="Buat Username" 
                       value="<?= isset($data['username']) && $data['username'] ? $data['username'] : ''; ?>"
                       required>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label>Password :</label>
                <input type="text" name="password" class="form-control" 
                       placeholder="Buat Password" 
                       required>
            </div>
        </div>
    </div>

    <div class="form-group">
        <button type="submit" name="simpan_user" class="btn btn-success">
            <i class="fa fa-save"></i> Simpan
        </button>
    </div>
</form>

<script>
// Handle form submit via AJAX
$('#form_setting_user').on('submit', function(e){
    e.preventDefault();
    
    var username = $('input[name="username"]').val();
    var password = $('input[name="password"]').val();
    var nama = $('#nama_mahasiswa').val();
    var no_telp = $('#no_telp').val();
    
    // Format nomor: hilangkan 0 awal jika ada, ganti jadi 62 (untuk Indonesia)
    var phone = no_telp.replace(/^0/, '62');
    if (phone === '' || phone === '62') {
        alert('Nomor telepon mahasiswa tidak valid!');
        return;
    }
    
    // Buat pesan pre-filled
    var message = "Halo " + nama + ",\n\n" +
                  "Akun magang Anda telah dibuat dengan detail berikut:\n\n" +
                  "Username: " + username + "\n" +
                  "Password: " + password + "\n\n" +
                  "Silakan login ke sistem magang.\n" +
                  "Terima kasih.";
    
    var encodedMessage = encodeURIComponent(message);
    var waLink = "https://wa.me/" + phone + "?text=" + encodedMessage;
    
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success: function(response){
            if(response.trim() == 'berhasil' || response.trim() == 'berhasil_no_email'){
                alert('Username & Password berhasil disimpan!\n\nSekarang akan dibuka WhatsApp untuk mengirim kredensial secara manual ke mahasiswa.');
                $('#modal').modal('hide');
                location.reload();
                
                // Buka tab baru ke wa.me (admin tinggal klik kirim di WA)
                window.open(waLink, '_blank');
            } else {
                alert('Gagal menyimpan data: ' + response);
            }
        },
        error: function(){
            alert('Terjadi kesalahan saat menyimpan data!');
        }
    });
});
</script>