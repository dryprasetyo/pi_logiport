<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

    <div class="row">
        <div class="col-6 text-start">
            <div class="row">
                <div class="col">
                    <h6>Summary By Vehicle Type</h6>
                </div>
                
            </div>
            
            <div class="table-responsive">
                <table class="table table-sm table-bordered"  style="width:100%; font-size: x-small;">
                    <thead>
                        <tr class="table-secondary" style="text-align: center;">
                            <th rowspan="2" style="width: 35px;">No</th>
                            <th rowspan="2">Vehicle Type</th>
                            <th rowspan="2" style="width: 40px;">Total</th>
                            <th colspan="5">Average Duration</th>
                        </tr>
                        <tr class="table-secondary" style="text-align: center;">
                            <th style="width: 50px;">Antri</th>
                            <th style="width: 50px;">Delay In</th>
                            <th style="width: 55px;">Load/Unload</th>
                            <th style="width: 60px;">Delay Out</th>
                            <th style="width: 45px;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! $dash) { ?>
                                <tr>
                                    <td colspan="4" align="center">Data Masih Kosong</td>
                                </tr>
                            <?php } else {
                                $no=1;
                                $tVehicle = 0;
                                $tQueue = 0;
                                $tDelayIn = 0;
                                $tLoad = 0;
                                $tDelayOut = 0;
                                $tDurasi = 0;
                                Foreach($dash as $row){
                                    $jam = floor($row->durasiAntri / 3600);
                                    $menit = floor(($row->durasiAntri - ($jam * 3600)) / 60);
                                    $que = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                    $jam = floor($row->delayIn / 3600);
                                    $menit = floor(($row->delayIn - ($jam * 3600)) / 60);
                                    $cin = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                    $jam = floor($row->durasiLoad / 3600);
                                    $menit = floor(($row->durasiLoad - ($jam * 3600)) / 60);
                                    $load = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                    $jam = floor($row->delayOut / 3600);
                                    $menit = floor(($row->delayOut - ($jam * 3600)) / 60);
                                    $cout = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                    $jam = floor($row->durasi / 3600);
                                    $menit = floor(($row->durasi - ($jam * 3600)) / 60);
                                    $durasi = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                    
                                    $tVehicle += $row->jumlah;
                                    $tQueue += $row->durasiAntri;
                                    $tDelayIn += $row->delayIn;
                                    $tLoad += $row->durasiLoad;
                                    $tDelayOut += $row->delayOut;
                                    $tDurasi += $row->durasi;

                                    ?>
                                    <tr>
                                        <td align="center"><?= $no++;?></td>
                                        <td align="left"><a href="<?= base_url('detailType/' . $row->tipe);?>" target="_blank"><?= $row->tipe;?></a></td>
                                        <td align="right"><?= $row->jumlah;?></td>
                                        <td align="center"><?= $que; ?></td>
                                        <td align="center"><?= $cin; ?></td>
                                        <td align="center"><?= $load; ?></td>
                                        <td align="center"><?= $cout; ?></td>
                                        <td align="center"><?= $durasi;?></td>
                                    </tr>
                                <?php }
                                $tQueue = $tQueue / $no;
                                $tDelayIn = $tDelayIn / $no;
                                $tLoad = $tLoad / $no;
                                $tDelayOut = $tDelayOut / $no;
                                $tDurasi = $tDurasi / $no;

                                $jam = floor($tQueue / 3600);
                                $menit = floor(($tQueue - ($jam * 3600)) / 60);
                                $que = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                $jam = floor($tDelayIn / 3600);
                                $menit = floor(($tDelayIn - ($jam * 3600)) / 60);
                                $cin = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                $jam = floor($tLoad / 3600);
                                $menit = floor(($tLoad - ($jam * 3600)) / 60);
                                $load = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                $jam = floor($tDelayOut / 3600);
                                $menit = floor(($tDelayOut - ($jam * 3600)) / 60);
                                $cout = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                $jam = floor($tDurasi / 3600);
                                $menit = floor(($tDurasi - ($jam * 3600)) / 60);
                                $durasi = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                ?>
                                <tr class="table-secondary">
                                    <td align="center" colspan="2"><b>TOTAL</b></td>
                                    <td align="right"><b><?= $tVehicle;?></b></td>
                                    <td align="center"><b><?= $que; ?></b></td>
                                    <td align="center"><b><?= $cin; ?></b></td>
                                    <td align="center"><b><?= $load; ?></b></td>
                                    <td align="center"><b><?= $cout; ?></b></td>
                                    <td align="center"><b><?= $durasi;?></b></td>
                                </tr>
                            <?php
                            } ?>
                        
                    </tbody>
                </table>
            </div>
            
        </div>
        <div class="col-3">
            <center>
                <div id="chart1" style="height: 350px; width: 100%;"></div>
            </center>
        </div>
        <div class="col-3">
            <center>
                <div id="chart2" style="height: 350px; width: 100%;"></div>
            </center>
        </div>
        
        
    </div>
    <hr>
    <div class="row">
        <div class="col">
            <!--
            <a href="<?= base_url('pos1');?>" class="btn btn-outline-success btn-sm" >
            <span class="fa-solid fa-warehouse " title="Check In" ></span> Pos 1</a>
            <a href="<?= base_url('pos2');?>" class="btn btn-outline-success btn-sm" >
            <span class="fa-solid fa-warehouse " title="Check In" ></span> Pos 2</a>
            -->
            
            <a href="<?= base_url('dashBengkel');?>" class="btn btn-outline-secondary btn-sm" target="_blank" >
            <span class="fa-solid fa-warehouse " title="Check In" ></span> Bengkel</a>
            
            <a href="<?= base_url('lap');?>" class="btn btn-outline-primary btn-sm" target="_blank">
            <span class="fa-solid fa-table-list " title="Check In" ></span> Report By Police No</a>
            <a href="<?= base_url('lap2');?>" class="btn btn-outline-primary btn-sm" target="_blank">
            <span class="fa-solid fa-table-list " title="Check In" ></span> Report By Vehicle Type</a>
            <!--
            <a href="<?= base_url('truck');?>" class="btn btn-outline-secondary btn-sm" target="_blank">
            <span class="fa-solid fa-truck " title="Check In" ></span> Kendaraan</a>
            -->
        </div>
        
    </div>
    <div class="row mt-1">
        <div class="col">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h6 class="card-title">Data Log Kendaraan</h6>
                </div>
                <div class="card-body">
                    
                        <table class="table table-bordered table-striped" id="tabelData" style="width:100%; font-size: x-small;">
                            <thead><tr class="table-secondary" style="text-align: center;">
                                <th style="width: 30px;">No</th>
                                <th style="width: 80px;">Police No</th>
                                <th>Vehicle Type</th>
                                <th>Location</th>
                                <th style="width: 70px;">Antri</th>
                                <th style="width: 70px;">Masuk</th>
                                <th style="width: 30px; background-color: #ccbb00;">Durasi Antri</th>
                                <th style="width: 70px;">Start Load/Unload</th>
                                <th style="width: 30px; background-color: #e05a00;">Delay In</th>
                                <th style="width: 70px;">Finish Load/Unload</th>
                                <th style="width: 30px; background-color: #3b892f;">Load/Unload Duration</th>
                                <th style="width: 70px;">Keluar</th>
                                <th style="width: 30px; background-color: #e05a00;">Delay Out</th>
                                <th style="width: 30px; background-color: #4897ad;">Total Duration</th>
                                <th>Note</th>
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
                                        if ($row->lokasi == 1) {
                                            $lokasi = 'SH-KRT';
                                        } else {
                                            $lokasi = 'SH-GLN';
                                        }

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
                                        $ket = '-';
                                        $sql = "SELECT keterangan FROM dbo.GTE_LogHistory WHERE idKendaraan = '$row->idKendaraan' and 
                                                idStatus = '$row->idTujuan' and logStatus = 0 ";
                                        $q = $db->query($sql);
                                        foreach ($q->getResult() as $row1) {
                                            $ket = $row1->keterangan;
                                        }
                                        $jMasuk = date("d-m-Y H:i:s", strtotime($row->datang));
                                        if ($row->checkIn < '2020-01-01 00:00:00.000'){
                                            $jCin = '-';
                                            $wCin = '-';
                                        }else{
                                            $jCin = date("d-m-Y H:i:s", strtotime($row->checkIn));
                                            $selisih = strtotime($row->checkIn) - strtotime($row->datang);
                                            $jam = floor($selisih / 3600);
                                            $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                            $wCin = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                        }
                                        if ($row->start < '2020-01-01 00:00:00.000'){
                                            $jStart = '-';
                                            $wStart = '-';
                                        }else{
                                            $jStart = date("d-m-Y H:i:s", strtotime($row->start));
                                            $selisih = strtotime($row->start) - strtotime($row->checkIn);
                                            $jam = floor($selisih / 3600);
                                            $menit = floor(($selisih - ($jam * 3600)) / 60);
                                            $wStart = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                        }
                                        if ($row->finish < '2020-01-01 00:00:00.000'){
                                            $jFinish = '-';
                                            $wFinish = '-';
                                        }else{
                                            $jFinish = date("d-m-Y H:i:s", strtotime($row->finish));
                                            $selisih = strtotime($row->finish) - strtotime($row->start);
                                            $jam = floor($selisih / 3600);
                                            $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                            $wFinish = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                        }
                                        if ($row->checkOut < '2020-01-01 00:00:00.000'){
                                            $jCout = '-';
                                            $wOut = '-';
                                            $wAll = '-';
                                        }else{
                                            $jCout = date("d-m-Y H:i:s", strtotime($row->checkOut));
                                            $selisih = strtotime($row->checkOut) - strtotime($row->finish);
                                            $jam = floor($selisih / 3600);
                                            $menit = floor(($selisih - ($jam * 3600)) / 60);
                                            $wOut = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                            
                                            $selisih = strtotime($row->checkOut) - strtotime($row->datang);
                                            $jam = floor($selisih / 3600);
                                            $menit = floor(($selisih - ($jam * 3600)) / 60);
                                            $wAll = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                        }
                                        ?>
                                        <tr>
                                            <td align="center"><?= $no++;?></td>
                                            <td align="center"><?= $noPol;?></td>
                                            <td><?= $jenis;?></td>
                                            <td align="center"><?= $lokasi;?></td>
                                            <td align="center"><?= $jMasuk;?></td>
                                            <td align="center"><?= $jCin;?></td>
                                            <td align="center" style="font-weight: bold; background-color: #FFF9BD;"><?= $wCin; ?></td>
                                            <td align="center"><?= $jStart;?></td>
                                            <td align="center" style="font-weight: bold; background-color: #FFD6BA;"><?= $wStart; ?></td>
                                            <td align="center"><?= $jFinish;?></td>
                                            <td align="center" style="font-weight: bold; background-color: #A3DC9A;"><?= $wFinish; ?></td>
                                            <td align="center"><?= $jCout;?></td>
                                            <td align="center" style="font-weight: bold; background-color: #FFD6BA;"><?= $wOut; ?></td>
                                            <td align="center" style="font-weight: bold; background-color: #9ECAD6;"><?= $wAll; ?></td>
                                            <td><?= $ket;?></td>
                                            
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

<!-- Modal -->
<div class="modal fade" id="modalShow" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
<script type="text/javascript">
    $(document).ready(function(){
        $('#modalShow').on('show.bs.modal', function (e) {
            //console.log (idDetail);
            $.ajax({
                url : "<?php echo base_url('showAll'); ?>",
                method: "POST",
                success : function(data){
                $('.modal-data').html(data);
                /* menampilkan data dalam bentuk dokumen HTML */
                }
            });
        });
        $('#tabelData').DataTable({
            autoWidth: false,
        });
        var chart1 = new CanvasJS.Chart("chart1", {
            animationEnabled: true,
            title: {
                text: "SH-KRT (POS 1)"
            },
            legend:{
                horizontalAlign: "justify",
                verticalAlign: "bottom",
                fontSize: 12,
                cursor: "pointer",
                itemclick: function(e){
                    
                    var tipe = '';
                    var pos = 1;

                    switch (e.dataPoint.x){
                        case 'PARKIR ANTRI':
                            tipe = 1;
                            break;
                        case 'MASUK':
                            tipe = 2;
                            break;
                        case 'BONGKAR / MUAT':
                            tipe = 3;
                            break;
                        case 'SELESAI BONGKAR / MUAT':
                            tipe = 4;
                            break;
                    }

                    var url = "<?= base_url('detailProses/'); ?>" + pos + "/" + tipe;
                    window.open(url, '_blank');
                },
            },
            data: [{
                type: "pie",
                showInLegend: true,
                legendText: "{x} : {y}",
                toolTipContent: "{x}: <strong>{y}</strong>",
                indexLabel: " ({y})",
                indexLabelFontSize: 10,
                dataPoints: <?php echo json_encode($dp1, JSON_NUMERIC_CHECK); ?>,
                click: function(e){
                    
                    var tipe = '';
                    var pos = 1;

                    switch (e.dataPoint.x){
                        case 'PARKIR ANTRI':
                            tipe = 1;
                            break;
                        case 'MASUK':
                            tipe = 2;
                            break;
                        case 'BONGKAR / MUAT':
                            tipe = 3;
                            break;
                        case 'SELESAI BONGKAR / MUAT':
                            tipe = 4;
                            break;
                    }

                    var url = "<?= base_url('detailProses/'); ?>" + pos + "/" + tipe;
                    window.open(url, '_blank');
                },
            }]
        });
        var chart2 = new CanvasJS.Chart("chart2", {
            animationEnabled: true,
            title: {
                text: "SH-GLN (POS 2, POS 3)"
            },
            legend:{
                horizontalAlign: "justify",
                verticalAlign: "bottom",
                fontSize: 12,
                cursor: "pointer",
                itemclick: function(e){
                    
                    var tipe = '';
                    var pos = 2;

                    switch (e.dataPoint.x){
                        case 'PARKIR ANTRI':
                            tipe = 1;
                            break;
                        case 'MASUK':
                            tipe = 2;
                            break;
                        case 'BONGKAR / MUAT':
                            tipe = 3;
                            break;
                        case 'SELESAI BONGKAR / MUAT':
                            tipe = 4;
                            break;
                        case 'BENGKEL':
                            tipe = 5;
                            break;
                        case 'PARKIR POS 3':
                            tipe = 6;
                            break;
                    }

                    var url = "<?= base_url('detailProses/'); ?>" + pos + "/" + tipe;
                    window.open(url, '_blank');
                },
            },
            data: [{
                type: "pie",
                showInLegend: true,
                legendText: "{x} : {y}",
                toolTipContent: "{x}: <strong>{y}</strong>",
                indexLabel: " ({y})",
                indexLabelFontSize: 10,
                dataPoints: <?php echo json_encode($dp2, JSON_NUMERIC_CHECK); ?>,
                click: function(e){
                    
                    var tipe = '';
                    var pos = 2;

                    switch (e.dataPoint.x){
                        case 'PARKIR ANTRI':
                            tipe = 1;
                            break;
                        case 'MASUK':
                            tipe = 2;
                            break;
                        case 'BONGKAR / MUAT':
                            tipe = 3;
                            break;
                        case 'SELESAI BONGKAR / MUAT':
                            tipe = 4;
                            break;
                        case 'PARKIR POS 3':
                            tipe = 5;
                            break;
                    }

                    var url = "<?= base_url('detailProses/'); ?>" + pos + "/" + tipe;
                    window.open(url, '_blank');
                },
            }]
        });
        
        chart1.render();
        chart2.render();
        
    });

</script>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<?= $this->endSection() ?>