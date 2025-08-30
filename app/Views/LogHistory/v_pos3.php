<?= $this->extend('layout') ?>

<?= $this->section('content');
    $ses = session();
	$role = $ses->get("role");

?>

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <?php if ($role == 'POS1' || $role == 'POS2'){ ?>
                <a href="<?= base_url('posAntrian');?>" class="btn btn-outline-success" >
                <span class="fa-solid fa-reply " title="Check In" ></span> Antrian</a>
                <a href="<?= base_url('logPos');?>" class="btn btn-outline-success" >
                <span class="fa-solid fa-table-list " title="Check In" ></span> Log Pos</a>
            <?php } else{ ?>
                <a href="<?= base_url('dashboard');?>" class="btn btn-outline-success" >
                <span class="fa-solid fa-chart-pie " title="Check In" ></span> Dashboard</a>
            <?php } ?>
        </div>
    </div>
    <hr>
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="card-title">Data Kendaraan POS 3 & Bengkel</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped" id="tabelData" style="width:100%; font-size: small;">
                    <thead><tr>
                        <th>No</th>
                        <th>No Polisi</th>
                        <th>Jenis Kendaraan</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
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
                                $jam = date("d M Y  H:i:s", strtotime($row->tanggalLog));
                                ?>
                                <tr>
                                    <td align="center"><?= $no++;?></td>
                                    <td align="center"><?= $row->noPolisi;?></td>
                                    <td><?= $jenis;?></td>
                                    <td align="center"><?= $jam;?></td>
                                    <td><?= $st;?></td>
                                    <td><?= $row->keterangan;?></td>
                                    <td align="center">
                                        <?php if($row->idStatus == 12){ //bengkel ?>
                                            
                                        <?php } else { 
                                            if ($role == 'POS1' || $role == 'POS2') {?>
                                                <a href="#" class="btn btn-outline-info btnEdit" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-status="<?php echo $st;?>" >
                                                <span class="fa-solid fa-share " title="Detail" ></span></a>
                                        <?php } } ?>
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
<form action="LogHistory/keluar" method="post">
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ganti Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">No Polisi</label>
                    <input type="text" name="noPolisi" class="form-control noPolisi" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Status Awal</label>
                    <input type="text" name="st" class="form-control st" readonly="">
                </div>
                <div class="form-group">
                    <label>Tujuan Baru</label>
                    <select class="form-select" name="tujuan" id="tujuan" required>
                        <option value="">-- Pilih Tujuan --</option>
                        <option value="1">Parkir Antri Pos 1</option>
                        <option value="2">Parkir Antri Pos 2</option>
                        <option value="3">Kirim ke Customer</option>
                        <option value="4">Kembali ke Pabrik</option>
                        
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Keterangan</label>
                    <input type="text" name="ket" id="ket" class="form-control">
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
        $('#tabelData').DataTable({});
        $('.btnEdit').on('click',function(){
            const id = $(this).data('id');
            const noPol = $(this).data('name');
            const st = $(this).data('status');
            // Set data to Form Edit
            $('.id').val(id);
            $('.noPolisi').val(noPol);
            $('.st').val(st);
            // Call Modal Edit
            $('#modalEdit').modal('show');
        });
        
    });

</script>
<?= $this->endSection() ?>