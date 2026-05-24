<?php 
  if ($_SESSION["level"]!='Admin' and $_SESSION["level"]!='admin'){
    echo"<br><div class='alert alert-danger'>Tidak memiliki Hak Akses</div>";
    exit;
  }
?>

<style>
    .admin-header {
        background: linear-gradient(135deg, rgba(107, 47, 255, 0.2), rgba(67, 24, 255, 0.2));
        backdrop-filter: blur(10px);
        border: 1px solid rgba(107, 47, 255, 0.3);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .admin-title {
        font-size: 28px;
        font-weight: 700;
        color: #fff;
        margin: 0;
        text-shadow: 0 2px 10px rgba(107, 47, 255, 0.5);
    }

    .table-container {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(107, 47, 255, 0.2);
        border-radius: 15px;
        padding: 25px;
        overflow-x: auto;
    }

    .table-modern {
        width: 100%;
        margin-top: 20px;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .table-modern thead th {
        background: linear-gradient(135deg, #6B2FFF, #4318FF);
        color: #fff;
        font-weight: 600;
        padding: 15px;
        text-align: left;
        border: none;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-modern thead th:first-child {
        border-radius: 10px 0 0 10px;
    }

    .table-modern thead th:last-child {
        border-radius: 0 10px 10px 0;
    }

    .table-modern tbody tr {
        background: rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
    }

    .table-modern tbody tr:hover {
        background: rgba(107, 47, 255, 0.2);
        transform: scale(1.02);
        box-shadow: 0 5px 20px rgba(107, 47, 255, 0.3);
    }

    .table-modern tbody td {
        padding: 18px 15px;
        color: #e0e0e0;
        border: none;
        font-size: 14px;
    }

    .table-modern tbody tr td:first-child {
        border-radius: 10px 0 0 10px;
    }

    .table-modern tbody tr td:last-child {
        border-radius: 0 10px 10px 0;
    }

    .btn-action-group {
        display: flex;
        gap: 8px;
    }

    .modal-content {
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        border: 1px solid rgba(107, 47, 255, 0.3);
        border-radius: 20px;
        color: #fff;
    }

    .modal-header {
        background: linear-gradient(135deg, rgba(107, 47, 255, 0.3), rgba(67, 24, 255, 0.3));
        border-bottom: 1px solid rgba(107, 47, 255, 0.3);
        border-radius: 20px 20px 0 0;
        padding: 20px 25px;
    }

    .modal-title {
        font-weight: 700;
        color: #fff;
        text-shadow: 0 2px 10px rgba(107, 47, 255, 0.5);
    }

    .modal-body {
        padding: 30px 25px;
    }

    .modal-footer {
        border-top: 1px solid rgba(107, 47, 255, 0.3);
        padding: 20px 25px;
    }

    .close {
        color: #fff;
        opacity: 0.8;
        text-shadow: none;
    }

    .close:hover {
        color: #ff416c;
        opacity: 1;
    }
</style>

<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda">
                <em class="fa fa-home"></em>
            </a></li>
        <li class="active">Administrator</li>
    </ol>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="admin-header">
            <h2 class="admin-title">
                <i class="fa fa-user-circle"></i> Data Administrator
            </h2>
        </div>

        <div class="table-container">
            <?php
                if (isset($_GET['add'])) {
                    if ($_GET['add']=='berhasil'){
                        echo"<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Administrator Telah Disimpan</div>";
                    }else if ($_GET['add']=='gagal'){
                        echo"<div class='alert alert-danger'><i class='fa fa-times-circle'></i> <strong>Gagal!</strong> Administrator Gagal Disimpan</div>";
                    }    
                }

                if (isset($_GET['edit'])) {
                    if ($_GET['edit']=='berhasil'){
                        echo"<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Administrator Telah Diupdate</div>";
                    }else if ($_GET['edit']=='gagal'){
                        echo"<div class='alert alert-danger'><i class='fa fa-times-circle'></i> <strong>Gagal!</strong> Administrator Gagal Diupdate</div>";
                    }    
                }

                if (isset($_GET['pengguna'])) {
                    if ($_GET['pengguna']=='berhasil'){
                        echo"<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Administrator Berhasil Diatur</div>";
                    }else if ($_GET['pengguna']=='gagal'){
                        echo"<div class='alert alert-danger'><i class='fa fa-times-circle'></i> <strong>Gagal!</strong> Administrator Gagal</div>";
                    }    
                }

                if (isset($_GET['hapus'])) {
                    if ($_GET['hapus']=='berhasil'){
                        echo"<div class='alert alert-success'><i class='fa fa-check-circle'></i> <strong>Berhasil!</strong> Administrator Telah Dihapus</div>";
                    }else if ($_GET['hapus']=='gagal'){
                        echo"<div class='alert alert-danger'><i class='fa fa-times-circle'></i> <strong>Gagal!</strong> Administrator Gagal Dihapus</div>";
                    }    
                }
            ?>

            <div class="form-group">
                <button type="button" class="btn btn-success" id="tombol_tambah">
                    <i class="fa fa-plus"></i> Tambah Administrator
                </button>
            </div>

            <table class="table table-modern" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                    include 'config/database.php';
                    $sql="select * from tbl_admin";
                    $hasil=mysqli_query($kon,$sql);
                    $no=0;
                    while ($data = mysqli_fetch_array($hasil)):
                    $no++;
                ?>
                <tr>
                    <td><?php echo $no; ?></td>
                    <td><?php echo $data['nip']; ?></td>
                    <td><?php echo $data['nama']; ?></td>
                    <td><?php echo $data['email']; ?></td>
                    <td>
                        <div class="btn-action-group">
                            <button kode_admin="<?php echo $data['kode_admin'];?>" class="tombol_setting_pengguna btn btn-primary btn-circle" title="Setting Pengguna">
                                <i class="fa fa-user"></i>
                            </button>
                            <button id_admin="<?php echo $data['id_admin'];?>" class="tombol_edit btn btn-warning btn-circle" title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>
                            <a href="apps/admin/hapus.php?id_admin=<?php echo $data['id_admin']; ?>&kode_admin=<?php echo $data['kode_admin']; ?>" class="btn-hapus-admin btn btn-danger btn-circle" title="Hapus">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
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
    $('#tombol_tambah').on('click',function(){
        $.ajax({
            url: 'apps/admin/tambah.php',
            method: 'post',
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='<i class="fa fa-plus-circle"></i> Tambah Administrator';
            }
        });
        $('#modal').modal('show');
    });

    $('.tombol_setting_pengguna').on('click',function(){
        var kode_admin = $(this).attr("kode_admin");
        $.ajax({
            url: 'apps/admin/pengguna.php',
            method: 'post',
            data: {kode_admin:kode_admin},
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='<i class="fa fa-user-circle"></i> Setting Pengguna';
            }
        });
        $('#modal').modal('show');
    });

    $('.tombol_edit').on('click',function(){
        var id_admin = $(this).attr("id_admin");
        $.ajax({
            url: 'apps/admin/edit.php',
            method: 'post',
            data: {id_admin:id_admin},
            success:function(data){
                $('#tampil_data').html(data);  
                document.getElementById("judul").innerHTML='<i class="fa fa-edit"></i> Edit Administator';
            }
        });
        $('#modal').modal('show');
    });

    $('.btn-hapus-admin').on('click',function(){
        konfirmasi=confirm("❌ Konfirmasi Sebelum Menghapus Administrator?")
        if (konfirmasi){
            return true;
        }else {
            return false;
        }
    });
</script>