<!-- apps/mahasiswa/index.php -->

<?php 
    if ($_SESSION["level"]!='Admin' and $_SESSION["level"]!='admin'){
    echo"<br><div class='alert alert-danger'>Tidak memiliki Hak Akses</div>";
    exit;
    }
?>

<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda">
                <em class="fa fa-home"></em>
            </a></li>
        <li class="active">Data Mahasiswa</li>
    </ol>
</div><!--/.row-->

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
            Data Mahasiswa
                <span class="pull-right clickable panel-toggle panel-button-tab-left"><em class="fa fa-toggle-up"></em></span></div>
            <div class="panel-body">
                <div class="row">
                <form action="#" method="GET">
                    <input type="hidden" name="page" value="mahasiswa"/>
                        <div class="col-sm-3">
                            <div class="form-group">
                            <input type="text" name="cari" id="cari" class="form-control"  value="" placeholder="Pencarian">
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <button type="submit" class="btn btn-info"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div><!--/.row-->

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-body">

            <?php
                // Validasi untuk menampilkan pesan pemberitahuan
                if (isset($_GET['add'])) {
                    if ($_GET['add']=='berhasil'){
                        echo"<div class='alert alert-success'><strong>Berhasil!</strong> Data Mahasiswa Telah Disimpan</div>";
                    }else if ($_GET['add']=='gagal'){
                        echo"<div class='alert alert-danger'><strong>Gagal!</strong> Data Mahasiswa Gagal Disimpan</div>";
                    }    
                }

                if (isset($_GET['edit'])) {
                    if ($_GET['edit']=='berhasil'){
                        echo"<div class='alert alert-success'><strong>Berhasil!</strong> Data Mahasiswa Telah Diupdate</div>";
                    }else if ($_GET['edit']=='gagal'){
                        echo"<div class='alert alert-danger'><strong>Gagal!</strong> Data Mahasiswa Gagal Diupdate</div>";
                    }    
                }

                if (isset($_GET['pengguna'])) {
                    if ($_GET['pengguna']=='berhasil'){
                        echo"<div class='alert alert-success'><strong>Berhasil!</strong> Setting Data Mahasiswa Berhasil</div>";
                    }else if ($_GET['pengguna']=='gagal'){
                        echo"<div class='alert alert-danger'><strong>Gagal!</strong> Setting Data Mahasiswa Gagal</div>";
                    }    
                }

                if (isset($_GET['hapus'])) {
                    if ($_GET['hapus']=='berhasil'){
                        echo"<div class='alert alert-success'><strong>Berhasil!</strong> Data Mahasiswa Telah Dihapus</div>";
                    }else if ($_GET['hapus']=='gagal'){
                        echo"<div class='alert alert-danger'><strong>Gagal!</strong> Data Mahasiswa Gagal Dihapus</div>";
                    }    
                }

                // Pesan untuk terima/tolak mahasiswa
                if (isset($_GET['terima'])) {
                    if ($_GET['terima']=='berhasil'){
                        echo"<div class='alert alert-success'><strong>Berhasil!</strong> Mahasiswa Telah Diterima</div>";
                    }else if ($_GET['terima']=='gagal'){
                        echo"<div class='alert alert-danger'><strong>Gagal!</strong> Mahasiswa Gagal Diterima</div>";
                    }    
                }

                if (isset($_GET['tolak'])) {
                    if ($_GET['tolak']=='berhasil'){
                        echo"<div class='alert alert-success'><strong>Berhasil!</strong> Mahasiswa Telah Ditolak</div>";
                    }else if ($_GET['tolak']=='gagal'){
                        echo"<div class='alert alert-danger'><strong>Gagal!</strong> Mahasiswa Gagal Ditolak</div>";
                    }    
                }
            ?>

                <!-- Filter Status -->
                <div class="form-group">
                    <a href="?page=mahasiswa" class="btn btn-default <?php echo !isset($_GET['status']) ? 'active' : ''; ?>">
                        <i class="fa fa-users"></i> Semua
                    </a>
                    <a href="?page=mahasiswa&status=pending" class="btn btn-warning <?php echo (isset($_GET['status']) && $_GET['status']=='pending') ? 'active' : ''; ?>">
                        <i class="fa fa-clock-o"></i> Menunggu Persetujuan
                    </a>
                    <a href="?page=mahasiswa&status=diterima" class="btn btn-success <?php echo (isset($_GET['status']) && $_GET['status']=='diterima') ? 'active' : ''; ?>">
                        <i class="fa fa-check"></i> Diterima
                    </a>
                    <a href="?page=mahasiswa&status=ditolak" class="btn btn-danger <?php echo (isset($_GET['status']) && $_GET['status']=='ditolak') ? 'active' : ''; ?>">
                        <i class="fa fa-times"></i> Ditolak
                    </a>
                </div>

                <div class="form-group">
                    <button type="button" class="btn btn-success" id="tombol_tambah"><i class="fa fa-plus"></i> Tambah Manual</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Status</th>
                                <th>Nama</th>
                                <th>Universitas</th>
                                <th>NIM</th>
                                <th>Mulai Magang</th>
                                <th>Ahir Magang</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
        
                        <tbody>

                        <?php
                            include 'config/database.php';
                            
                            // Filter berdasarkan status
                            $filter_status = "";
                            if (isset($_GET['status']) && $_GET['status'] != "") {
                                $status = $_GET['status'];
                                $filter_status = " AND status_pendaftaran='$status'";
                            }

                            // Query dengan pencarian
                            if (isset($_GET['cari']) AND $_GET['cari']!="") {
                                $cari=trim($_GET["cari"]);
                                $sql="SELECT * FROM tbl_mahasiswa WHERE 
                                (nama LIKE '%$cari%' OR 
                                nim LIKE '%$cari%' OR 
                                universitas LIKE '%$cari%' 
                                OR jurusan LIKE '%$cari%') $filter_status";
                            } else {
                                $sql="SELECT * FROM tbl_mahasiswa WHERE 1=1 $filter_status";
                            }

                            $hasil=mysqli_query($kon,$sql);
                            $no=0;
                            while ($data = mysqli_fetch_array($hasil)):
                            $no++;
                            
                            // Tentukan warna status
                            $status_pendaftaran = isset($data['status_pendaftaran']) ? $data['status_pendaftaran'] : 'diterima';
                            $badge_class = '';
                            $status_text = '';
                            
                            switch($status_pendaftaran) {
                                case 'pending':
                                    $badge_class = 'warning';
                                    $status_text = 'Menunggu';
                                    break;
                                case 'diterima':
                                    $badge_class = 'success';
                                    $status_text = 'Diterima';
                                    break;
                                case 'ditolak':
                                    $badge_class = 'danger';
                                    $status_text = 'Ditolak';
                                    break;
                                default:
                                    $badge_class = 'success';
                                    $status_text = 'Diterima';
                            }
                        ?>

                        <tr>
                            <td><?php echo $no; ?></td>
                            <td>
                                <span class="label label-<?php echo $badge_class; ?>">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                            <td><?php echo $data['nama']; ?></td>
                            <td><?php echo $data['universitas']; ?></td>
                            <td><?php echo $data['nim'];?></td>
                            <td><?php echo date('d-m-Y', strtotime($data["mulai_magang"])); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($data["akhir_magang"])); ?></td>
                            <td><img src="apps/mahasiswa/foto/<?php echo $data["foto"]; ?>" width="120"></td>
                            <td style="white-space: nowrap; text-align: center;">
                                <?php if($status_pendaftaran == 'pending'): ?>
                                    <!-- Tombol Terima/Tolak untuk mahasiswa pending -->
                                    <button id_mahasiswa="<?php echo $data['id_mahasiswa'];?>" 
                                            class="tombol_terima btn btn-success btn-xs" 
                                            style="padding: 3px 8px; margin: 2px;"
                                            title="Terima Mahasiswa">
                                        <i class="fa fa-check"></i>
                                    </button>
                                    <button id_mahasiswa="<?php echo $data['id_mahasiswa'];?>" 
                                            class="tombol_tolak btn btn-danger btn-xs" 
                                            style="padding: 3px 8px; margin: 2px;"
                                            title="Tolak Mahasiswa">
                                        <i class="fa fa-times"></i>
                                    </button>
                                <?php endif; ?>

                                <!-- Tombol standar untuk semua mahasiswa -->
                                <button id_mahasiswa="<?php echo $data['id_mahasiswa'];?>" 
                                        class="tombol_detail btn btn-success btn-xs" 
                                        style="padding: 3px 8px; margin: 2px;"
                                        title="Detail">
                                    <i class="fa fa-mouse-pointer"></i>
                                </button>
                                <button kode_mahasiswa="<?php echo $data['kode_mahasiswa'];?>" 
                                        class="tombol_setting btn btn-primary btn-xs" 
                                        style="padding: 3px 8px; margin: 2px;"
                                        title="Setting User">
                                    <i class="fa fa-user"></i>
                                </button>
                                <button id_mahasiswa="<?php echo $data['id_mahasiswa'];?>" 
                                        class="tombol_edit btn btn-warning btn-xs" 
                                        style="padding: 3px 8px; margin: 2px;"
                                        title="Edit">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <a href="apps/mahasiswa/hapus.php?id_mahasiswa=<?php echo $data['id_mahasiswa']; ?>&kode_mahasiswa=<?php echo $data['kode_mahasiswa']; ?>" 
                                   class="btn-hapus-mahasiswa btn btn-danger btn-xs" 
                                   style="padding: 3px 8px; margin: 2px;"
                                   title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div><!--/.row-->


<!-- Modal -->
<div class="modal fade" id="modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

        <div class="modal-header">
            <h4 class="modal-title" id="judul"></h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
            <div id="tampil_data"></div>  
        </div>
  
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
        </div>

        </div>
    </div>
</div>

<script>
    // Tambah Mahasiswa Manual
    $('#tombol_tambah').on('click',function(){
        $.ajax({
            url: 'apps/mahasiswa/tambah.php',
            method: 'post',
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='Tambah Mahasiswa Manual';
            }
        });
        $('#modal').modal('show');
    });
</script>

<script>
// Terima Mahasiswa → update status + langsung ke halaman setting user
$(document).on('click', '.tombol_terima', function(){
    var id_mahasiswa = $(this).attr("id_mahasiswa");
    var nama_mahasiswa = $(this).closest('tr').find('td:eq(2)').text();
    
    if(confirm('Yakin menerima mahasiswa "' + nama_mahasiswa + '"?\n\nAkan langsung dialihkan ke halaman setting username & password.')){
        $.ajax({
            url: 'apps/mahasiswa/terima.php',
            method: 'POST',
            data: {id_mahasiswa: id_mahasiswa},
            success: function(response){
                var res = response.trim();
                console.log('Response dari terima.php:', res);
                
                if(res === 'berhasil'){
                    // Langsung redirect ke halaman setting user
                    window.location.href = 'index.php?page=mahasiswa&action=setting_user&id_mahasiswa=' + id_mahasiswa;
                } else {
                    alert('Gagal menerima mahasiswa. Response: ' + res);
                }
            },
            error: function(xhr, status, error){
                alert('Error koneksi: ' + error);
                console.error(xhr.responseText);
            }
        });
    }
});
</script>

<script>
    // Tolak Mahasiswa
    $('.tombol_tolak').on('click',function(){
        var id_mahasiswa = $(this).attr("id_mahasiswa");
        if(confirm('Apakah Anda yakin menolak mahasiswa ini?')){
            $.ajax({
                url: 'apps/mahasiswa/tolak.php',
                method: 'post',
                data: {id_mahasiswa:id_mahasiswa},
                success:function(response){
                    if(response.trim() == 'berhasil'){
                        window.location.href = 'index.php?page=mahasiswa&tolak=berhasil';
                    } else {
                        window.location.href = 'index.php?page=mahasiswa&tolak=gagal';
                    }
                }
            });
        }
    });
</script>

<script>
    // Detail Mahasiswa
    $('.tombol_detail').on('click',function(){
        var id_mahasiswa = $(this).attr("id_mahasiswa");
        $.ajax({
            url: 'apps/mahasiswa/detail.php',
            method: 'post',
            data: {id_mahasiswa:id_mahasiswa},
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='Detail Mahasiswa';
            }
        });
        $('#modal').modal('show');
    });
</script>

<script>
    // Setting Mahasiswa
    $('.tombol_setting').on('click',function(){
        var kode_mahasiswa = $(this).attr("kode_mahasiswa");
        $.ajax({
            url: 'apps/mahasiswa/pengguna.php',
            method: 'post',
            data: {kode_mahasiswa:kode_mahasiswa},
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='Setting Mahasiswa';
            }
        });
        $('#modal').modal('show');
    });
</script>

<script>
    // Edit Mahasiswa
    $('.tombol_edit').on('click',function(){
        var id_mahasiswa = $(this).attr("id_mahasiswa");
        $.ajax({
            url: 'apps/mahasiswa/edit.php',
            method: 'post',
            data: {id_mahasiswa:id_mahasiswa},
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='Edit Mahasiswa';
            }
        });
        $('#modal').modal('show');
    });
</script>

<script>
   // Hapus Mahasiswa
   $('.btn-hapus-mahasiswa').on('click',function(){
        konfirmasi=confirm("Konfirmasi Sebelum Menghapus Mahasiswa?")
        if (konfirmasi){
            return true;
        }else {
            return false;
        }
    });
</script>