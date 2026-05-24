<?php 
  if ($_SESSION["level"]!='Admin' and $_SESSION["level"]!='admin'){
    echo"<br><div class='alert alert-danger'>Tidak Memiliki Hak Akses</div>";
    exit;
  }
?>

<style>
.pengaturan-section {
    background: linear-gradient(135deg, rgba(107, 47, 255, 0.1), rgba(67, 24, 255, 0.1));
    backdrop-filter: blur(10px);
    border: 1px solid rgba(107, 47, 255, 0.3);
    border-radius: 20px;
    padding: 35px;
    margin-bottom: 25px;
    position: relative;
    overflow: hidden;
}

.pengaturan-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #6B2FFF, #4318FF, #00c9ff);
}

.section-title {
    font-size: 22px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid rgba(107, 47, 255, 0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-title i {
    color: #6B2FFF;
    font-size: 24px;
}

.form-group-modern {
    margin-bottom: 25px;
}

.form-label-modern {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #b8b8ff;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-label-modern i {
    color: #6B2FFF;
    font-size: 16px;
}

.form-input-modern {
    width: 100%;
    padding: 14px 18px;
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(107, 47, 255, 0.3);
    border-radius: 12px;
    color: #fff;
    font-size: 15px;
    transition: all 0.3s ease;
}

.form-input-modern:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.08);
    border-color: #6B2FFF;
    box-shadow: 0 0 0 3px rgba(107, 47, 255, 0.2);
}

.form-input-modern::placeholder {
    color: rgba(184, 184, 255, 0.5);
}

.form-input-modern:disabled {
    background: rgba(255, 255, 255, 0.02);
    color: #7a7a9d;
    cursor: not-allowed;
}

.input-group-modern {
    display: flex;
    gap: 12px;
}

.input-group-modern .form-input-modern {
    flex: 1;
}

.btn-browse {
    background: linear-gradient(135deg, #00c9ff, #92fe9d);
    border: none;
    color: #fff;
    padding: 14px 24px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(0, 201, 255, 0.4);
    white-space: nowrap;
}

.btn-browse:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(0, 201, 255, 0.6);
}

.btn-simpan {
    background: linear-gradient(135deg, #6B2FFF, #4318FF);
    border: none;
    color: #fff;
    padding: 16px 40px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(107, 47, 255, 0.4);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}

.btn-simpan:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(107, 47, 255, 0.6);
}

.logo-preview {
    margin-top: 15px;
    padding: 15px;
    background: rgba(255, 255, 255, 0.03);
    border: 2px solid rgba(107, 47, 255, 0.2);
    border-radius: 12px;
    display: inline-block;
}

.logo-preview img {
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
}

.file-hidden {
    visibility: hidden;
    position: absolute;
}

/* Time Input Styling */
input[type="time"].form-input-modern {
    color-scheme: dark;
}

input[type="time"].form-input-modern::-webkit-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
}
</style>

<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda">
                <em class="fa fa-home"></em>
            </a></li>
        <li class="active">Pengaturan Website</li>
    </ol>
</div>

<div class="row">
    <div class="col-md-12">
        <?php
            if (isset($_GET['edit'])) {
                if ($_GET['edit']=='berhasil'){
                    echo"<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Pengaturan Website Telah Diupdate</div>";
                }else if ($_GET['edit']=='gagal'){
                    echo"<div class='alert alert-danger'><i class='fa fa-times-circle'></i> <strong>Gagal!</strong> Pengaturan Website Gagal Diupdate</div>";
                }    
            }

            if (isset($_GET['absen'])) {
                if ($_GET['absen']=='berhasil'){
                    echo"<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Pengaturan Absensi Telah Diupdate</div>";
                }else if ($_GET['absen']=='gagal'){
                    echo"<div class='alert alert-danger'><i class='fa fa-times-circle'></i> <strong>Gagal!</strong> Pengaturan Absensi Gagal Diupdate</div>";
                }    
            }
        ?>

        <?php
            include 'config/database.php';
            $hasil=mysqli_query($kon,"select * from tbl_site order by nama_instansi desc limit 1");
            $data = mysqli_fetch_array($hasil); 
        ?>

        <div class="pengaturan-section">
            <h3 class="section-title">
                <i class="fa fa-building"></i>
                Profil Instansi
            </h3>

            <form action="apps/pengaturan/edit.php" method="post" enctype="multipart/form-data">
                <input type="hidden" class="form-control" value="<?php echo $data['id_site'];?>" name="id">
                
                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-university"></i>
                        Nama Instansi
                    </label>
                    <input type="text" class="form-input-modern" value="<?php echo $data['nama_instansi'];?>" name="nama_instansi" placeholder="Masukan Nama Instansi" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-user-circle"></i>
                        Nama Ketua (Pimpinan)
                    </label>
                    <input type="text" class="form-input-modern" value="<?php echo $data['pimpinan'];?>" name="pimpinan" placeholder="Masukan Nama Ketua" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-user"></i>
                        Nama Pembina Magang
                    </label>
                    <input type="text" class="form-input-modern" value="<?php echo $data['pembimbing'];?>" name="pembimbing" placeholder="Masukan Nama Pembimbing" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-map-marker"></i>
                        Alamat
                    </label>
                    <input type="text" class="form-input-modern" value="<?php echo $data['alamat'];?>" placeholder="Masukan Alamat Instansi" name="alamat">
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-phone"></i>
                        No Telepon
                    </label>
                    <input type="text" class="form-input-modern" value="<?php echo $data['no_telp'];?>" placeholder="Masukan Nomor Telp" name="no_telp">
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-globe"></i>
                        Website
                    </label>
                    <input type="text" class="form-input-modern" value="<?php echo $data['website'];?>" placeholder="Masukan Alamat Website" name="website">
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-image"></i>
                        Logo Instansi
                    </label>
                    <input type="file" name="logo" class="file file-hidden">
                    <div class="input-group-modern">
                        <input type="text" class="form-input-modern" disabled placeholder="Pilih file logo..." id="file">
                        <button type="button" id="pilih_logo" class="btn-browse">
                            <i class="fa fa-folder-open"></i> Pilih Logo
                        </button>
                    </div>
                    <div class="logo-preview">
                        <img src="apps/pengaturan/logo/<?php echo $data['logo'];?>" id="preview" width="150" alt="Logo Preview">
                    </div>
                    <input type="hidden" name="logo_sebelumnya" value="<?php echo $data['logo'];?>" />
                </div>

                <button type="submit" class="btn-simpan" name="ubah_aplikasi">
                    <i class="fa fa-save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </form>
        </div>

        <?php
            $query = mysqli_query($kon, "select * from tbl_setting_absensi limit 1");    
            $row = mysqli_fetch_array($query);
            $id_waktu=$row['id_waktu'];
            $mulai_absen=$row['mulai_absen'];
            $akhir_absen=$row['akhir_absen'];
        ?>

        <div class="pengaturan-section">
            <h3 class="section-title">
                <i class="fa fa-clock-o"></i>
                Pengaturan Absensi
            </h3>

            <form action="apps/pengaturan/absensi.php" method="post">
                <input type="hidden" class="form-input-modern" value="<?php echo $id_waktu ?>" name="id_waktu">

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-clock-o"></i>
                        Waktu Mulai Absensi
                    </label>
                    <input type="time" class="form-input-modern" value="<?php echo $mulai_absen ?>" name="mulai_absen" placeholder="Masukan Mulai Absensi" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">
                        <i class="fa fa-clock-o"></i>
                        Waktu Akhir Absensi
                    </label>
                    <input type="time" class="form-input-modern" value="<?php echo $akhir_absen ?>" name="akhir_absen" placeholder="Masukan Akhir Absensi" required>
                </div>

                <button type="submit" class="btn-simpan" name="ubah_absen">
                    <i class="fa fa-save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on("click", "#pilih_logo", function() {
        var file = $(this).parents().find(".file");
        file.trigger("click");
    });

    $('input[type="file"]').change(function(e) {
        var fileName = e.target.files[0].name;
        $("#file").val(fileName);

        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById("preview").src = e.target.result;
        };
        reader.readAsDataURL(this.files[0]);
    });
</script>