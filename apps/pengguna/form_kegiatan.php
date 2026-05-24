<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id_mahasiswa = isset($_POST['id_mahasiswa']) ? (int)$_POST['id_mahasiswa'] : 0;

if ($id_mahasiswa == 0) {
    echo "<div class='alert alert-danger'>Error: ID Mahasiswa tidak valid!</div>";
    exit;
}
?>

<form method="POST" action="apps/pengguna/mulai_kegiatan.php">
    <input type="hidden" name="id_mahasiswa" value="<?= $id_mahasiswa ?>">
    
    <div class="form-group">
        <label>Kegiatan <span class="text-danger">*</span></label>
        <textarea name="kegiatan" class="form-control" rows="3" placeholder="Deskripsikan kegiatan yang dilakukan..." required></textarea>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Waktu Mulai <span class="text-danger">*</span></label>
                <input type="time" name="waktu_awal" class="form-control" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Waktu Selesai <span class="text-danger">*</span></label>
                <input type="time" name="waktu_akhir" class="form-control" required>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <button type="submit" name="simpan_kegiatan" class="btn btn-success">
            <i class="fa fa-save"></i> Simpan Kegiatan
        </button>
    </div>
</form>