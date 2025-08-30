<div class="table-responsive">
    <table class="table table-bordered table-striped" id="tabelEx" style="width:100%">
        <thead><tr>
            <th><p align="center">No</p></th>
            <th><p align="center">Police No</p></th>
            <th><p align="center">Vehicle Type</p></th>
            <th><p align="center">Location</p></th>
            <th style="width: 75px;"><p align="center">Queue</p></th>
            <th style="width: 75px;"><p align="center">Check In</p></th>
            <th style="width: 50px;"><p align="center">Queue Duration</p></th>
            <th style="width: 75px;"><p align="center">Start Load/Unload</th>
            <th style="width: 50px;"><p align="center">Delay In</p></th>
            <th style="width: 75px;"><p align="center">Finish Load/Unload</p></th>
            <th style="width: 50px;"><p align="center">Load/Unload Duration</p></th>
            <th style="width: 75px;"><p align="center">Check Out</p></th>
            <th style="width: 50px;"><p align="center">Delay Out</p></th>
            <th style="width: 50px;"><p align="center">Total Duration</p></th>
            <th><p align="center">Note</p></th>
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
                        $menit = floor(($selisih ) / 60);
                        $wCin = $menit;
                    }
                    if ($row->start < '2020-01-01 00:00:00.000'){
                        $jStart = '-';
                        $wStart = '-';
                    }else{
                        $jStart = date("d-m-Y H:i:s", strtotime($row->start));
                        $selisih = strtotime($row->start) - strtotime($row->checkIn);
                        $jam = floor($selisih / 3600);
                        $menit = floor(($selisih ) / 60);
                        $wStart = $menit;
                    }
                    if ($row->finish < '2020-01-01 00:00:00.000'){
                        $jFinish = '-';
                        $wFinish = '-';
                    }else{
                        $jFinish = date("d-m-Y H:i:s", strtotime($row->finish));
                        $selisih = strtotime($row->finish) - strtotime($row->start);
                        $jam = floor($selisih / 3600);
                        $menit = floor(($selisih ) / 60);
                        $wFinish = $menit;
                    }
                    if ($row->checkOut < '2020-01-01 00:00:00.000'){
                        $jCout = '-';
                        $wOut = '-';
                        $wAll = '-';
                    }else{
                        $jCout = date("d-m-Y H:i:s", strtotime($row->checkOut));
                        $selisih = strtotime($row->checkOut) - strtotime($row->finish);
                        $jam = floor($selisih / 3600);
                        $menit = floor(($selisih) / 60);
                        $wOut = $menit;
                        
                        $selisih = strtotime($row->checkOut) - strtotime($row->datang);
                        $jam = floor($selisih / 3600);
                        $menit = floor(($selisih) / 60);
                        $wAll = $menit;
                    }
                    ?>
                    <tr>
                        <td align="center"><?= $no++;?></td>
                        <td align="center"><?= $noPol;?></td>
                        <td><?= $jenis;?></td>
                        <td align="center"><?= $lokasi;?></td>
                        <td align="center"><?= $jMasuk;?></td>
                        <td align="center"><?= $jCin;?></td>
                        <td align="center"><?= $wCin; ?></td>
                        <td align="center"><?= $jStart;?></td>
                        <td align="center"><?= $wStart; ?></td>
                        <td align="center"><?= $jFinish;?></td>
                        <td align="center"><?= $wFinish; ?></td>
                        <td align="center"><?= $jCout;?></td>
                        <td align="center"><?= $wOut; ?></td>
                        <td align="center"><?= $wAll; ?></td>
                        <td><?= $st . ' - ' . $ket;?></td>
                        
                    </tr>
                <?php }
                }
                ?>
        </tbody>
    </table>
</div>

    
