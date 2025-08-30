<?= $this->extend('layout') ?>

<?= $this->section('content');
    $ses = session();
	$role = strtoupper($ses->get("role"));
    $alert = $ses->getFlashdata('alert');
    $msg = $ses->getFlashdata('msg');
?>

<div class="container-fluid">
    <div class = "row mt-2">
        <h5>Data Maintenance Kendaraan</h5>
        <hr>
        <?php if ($alert && $msg) { ?>
            <div class="alert alert-<?= $alert; ?> alert-dismissible fade show" role="alert">
                <strong><?= $msg; ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } ?>
        <div class = "table-responsive">
            <table class="table table-bordered" id="tableData" style="width:100%; font-size: small;">
                <thead>
                    <tr class="table-secondary" style="text-align: center;">
                        <th><p style="text-align: center; margin-bottom: 0.5rem;">No</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.5rem;">No Polisi</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.5rem;">Jenis Kendaraan</p></th>
                        <th style="width: 90px;"><p style="text-align: center; margin-bottom: 0.5rem;">Jam Masuk</p></th>
                        <th style="width: 90px;"><p style="text-align: center; margin-bottom: 0.5rem;">Jam Cek</p></th>
                        <th style="width: 60px;"><p style="text-align: center; margin-bottom: 0.5rem;">Durasi Antri</p></th>
                        <th style="width: 90px;"><p style="text-align: center; margin-bottom: 0.5rem;">Jam Mulai</p></th>
                        <th style="width: 60px;"><p style="text-align: center; margin-bottom: 0.5rem;">Delay Start</p></th>
                        <th style="width: 90px;"><p style="text-align: center; margin-bottom: 0.5rem;">Jam Selesai</p></th>
                        <th style="width: 60px;"><p style="text-align: center; margin-bottom: 0.5rem;">Durasi Perbaikan</p></th>
                        <th style="width: 90px;"><p style="text-align: center; margin-bottom: 0.5rem;">Jam Keluar</p></th>
                        <th style="width: 60px;"><p style="text-align: center; margin-bottom: 0.5rem;">Delay Out</p></th>
                        <th style="width: 60px;"><p style="text-align: center; margin-bottom: 0.5rem;">Durasi Total</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.5rem;">Status</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.5rem;">Aksi</p></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! $dtaBengkel) { ?>
                        <tr>
                            <td colspan="15" align="center">Data Masih Kosong</td>
                        </tr>
                    <?php } else {
                        $db = \Config\Database::connect();
                        $no=1;
                        Foreach($dtaBengkel as $row){
                            
                            //$sql = "SELECT * FROM dbo.INV_Vehicle WHERE szCarId = '$row->idKendaraan' ";
                            $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_VehicleFind] @carId = '$row->idKendaraan' ";
                            $q = $db->query($sql);
                            foreach ($q->getResult() as $row1) {
                                $jenis = $row1->szType;
                                $noPol = $row1->szNopol;
                            }
                            $jamMasuk = date("d M Y  H:i:s", strtotime($row->datang));
                            $jamCheckIn = '-';
                            $wCin = '-';
                            if ($row->checkIn != '1900-01-01 00:00:00.000') {
                                $jamCheckIn = date("d M Y  H:i:s", strtotime($row->checkIn));
                                $selisih = strtotime($row->checkIn) - strtotime($row->datang);
                                if ($selisih < 360000){
                                    $jam = floor($selisih / 3600);
                                    $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                    $wCin = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                } else {
                                    $wCin = '-';
                                }
                            }
                            $jamMulai = '-';
                            $wCek = '-';
                            if ($row->start != '1900-01-01 00:00:00.000') {
                                $jamMulai = date("d M Y  H:i:s", strtotime($row->start));
                                $selisih = strtotime($row->start) - strtotime($row->checkIn);
                                if ($selisih < 360000){
                                    $jam = floor($selisih / 3600);
                                    $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                    $wCek = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                } else {
                                    $wCek = '-';
                                }
                            }
                            $jamSelesai = '-';
                            $wPerbaikan = '-';
                            if ($row->finish != '1900-01-01 00:00:00.000') {
                                $jamSelesai = date("d M Y  H:i:s", strtotime($row->finish));
                                $selisih = strtotime($row->finish) - strtotime($row->start);
                                if ($selisih < 360000){
                                    $jam = floor($selisih / 3600);
                                    $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                    $wPerbaikan = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                } else {
                                    $wPerbaikan = '-';
                                }
                            }
                            $jamKeluar = '-';
                            $wOut = '-';
                            $wTotal = '-';
                            if ($row->checkOut != '1900-01-01 00:00:00.000') {
                                $jamKeluar = date("d M Y  H:i:s", strtotime($row->checkOut));
                                $selisih = strtotime($row->checkOut) - strtotime($row->finish);
                                if ($selisih < 360000){
                                    $jam = floor($selisih / 3600);
                                    $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                    $wOut = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                } else {
                                    $wOut = '-';
                                }

                                $selisih = strtotime($row->checkOut) - strtotime($row->datang);
                                $jam = floor($selisih / 3600);
                                $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                $wTotal = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                            }

                            $sql = "SELECT * FROM dbo.GTE_Status WHERE id = '$row->idTujuan' ";
                            $q = $db->query($sql);
                            foreach ($q->getResult() as $row1) {
                                $st = $row1->keterangan;
                            }

                            // cek detail perbaikan
                            $q = $db->table('GTE_LogPerbaikan')
                                    ->select('perbaikan')
                                    ->where('idAntrian', $row->idAntrian)
                                    ->get()->getRow();
                            $perb = $q ? $q->perbaikan : '';
                    ?>
                        <tr>
                            <td><?= $no++;?></td>
                            <td align="center"><?= $noPol;?></td>
                            <td><?= $jenis;?></td>
                            <td align="center"><?= $jamMasuk;?></td>
                            <td align="center"><?= $jamCheckIn;?></td>
                            <td align="center"><?= $wCin;?></td>
                            <td align="center"><?= $jamMulai;?></td>
                            <td align="center"><?= $wCek;?></td>
                            <td align="center"><?= $jamSelesai;?></td>
                            <td align="center"><?= $wPerbaikan;?></td>
                            <td align="center"><?= $jamKeluar;?></td>
                            <td align="center"><?= $wOut;?></td>
                            <td align="center"><?= $wTotal;?></td>
                            <td align="center"><?= $st;?><br><?= $perb; ?></td>
                            <td align="center">
                                <?php if($row->idTujuan >= 14 || $row->idTujuan == 9 || $row->idTujuan == 10 || $row->idTujuan == 11){ //bengkel ?>
                                    <button class="btn btn-outline-info btn-sm btnDetail" data-id="<?= $row->idAntrian;?>">
                                        <span class="fa-solid fa-magnifying-glass " title="Detail" ></span>
                                    </button>
                                <?php } 
                                    switch ($row->idTujuan) {
                                        case 12: // Bengkel Check In
                                            if ($role == 'BENGKEL') { ?>
                                                <button class="btn btn-outline-success btn-sm btnCheckIn" data-id="<?= $row->idAntrian;?>">
                                                    <span class="fa-solid fa-check " title="Check In" ></span>
                                                </button>
                                            <?php }
                                            break;
                                        case 14: // Bengkel Mulai
                                            if ($role == 'BENGKEL') { ?>
                                                <button class="btn btn-outline-warning btn-sm btnMulai" data-id="<?= $row->idAntrian;?>">
                                                    <span class="fa-solid fa-play " title="Mulai" ></span>
                                                </button>
                                            <?php }
                                            break;
                                        case 15: // Bengkel Selesai
                                            if ($role == 'BENGKEL') { ?>
                                                <button class="btn btn-outline-primary btn-sm btnSelesai" data-id="<?= $row->idAntrian;?>">
                                                    <span class="fa-solid fa-check " title="Selesai" ></span>
                                                </button>
                                            <?php }
                                            break;
                                        case 9:
                                        case 10:
                                        case 11:
                                        case 16: // Bengkel Selesai
                                            if ($role == 'BENGKEL') { ?>
                                                <button class="btn btn-outline-success btn-sm btnUpdate" data-id="<?= $row->idAntrian;?>">
                                                    <span class="fa-solid fa-file-pen " title="Update No BKB" ></span>
                                                </button>
                                            <?php }
                                            break;
                                    } ?>
                            </td>
                        </tr>  
                    <?php }
                        } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDetailLabel">Detail Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Detail content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalCheck" tabindex="-1" role="dialog" aria-labelledby="modalCheckLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCheckLabel">Check In Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Check In content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalStart" tabindex="-1" role="dialog" aria-labelledby="modalCheckLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalStartLabel">Mulai Perbaikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Check In content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalFinish" tabindex="-1" role="dialog" aria-labelledby="modalCheckLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFinishLabel">Selesai Perbaikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Check In content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalUpdate" tabindex="-1" role="dialog" aria-labelledby="modalCheckLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUpdateLabel">Selesai Perbaikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Check In content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#tableData').DataTable({
            "order": [[ 0, "asc" ]],
            autoWidth: false,
        });
        $('.btnDetail').on('click', function() {
            var idAntrian = $(this).data('id');
            $.ajax({
                url: '<?= base_url('bengkelDetail'); ?>',
                type: 'POST',
                data: {idAntrian: idAntrian},
                success: function(response) {
                    $('#modalDetail .modal-body').html(response);
                    $('#modalDetail').modal('show');
                }
            });
        });
        $('.btnCheckIn').on('click', function() {
            var idAntrian = $(this).data('id');
            $.ajax({
                url: '<?= base_url('v_BengkelCheckIn'); ?>',
                type: 'POST',
                data: {idAntrian: idAntrian},
                success: function(response) {
                    $('#modalCheck .modal-body').html(response);
                    $('#modalCheck').modal('show');
                }
            });
        });
        $('.btnMulai').on('click', function() {
            var idAntrian = $(this).data('id');
            $.ajax({
                url: '<?= base_url('v_BengkelMulai'); ?>',
                type: 'POST',
                data: {idAntrian: idAntrian},
                success: function(response) {
                    $('#modalStart .modal-body').html(response);
                    $('#modalStart').modal('show');
                }
            });
        });
        $('.btnSelesai').on('click', function() {
            var idAntrian = $(this).data('id');
            $.ajax({
                url: '<?= base_url('v_BengkelSelesai'); ?>',
                type: 'POST',
                data: {idAntrian: idAntrian},
                success: function(response) {
                    $('#modalFinish .modal-body').html(response);
                    $('#modalFinish').modal('show');
                }
            });
        });
        $('.btnUpdate').on('click', function() {
            var idAntrian = $(this).data('id');
            $.ajax({
                url: '<?= base_url('v_BengkelUpdate'); ?>',
                type: 'POST',
                data: {idAntrian: idAntrian},
                success: function(response) {
                    $('#modalUpdate .modal-body').html(response);
                    $('#modalUpdate').modal('show');
                }
            });
        });
    });
</script>

<?= $this->endSection() ?>