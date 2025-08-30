<div class="card">
    <div class="card-header bg-secondary text-white text-start">
        <h5 class="card-title">Rekap Log Kendaraan</h5>
        <input type="hidden" id="tAwal" value="<?= $tAwal; ?>">
        <input type="hidden" id="tAkhir" value="<?= $tAkhir; ?>">
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered"  style="width:100%; font-size: small;">
                <thead>
                    <tr class="table-secondary">
                        <th style="width: 35px; ">No</th>
                        <th style="width: 100px; ">No Polisi</th>
                        <th >Jenis Kendaraan</th>
                        <th >Total Rit</th>
                        <th >Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! $data) { ?>
                            <tr>
                                <td colspan="5" align="center">Data Masih Kosong</td>
                            </tr>
                        <?php } else {
                            $no=1;
                            Foreach($data as $row){
                                $db = \Config\Database::connect();
                                $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_VehicleFind] @carId = '$row->idKendaraan' ";
                                $q = $db->query($sql);
                                foreach ($q->getResult() as $row1) {
                                    $jenis = $row1->szType;
                                    $noPol = $row1->szNopol;
                                }
                                ?>
                                <tr>
                                    <td align="center"><?= $no++;?></td>
                                    <td align="center"><?= $noPol;?></td>
                                    <td align="left"><?= $jenis;?></td>
                                    <td align="right"><?= $row->jumlah;?></td>
                                    <td align="center">
                                        <table class="table table-sm table-bordered table-striped" style="width:100%; font-size: x-small;">
                                            <thead>
                                                <tr class="table-secondary" style="text-align: center;">
                                                    <th style="width: 30px;">Rit</th>
                                                    <th style="width: 90px;">Queue</th>
                                                    <th style="width: 90px;">Check In</th>
                                                    <th style="width: 75px; background-color: #ccbb00;">Queue Duration</th>
                                                    <th style="width: 90px;">Start Load/Unload</th>
                                                    <th style="width: 75px; background-color: #e05a00;">Delay In</th>
                                                    <th style="width: 90px;">Finish Load/Unload</th>
                                                    <th style="width: 30px; background-color: #3b892f;">Load/Unload Duration</th>
                                                    <th style="width: 90px;">Check Out</th>
                                                    <th style="width: 75px; background-color: #e05a00;">Delay Out</th>
                                                    <th style="width: 50px; background-color: #4897ad;">Total Duration</th>
                                                    <th>Note</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                        <?php 
                                            $rit = 1;
                                            $sql = "SELECT * FROM GTE_LogHistory WHERE idKendaraan = '$row->idKendaraan' and idStatus in (1, 2)
                                                    and format(tanggalLog, 'yyyy-MM-dd') between '$tAwal' and '$tAkhir' 
                                                    order by tanggalLog";
                                            $q = $db->query($sql);
                                            foreach ($q->getResult() as $row1) {
                                                $lokasi = ($row1->idStatus == 1) ? 'SH-KRT' : 'SH-GLN';
                                                $dt = strtotime($row1->tanggalLog);
                                                $datang = date("d-m-Y H:i:s", $dt);
                                                
                                                $q = $db->query("SELECT * FROM GTE_LogHistory WHERE idAntrian = '$row1->id' and idStatus in (3, 4)");
                                                if ($q->getNumRows() > 0) {
                                                    $cIn = strtotime($q->getRow()->tanggalLog);
                                                    $checkIn = date("d-m-Y H:i:s", $cIn);
                                                    $selisih = $cIn - $dt;
                                                    $jam = floor($selisih / 3600);
                                                    $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                                    $wCin = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                                } else {
                                                    $checkIn = '-';
                                                    $wCin = '-';
                                                }

                                                $q = $db->query("SELECT * FROM GTE_LogHistory WHERE idAntrian = '$row1->id' and idStatus in (5, 6)");
                                                if ($q->getNumRows() > 0) {
                                                    $st = strtotime($q->getRow()->tanggalLog);
                                                    $start = date("d-m-Y H:i:s", $st);
                                                    $selisih = $st - $cIn;
                                                    $jam = floor($selisih / 3600);
                                                    $menit = floor(($selisih - ($jam * 3600)) / 60);
                                                    $wStart = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                                } else {
                                                    $start = '-';
                                                    $wStart = '-';
                                                }
                                                
                                                $q = $db->query("SELECT * FROM GTE_LogHistory WHERE idAntrian = '$row1->id' and idStatus in (7, 8)");
                                                if ($q->getNumRows() > 0) {
                                                    $fn = strtotime($q->getRow()->tanggalLog);
                                                    $finish = date("d-m-Y H:i:s", $fn);
                                                    $selisih = $fn - $st;
                                                    $jam = floor($selisih / 3600);
                                                    $menit = floor(($selisih - ($jam * 3600)) / 60);
                                                    $wLoad = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                                                } else {
                                                    $finish = '-';
                                                    $wLoad = '-';
                                                }

                                                $q = $db->query("SELECT * FROM GTE_LogHistory WHERE idAntrian = '$row1->id' and idStatus in (9, 10, 11)");
                                                if ($q->getNumRows() > 0) {
                                                    $cOut = strtotime($q->getRow()->tanggalLog);
                                                    $checkOut = date("d-m-Y H:i:s", $cOut);
                                                    $selisih = $cOut - $fn;
                                                    $jam = floor($selisih / 3600);
                                                    $menit = floor(($selisih - ($jam * 3600)) / 60);
                                                    $wOut = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                                    $selisih = $cOut - $dt;
                                                    $jam = floor($selisih / 3600);
                                                    $menit = floor(($selisih - ($jam * 3600)) / 60);
                                                    $wAll = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);

                                                    $ket = $q->getRow()->keterangan;
                                                } else {
                                                    $checkOut = '-';
                                                    $ket = '-';
                                                }
                                            ?>
                                                <tr>
                                                    <td align="center"><?= $rit++;?></td>
                                                    <td align="center"><?= $datang;?></td>
                                                    <td align="center"><?= $checkIn;?></td>
                                                    <td align="center"><?= $wCin;?></td>
                                                    <td align="center"><?= $start;?></td>
                                                    <td align="center"><?= $wStart;?></td>
                                                    <td align="center"><?= $finish;?></td>
                                                    <td align="center"><?= $wLoad;?></td>
                                                    <td align="center"><?= $checkOut;?></td>
                                                    <td align="center"><?= $wOut;?></td>
                                                    <td align="center"><?= $wAll;?></td>
                                                    <td align="left"><?= $ket; ?></td>
                                                </tr>

                                            <?php }
                                        ?>
                                            </tbody>
                                        </table>
                                    </td>
                                    
                                </tr>
                            <?php }
                            
                            
                        } ?>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>