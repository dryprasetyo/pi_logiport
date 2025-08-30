
    <div class="card">
        <div class="card-header bg-secondary text-white text-start">
            <h5 class="card-title">Rekap Log Kendaraan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tabelData" style="width:100%; font-size: small;">
                    <thead><tr class="table-secondary" style="text-align: center;">
                        <th style="width: 30px;">No</th>
                        <th >Police No</th>
                        <th>Vehicle Type</th>
                        <th>Location</th>
                        <th style="width: 95px;">Queue</th>
                        <th style="width: 95px;">Check In</th>
                        <th style="width: 30px; background-color: #ccbb00;">Queue Duration</th>
                        <th style="width: 95px;">Start Load/Unload</th>
                        <th style="width: 30px; background-color: #e05a00;">Delay In</th>
                        <th style="width: 95px;">Finish Load/Unload</th>
                        <th style="width: 30px; background-color: #3b892f;">Load/Unload Duration</th>
                        <th style="width: 95px;">Check Out</th>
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
                                    <td align="left"><?= $ket;?></td>
                                    
                                </tr>
                            <?php }
                            }
                            ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<script type="text/javascript">
    $(document).ready(function(){
        $('#tabelData').dataTable({
            "responsive": true,
            "autoWidth": false,
            
        });
    });
</script>


