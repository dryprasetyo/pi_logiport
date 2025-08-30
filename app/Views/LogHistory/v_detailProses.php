<?= $this->extend('layout2') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <h5>Detail Log Kendaraan: <?= $tipe; ?></h5>
    </div>
    <div class="row">
        <table class="table table-bordered" id="tabelData" style="width:100%; font-size: small;">
            <thead><tr class="table-secondary">
                <th style="width: 30px;"><p align="center">No</p></th>
                <th style="width: 90px;"><p align="center">Police No</p></th>
                <th><p align="center">Vehicle Type</p></th>
                <th><p align="center">Location</p></th>
                <th style="width: 90px;"><p align="center">Queue</p></th>
                <th style="width: 90px;"><p align="center">Check In</p></th>
                <th style="width: 75px; background-color: #ccbb00;"><p align="center">Queue Duration</p></th>
                <th style="width: 90px;"><p align="center">Start Load/Unload</th>
                <th style="width: 75px; background-color: #e05a00;"><p align="center">Delay In</p></th>
                <th style="width: 90px;"><p align="center">Finish Load/Unload</p></th>
                <th style="width: 30px; background-color: #3b892f;"><p align="center">Load/Unload Duration</p></th>
                <th style="width: 90px;"><p align="center">Check Out</p></th>
                <th style="width: 75px; background-color: #e05a00;"><p align="center">Delay Out</p></th>
                <th style="width: 50px; background-color: #4897ad;"><p align="center">Total Duration</p></th>
                <th><p align="center">Note</p></th>
            </tr></thead>
            <tbody>
                <?php if (! $dash) { ?>
                    <tr>
                        <td colspan="15" align="center">Data Masih Kosong</td>
                    </tr>
                <?php } else {
                    $db = \Config\Database::connect();
                    $no = 1;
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
                            <td><?= $row->keterangan;?></td>
                            
                        </tr>
                    <?php }
                } ?>
            </tbody>
        </table>
    </div>
</div>


<?= $this->endsection() ?>