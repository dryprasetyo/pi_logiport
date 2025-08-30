<?= $this->extend('layout') ?>

<?= $this->section('content'); 
    $ses = session();
    $role = $ses->get("role");
?>

<div class="container-fluid">
    <div class="row">
        <div class="col mb-3">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title">Antrian Bongkar / Muat Pos <?= $pos ?></h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tabelData" style="width:100%; font-size: small; ">
                            <thead><tr>
                                <th><p align="center">No</p></th>
                                <th><p align="center">No Polisi</p></th>
                                <th><p align="center">Jenis Kendaraan</p></th>
                                <th><p align="center">Jam</p></th>
                                <th><p align="center">Keterangan</p></th>
                                <th><p align="center">Aksi</p></th>
                            </tr></thead>
                            <tbody>
                                <?php if (! $data) { ?>
                                    <tr>
                                        <td colspan="7" align="center">Data Masih Kosong</td>
                                    </tr>
                                <?php } else {
                                    $db = \Config\Database::connect();
                                    
                                    $no=1;
                                    Foreach($data as $row){
                                        //$sql = "SELECT * FROM dbo.INV_Vehicle WHERE szCarId = '$row->idKendaraan' ";
                                        $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_VehicleFind] @carId = '$row->idKendaraan' ";
                                        $q = $db->query($sql);
                                        foreach ($q->getResult() as $row1) {
                                            $jenis = $row1->szType;
                                        }
                                        $sql = "SELECT * FROM dbo.GTE_Status WHERE id = '$row->idStatus' ";
                                        $q = $db->query($sql);
                                        foreach ($q->getResult() as $row1) {
                                            $st = $row1->keterangan;
                                        }
                                        $jam = date("d-m-Y H:i:s", strtotime($row->tanggalLog));
                                        ?>
                                        <tr>
                                            <td align="center"><?= $no++;?></td>
                                            <td align="center"><?= $row->noPolisi;?></td>
                                            <td><?= $jenis;?></td>
                                            <td align="center"><?= $jam;?></td>
                                            
                                            <td><?= $st;?><br><?= $row->keterangan;?></td>
                                            <td align="center">
                                                <?php if ($jenis != 'PENUMPANG') { 
                                                    if ($role == 'CHECKER1' || $role == 'CHECKER2') { ?>
                                                    <a href="#" class="btn btn-outline-info btnScheck" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?php echo $row->keterangan;?>">
                                                    <span class="fa-solid fa-play " title="Mulai" ></span></a>
                                                <?php }} ?>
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
        <div class="col">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title">Proses Bongkar / Muat Pos <?= $pos ?></h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tab" style="width:100%; font-size: small">
                            <thead><tr>
                                <th><p align="center">No</p></th>
                                <th><p align="center">No Polisi</p></th>
                                <th><p align="center">Tipe Kendaraan</p></th>
                                <th><p align="center">Jam</p></th>
                                
                                <th><p align="center">Keterangan</p></th>
                                <th><p align="center">Aksi</p></th>
                            </tr></thead>
                            <tbody>
                                <?php if (! $check) { ?>
                                    <tr>
                                        <td colspan="7" align="center">Data Masih Kosong</td>
                                    </tr>
                                <?php } else {
                                    $db = \Config\Database::connect();
                                    $no=1;
                                    Foreach($check as $row){
                                        //$sql = "SELECT * FROM dbo.INV_Vehicle WHERE szCarId = '$row->idKendaraan' ";
                                        $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_VehicleFind] @carId = '$row->idKendaraan' ";
                                        $q = $db->query($sql);
                                        foreach ($q->getResult() as $row1) {
                                            $jenis = $row1->szType;
                                        }
                                        $sql = "SELECT * FROM dbo.GTE_Status WHERE id = '$row->idStatus' ";
                                        $q = $db->query($sql);
                                        foreach ($q->getResult() as $row1) {
                                            $st = $row1->keterangan;
                                        }
                                        $jam = date("d-m-Y H:i:s", strtotime($row->tanggalLog));
                                        ?>
                                        <tr>
                                            <td align="center"><?= $no++;?></td>
                                            <td align="center"><?= $row->noPolisi;?></td>
                                            <td><?= $jenis;?></td>
                                            <td align="center"><?= $jam;?></td>
                                            
                                            <td ><?= $st;?><br><?= $row->keterangan;?></td>
                                            <td align="center">
                                                <?php if ($role == 'CHECKER1' || $role == 'CHECKER2') { ?>
                                                    <a href="#" class="btn btn-outline-info btnFcheck" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?php echo $row->keterangan;?>">
                                                    <span class="fa-solid fa-check " title="Mulai" ></span></a>
                                                <?php } ?>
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
<form action="LogHistory/scheck" method="post">
    <div class="modal fade" id="modalScheck" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Mulai Bongkar / Muat Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">No Polisi</label>
                    <input type="text" name="noPolisi" class="form-control noPolisi" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Jenis Kendaraan</label>
                    <input type="text" name="jenis" class="form-control jenis" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Status</label>
                    <input type="text" name="st" class="form-control st" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Keterangan</label>
                    <input type="text" name="ket" class="form-control ket" >
                </div>
            </div>
            <div class="modal-footer">
                <input type="hidden" name="id" class="id">
                <button type="button" class="btn btn-danger btn-small" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success btn-small">Simpan</button>
            </div>
            </div>
        </div>
    </div>
</form>
<form action="LogHistory/fcheck" method="post">
    <div class="modal fade" id="modalFcheck" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Selesai Bongkar / Muat Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">No Polisi</label>
                    <input type="text" name="noPolisi" class="form-control noPolisi" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Jenis Kendaraan</label>
                    <input type="text" name="jenis" class="form-control jenis" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Status</label>
                    <input type="text" name="st" class="form-control st" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Keterangan</label>
                    <input type="text" name="ket" class="form-control ket" >
                </div>
            </div>
            <div class="modal-footer">
                <input type="hidden" name="id" class="id">
                <button type="button" class="btn btn-danger btn-small" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success btn-small">Simpan</button>
            </div>
            </div>
        </div>
    </div>
</form>
<script type="text/javascript">
    $(document).ready(function(){
		$('.btnScheck').on('click',function(){
            const id = $(this).data('id');
            const noPol = $(this).data('name');
            const st = $(this).data('status');
            const jenis = $(this).data('jenis');
            const ket = $(this).data('keterangan');
            // Set data to Form Edit
            $('.id').val(id);
            $('.noPolisi').val(noPol);
            $('.st').val(st);
            $('.jenis').val(jenis);
            $('.ket').val(ket);
            // Call Modal Edit
            $('#modalScheck').modal('show');
        });
        $('.btnFcheck').on('click',function(){
            const id = $(this).data('id');
            const noPol = $(this).data('name');
            const st = $(this).data('status');
            const jenis = $(this).data('jenis');
            const ket = $(this).data('keterangan');
            // Set data to Form Edit
            $('.id').val(id);
            $('.noPolisi').val(noPol);
            $('.st').val(st);
            $('.jenis').val(jenis);
            $('.ket').val(ket);
            // Call Modal Edit
            $('#modalFcheck').modal('show');
        });
        $('#tabelData').DataTable();
        $('#tab').DataTable();
    });

</script>
<?= $this->endSection() ?>