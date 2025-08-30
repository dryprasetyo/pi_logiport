<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<?php 
    $ses = session();
	$role = $ses->get("role");
?>
<div class="container-fluid">
    <div class="row">
        <div class="col">
            <?php if ($role == 'POS1' || $role == 'POS2'){ ?>
                <a href="<?= base_url('posAntrian');?>" class="btn btn-outline-success" >
                <span class="fa-solid fa-reply " title="Check In" ></span> Antrian</a>
                <a href="<?= base_url('pos3');?>" class="btn btn-outline-success" >
                <span class="fa-solid fa-reply " title="Check In" ></span> Pos 3</a>
                <a href="<?= base_url('logPos');?>" class="btn btn-outline-success" >
                <span class="fa-solid fa-table-list " title="Check In" ></span> Log Pos</a>
            <?php } else{ ?>
                <a href="<?= base_url('dashboard');?>" class="btn btn-outline-success" >
                <span class="fa-solid fa-chart-pie " title="Check In" ></span> Dashboard</a>
            <?php } ?>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-6">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="card-title">Antrian Pos <?= $pos ?></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="tabel1" style="width:100%; font-size: small;">
                        <thead><tr>
                            <th><p align="center">No</p></th>
                            <th><p align="center">No Polisi</p></th>
                            <th><p align="center">Tipe Kendaraan</p></th>
                            <th><p align="center">Jam</p></th>
                            <th><p align="center">Keterangan</p></th>
                            <th><p align="center">Aksi</p></th>
                        </tr></thead>
                        <tbody>
                            <?php if (! $data) { ?>
                                <tr>
                                    <td colspan="6" align="center">Data Masih Kosong</td>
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
                                        <td>
                                            <?php 
                                                if ($role == 'POS1' || $role == 'POS2'){
                                                if ($row->idStatus == '1' || $row->idStatus == '2'){ 
                                                    if ($jenis == 'PENUMPANG'){ ?>
                                                        <a href="#" class="btn btn-outline-success btn-sm btnOut2" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?php echo $row->keterangan;?>"  >
                                                        <span class="fa-solid fa-share " title="Check In" ></span> Keluar</a>
                                                    <?php }else{ ?>
                                                        <a href="#" class="btn btn-outline-info btn-sm btnIn" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?= $row->keterangan; ?>">
                                                        <span class="fa-solid fa-share " title="Check In" ></span> Check In</a>
                                            <?php }}else{?>
                                                <a href="#" class="btn btn-outline-success btn-sm btnOut" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?= $row->keterangan; ?>">
                                                <span class="fa-solid fa-truck-fast " title="Check Out" ></span> Check Out</a>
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
        <div class="col-6">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="card-title">Checker Pos <?= $pos ?></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="tab" style="width:100%; font-size: small;">
                        <thead><tr>
                            <th><p align="center">No</p></th>
                            <th><p align="center">No Polisi</p></th>
                            <th><p align="center">Tipe Kendaraan</p></th>
                            <th><p align="center">Jam</p></th>
                            <th><p align="center">Keterangan</p></th>
                        </tr></thead>
                        <tbody>
                            <?php if (! $check) { ?>
                                <tr>
                                    <td colspan="5" align="center">Data Masih Kosong</td>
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
                                    $jam = date("H:i:s", strtotime($row->tanggalLog));
                                    ?>
                                    <tr>
                                        <td align="center"><?= $no++;?></td>
                                        <td align="center"><?= $row->noPolisi;?></td>
                                        <td><?= $jenis;?></td>
                                        <td align="center"><?= $jam;?></td>
                                        <td align="center"><?= $st;?><br><?= $row->keterangan;?></td>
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
<form action="LogHistory/check_in" method="post">
    <div class="modal fade" id="modalIn" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Check In Pos</h5>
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
<form action="LogHistory/check_out" method="post">
    <div class="modal fade" id="modalOut" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Check Out Pos</h5>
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
                    <label>Tujuan</label>
                    <select class="form-select" name="tujuan" id="tujuan" required>
                        <option value="">-- Pilih Tujuan --</option>
                        <option value="1">Kirim ke Customer</option>
                        <option value="2">Kembali ke Pabrik</option>
                        <option value="3">Pos 2 (Muat Barang)</option>
                        <option value="4">Pos 3 (Bengkel)</option>
                        <option value="5">Parkir</option>
                    </select>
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
<form action="LogHistory/tkeluar" method="post">
    <div class="modal fade" id="modalOut2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Keluar Pos 1</h5>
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
        
        $('.btnIn').on('click',function(){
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
            $('#modalIn').modal('show');
        });
		$('.btnOut').on('click',function(){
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
            $('#modalOut').modal('show');
        });
        $('.btnOut2').on('click',function(){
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
            $('#modalOut2').modal('show');
        });
        
    });

</script>
<?= $this->endSection() ?>