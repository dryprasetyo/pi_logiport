<div class="card">
    <div class="card-header bg-secondary text-white">
        <h5 class="card-title">Summary By Vehicle Type</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered"  style="width:100%; font-size: small;">
                <thead>
                    <tr class="table-secondary">
                        <th rowspan="2" style="width: 45px;"><p align="center">No</p></th>
                        <th rowspan="2"><p align="center">Vehicle Type</p></th>
                        <th rowspan="2" style="width: 75px;"><p align="center">Total</p></th>
                        <th colspan="5"><p align="center">Average Duration</p></th>
                    </tr>
                    <tr class="table-secondary">
                        <th style="width: 75px;"><p align="center">Queue</p></th>
                        <th style="width: 75px;"><p align="center">Delay In</p></th>
                        <th style="width: 75px;"><p align="center">Load/Unload</p></th>
                        <th style="width: 75px;"><p align="center">Delay Out</p></th>
                        <th style="width: 75px;"><p align="center">Total</p></th>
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
                                $que = $jam . ':' . $menit;

                                $jam = floor($row->delayIn / 3600);
                                $menit = floor(($row->delayIn - ($jam * 3600)) / 60);
                                $cin = $jam . ':' . $menit;

                                $jam = floor($row->durasiLoad / 3600);
                                $menit = floor(($row->durasiLoad - ($jam * 3600)) / 60);
                                $load = $jam . ':' . $menit;

                                $jam = floor($row->delayOut / 3600);
                                $menit = floor(($row->delayOut - ($jam * 3600)) / 60);
                                $cout = $jam . ':' . $menit;

                                $jam = floor($row->durasi / 3600);
                                $menit = floor(($row->durasi - ($jam * 3600)) / 60);
                                $durasi = $jam . ':' . $menit;
                                
                                $tVehicle += $row->jumlah;
                                $tQueue += $row->durasiAntri;
                                $tDelayIn += $row->delayIn;
                                $tLoad += $row->durasiLoad;
                                $tDelayOut += $row->delayOut;
                                $tDurasi += $row->durasi;

                                ?>
                                <tr>
                                    <td align="center"><?= $no++;?></td>
                                    <td align="left"><?= $row->tipe;?></td>
                                    <td align="right"><?= $row->jumlah;?></td>
                                    <td align="center"><?= $que; ?></td>
                                    <td align="center"><?= $cin; ?></td>
                                    <td align="center"><?= $load; ?></td>
                                    <td align="center"><?= $cout; ?></td>
                                    <td align="center"><?= $durasi;?></td>
                                </tr>
                            <?php }
                            $tQueue = $tQueue / $tVehicle;
                            $tDelayIn = $tDelayIn / $tVehicle;
                            $tLoad = $tLoad / $tVehicle;
                            $tDelayOut = $tDelayOut / $tVehicle;
                            $tDurasi = $tDurasi / $tVehicle;

                            $jam = floor($tQueue / 3600);
                            $menit = floor(($tQueue - ($jam * 3600)) / 60);
                            $que = $jam . ':' . $menit;

                            $jam = floor($tDelayIn / 3600);
                            $menit = floor(($tDelayIn - ($jam * 3600)) / 60);
                            $cin = $jam . ':' . $menit;

                            $jam = floor($tLoad / 3600);
                            $menit = floor(($tLoad - ($jam * 3600)) / 60);
                            $load = $jam . ':' . $menit;

                            $jam = floor($tDelayOut / 3600);
                            $menit = floor(($tDelayOut - ($jam * 3600)) / 60);
                            $cout = $jam . ':' . $menit;

                            $jam = floor($tDurasi / 3600);
                            $menit = floor(($tDurasi - ($jam * 3600)) / 60);
                            $durasi = $jam . ':' . $menit;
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
</div>