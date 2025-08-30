<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <span class="fa-solid fa-plus " title="Detail" ></span> Tambah</button>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col">
            <!--
            <button class="btn btn-outline-info btn-small" data-bs-toggle="modal" data-bs-target = "#modalTambah" >
            <i class="fa-solid fa-circle-plus" title="Tambah" ></i> Antrian</button>
            -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title">Data Kendaraan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tabelData" style="width:100%">
                            <thead><tr>
                                <th><p align="center">No</p></th>
                                <th><p align="center">No Polisi</p></th>
                                <th><p align="center">Tipe Kendaraan</p></th>
                                <th><p align="center">Segmentasi</p></th>
                                <th><p align="center">Perusahaan</p></th>
                                <th><p align="center">Aksi</p></th>
                            </tr></thead>
                            <tbody>
                                <?php if (! $dataKendaraan) { ?>
                                    <tr>
                                        <td colspan="4" align="center">Data Masih Kosong</td>
                                    </tr>
                                <?php } else {
                                    $db = \Config\Database::connect();
                                    $no=1;
                                    Foreach($dataKendaraan as $row){
                                        
                                        ?>
                                        <tr>
                                            <td align="center" ><?= $no++;?></td>
                                            <td align="center" ><?= $row->szNopol;?></td>
                                            <td align="center" ><?= $row->szType; ?></td>
                                            <td align="center" ><?= $row->segmen; ?></td>
                                            <td align="center" ><?= $row->carierName; ?></td>
                                            <td align="center">
                                                <button class="btn btn-outline-primary" data-id="<?php echo $row->szNopol;?>" data-bs-toggle="modal" data-bs-target="#modalDetail">
                                                <span class="fa-solid fa-magnifying-glass " title="Detail" ></span> Detail</button>
                                            </td>
                                        </tr>
                                    <?php }
                                    }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

</div>
<!-- Modal -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Detail Kendaraan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="modal-data"></div>                            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>
<form action="simpanKendaraan" method="post">
<div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Kendaraan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="modal-data"></div>                            
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Simpan</button>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
        </div>
        </div>
    </div>
</div>
</form>
<script type="text/javascript">
    $(document).ready(function(){
        $('#modalDetail').on('show.bs.modal', function (e) {
            var idDetail = $(e.relatedTarget).data('id');
            /* fungsi AJAX untuk melakukan fetch data */
            //console.log (idDetail);
            $.ajax({
                url : "<?php echo base_url('detailKendaraan'); ?>",
                data: {noPolisi:idDetail},
                method: "POST",
                success : function(data){
                $('.modal-data').html(data);
                /* menampilkan data dalam bentuk dokumen HTML */
                }
            });
        });
        $('#modalTambah').on('show.bs.modal', function (e) {
            //console.log (idDetail);
            $.ajax({
                url : "<?php echo base_url('tambahKendaraan'); ?>",
                method: "POST",
                success : function(data){
                $('.modal-data').html(data);
                /* menampilkan data dalam bentuk dokumen HTML */
                }
            });
        });
        $('#tabelData').DataTable();
    });

</script>
<?= $this->endSection() ?>