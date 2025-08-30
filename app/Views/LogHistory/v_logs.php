<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <a href="<?= base_url('posAntrian');?>" class="btn btn-outline-success" >
    <span class="fa-solid fa-reply " title="Check In" ></span> Antrian</a>
    <a href="<?= base_url($route);?>" class="btn btn-outline-success" >
    <span class="fa-solid fa-share " title="Check In" ></span> Pos</a>
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="card-title">Data Kendaraan Pos <?= $pos ?></h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tabelData" style="width:100%">
                    <thead><tr>
                        <th><p align="center">No</p></th>
                        <th><p align="center">No Polisi</p></th>
                        <th><p align="center">Jenis Kendaraan</p></th>
                        <th><p align="center">Masuk</p></th>
                        <th><p align="center">Check In</p></th>
                        <th><p align="center">Mulai Bongkar / Muat</th>
                        <th><p align="center">Selesai Bongkar / Muat</p></th>
                        <th><p align="center">Check Out</p></th>
                        <th><p align="center">Keterangan</p></th>
                    </tr></thead>
                    <tbody>
                        <?php if (! $data) { ?>
                            <tr>
                                <td colspan="9" align="center">Data Masih Kosong</td>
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
                                    $noPol = $row1->szNopol;
                                }
                                $st = '-';
                                $sql = "SELECT * FROM dbo.GTE_Status WHERE id = '$row->idTujuan' ";
                                $q = $db->query($sql);
                                foreach ($q->getResult() as $row1) {
                                    $st = $row1->keterangan;
                                }
                                $jMasuk = date("d-m-Y H:i:s", strtotime($row->datang));
                                if ($row->checkIn == '1900-01-01 00:00:00.000'){
                                    $jCin = '-';
                                }else{
                                    $jCin = date("d-m-Y H:i:s", strtotime($row->checkIn));
                                }
                                if ($row->start == '1900-01-01 00:00:00.000'){
                                    $jStart = '-';
                                }else{
                                    $jStart = date("d-m-Y H:i:s", strtotime($row->start));
                                }
                                if ($row->finish == '1900-01-01 00:00:00.000'){
                                    $jFinish = '-';
                                }else{
                                    $jFinish = date("d-m-Y H:i:s", strtotime($row->finish));
                                }
                                if ($row->checkOut == '1900-01-01 00:00:00.000'){
                                    $jCout = '-';
                                }else{
                                    $jCout = date("d-m-Y H:i:s", strtotime($row->checkOut));
                                }
                                ?>
                                <tr>
                                    <td align="center"><?= $no++;?></td>
                                    <td align="center"><?= $noPol;?></td>
                                    <td><?= $jenis;?></td>
                                    <td align="center"><?= $jMasuk;?></td>
                                    <td align="center"><?= $jCin;?></td>
                                    <td align="center"><?= $jStart;?></td>
                                    <td align="center"><?= $jFinish;?></td>
                                    <td align="center"><?= $jCout;?></td>
                                    <td><?= $st;?></td>
                                    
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

<script type="text/javascript">
    $(document).ready(function(){
        $('#tabelData').DataTable({});
        
    });

</script>
<?= $this->endSection() ?>