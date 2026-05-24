<style>
.profil-container {
    max-width: 1000px;
    margin: 0 auto;
}

.profil-card {
    background: linear-gradient(135deg, rgba(107, 47, 255, 0.1), rgba(67, 24, 255, 0.1));
    backdrop-filter: blur(10px);
    border: 1px solid rgba(107, 47, 255, 0.3);
    border-radius: 20px;
    padding: 40px;
    position: relative;
    overflow: hidden;
}

.profil-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #6B2FFF, #4318FF, #00c9ff);
}

.profil-header {
    display: flex;
    align-items: center;
    gap: 30px;
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 2px solid rgba(107, 47, 255, 0.2);
}

.foto-wrapper {
    position: relative;
}

.foto-profil {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 5px solid #6B2FFF;
    object-fit: cover;
    box-shadow: 0 10px 30px rgba(107, 47, 255, 0.5), 0 0 0 2px rgba(67, 24, 255, 0.3);
    transition: all 0.3s ease;
    background: #1a1a2e;
}

.foto-profil:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 40px rgba(107, 47, 255, 0.6);
}

.profil-info-header {
    flex: 1;
}

.profil-nama {
    font-size: 28px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 8px;
}

.profil-role {
    font-size: 16px;
    color: #a8a8ff;
    font-weight: 500;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
    margin-bottom: 30px;
}

.info-item {
    background: rgba(255, 255, 255, 0.03);
    padding: 20px;
    border-radius: 15px;
    border: 1px solid rgba(107, 47, 255, 0.2);
    transition: all 0.3s ease;
}

.info-item:hover {
    background: rgba(107, 47, 255, 0.1);
    border-color: rgba(107, 47, 255, 0.4);
    transform: translateY(-3px);
}

.info-label {
    font-size: 13px;
    color: #a8a8ff;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-label i {
    color: #6B2FFF;
    font-size: 16px;
}

.info-value {
    font-size: 16px;
    color: #fff;
    font-weight: 500;
}

.btn-ubah-password {
    background: linear-gradient(135deg, #6B2FFF, #4318FF);
    border: none;
    color: #fff;
    padding: 16px 32px;
    border-radius: 15px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(107, 47, 255, 0.4);
    display: inline-flex;
    align-items: center;
    gap: 12px;
}

.btn-ubah-password:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(107, 47, 255, 0.6);
}

.btn-ubah-password i {
    font-size: 18px;
}

/* Responsive */
@media (max-width: 768px) {
    .profil-header {
        flex-direction: column;
        text-align: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .profil-card {
        padding: 25px 20px;
    }
    
    .foto-profil {
        width: 120px;
        height: 120px;
    }
}
</style>

<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda">
                <em class="fa fa-home"></em>
            </a></li>
        <li class="active">Profil</li>
    </ol>
</div>

<div class="profil-container">
    <div class="row">
        <div class="col-md-12">
            <?php 
                include 'config/database.php';
                $kode_pengguna=$_SESSION["kode_pengguna"];
                $sql="SELECT * FROM tbl_mahasiswa WHERE kode_mahasiswa='$kode_pengguna' LIMIT 1";
                $hasil=mysqli_query($kon,$sql);
                $data = mysqli_fetch_array($hasil); 
            ?>

            <?php
                if (isset($_GET['pengguna'])) {
                    if ($_GET['pengguna']=='berhasil'){
                        echo"<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Password Berhasil Diubah</div>";
                    }else if ($_GET['pengguna']=='gagal'){
                        echo"<div class='alert alert-danger'><i class='fa fa-times-circle'></i> <strong>Gagal!</strong> Password Gagal Diubah</div>";
                    }    
                }
            ?>
                
            <div class="profil-card">
                <div class="profil-header">
                    <div class="foto-wrapper">
                        <img src="apps/mahasiswa/foto/<?php echo $data['foto']; ?>" class="foto-profil" alt="Foto Profil">
                    </div>
                    <div class="profil-info-header">
                        <h2 class="profil-nama"><?php echo $data['nama'];?></h2>
                        <p class="profil-role">Mahasiswa PKL</p>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa fa-id-card"></i>
                            NIM
                        </div>
                        <div class="info-value"><?php echo $data['nim'];?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa fa-university"></i>
                            Universitas
                        </div>
                        <div class="info-value"><?php echo $data['universitas'];?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa fa-graduation-cap"></i>
                            Jurusan
                        </div>
                        <div class="info-value"><?php echo $data['jurusan']; ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa fa-phone"></i>
                            No. Telepon
                        </div>
                        <div class="info-value"><?php echo $data['no_telp'];?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa fa-calendar-check-o"></i>
                            Tanggal Masuk
                        </div>
                        <div class="info-value"><?php echo date('d/m/Y', strtotime($data["mulai_magang"]));?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">
                            <i class="fa fa-calendar-times-o"></i>
                            Tanggal Selesai
                        </div>
                        <div class="info-value"><?php echo date('d/m/Y', strtotime($data["akhir_magang"]));?></div>
                    </div>

                    <div class="info-item" style="grid-column: 1 / -1;">
                        <div class="info-label">
                            <i class="fa fa-map-marker"></i>
                            Alamat
                        </div>
                        <div class="info-value"><?php echo $data['alamat'];?></div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 20px;">
                    <button kode_mahasiswa="<?php echo $data['kode_mahasiswa'];?>" class="password btn-ubah-password">
                        <i class="fa fa-key"></i>
                        <span>Ubah Password</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="judul"></h4>
            </div>
            <div class="modal-body">
                <div id="tampil_data"></div>  
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fa fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.password').on('click',function(){
        var kode_mahasiswa = $(this).attr("kode_mahasiswa");
        $.ajax({
            url: 'apps/pengguna/ubah_password.php',
            method: 'post',
            data: {kode_mahasiswa:kode_mahasiswa},
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='<i class="fa fa-key"></i> Ubah Password';
            }
        });
        $('#modal').modal('show');
    });
</script>