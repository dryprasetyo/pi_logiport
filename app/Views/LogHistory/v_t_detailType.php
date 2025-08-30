<div class="container-fluid">
    <div class="row">
        <h5>Detail Tipe Kendaraan: <?= $tipe; ?></h5>
    </div>
    <div class="row">
        <table class="table table-bordered" id="tabelData" style="width:100%; font-size: x-small;">
            <thead><tr class="table-secondary">
                <th style="width: 30px;">No</th>
                <th style="width: 90px;">Police No</th>
                <th>Location</th>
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
            </tr></thead>
            <tbody>
                <?php if (! $dash) { ?>
                    <tr>
                        <td colspan="15" align="center">Data Masih Kosong</td>
                    </tr>
                <?php } else {
                    $db = \Config\Database::connect();
                    $no = 1;
                    $tQueue = 0;
                    $tDelayIn = 0;
                    $tLoad = 0;
                    $tDelayOut = 0;
                    $tDurasi = 0;
                    foreach ($dash as $row) {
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
                            $tQueue += $selisih;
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
                            $tDelayIn += $selisih;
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
                            $tLoad += $selisih;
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
                            $tDelayOut += $selisih;
                            
                            $selisih = strtotime($row->checkOut) - strtotime($row->datang);
                            $jam = floor($selisih / 3600);
                            $menit = floor(($selisih - ($jam * 3600)) / 60);
                            $wAll = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                            $tDurasi += $selisih;
                        }

                        ?>
                        <tr>
                            <td align="center"><?= $no++;?></td>
                            <td align="center"><?= $noPol;?></td>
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
                            <td><?= $row->keterangan;?></td>
                            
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
                        <td colspan="5" align="right">Average</td>
                        <td align="center"><b><?= $que; ?></b></td>
                        <td align="center"></td>
                        <td align="center"><b><?= $cin; ?></b></td>
                        <td align="center"></td>
                        <td align="center"><b><?= $load; ?></b></td>
                        <td align="center"></td>
                        <td align="center"><b><?= $cout; ?></b></td>
                        <td align="center"><b><?= $durasi;?></b></td>
                        <td align="center"></td>
                    </tr>
                <?php
                } ?>
            </tbody>
        </table>
    </div>
</div>