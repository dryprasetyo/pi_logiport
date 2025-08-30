<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <h3>Bengkel</h3>
        <hr>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="tableBengkel" style="width: 100%; font-size: small;">
                <thead>
                    <tr>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">No</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">No Polisi</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Tipe Kendaraan</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Masuk Bengkel</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Cek Kerusakan</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Delay In</ p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Jenis Perbaikan</p></th>
                        <th style="width: 90px;"><p style="text-align: center; margin-bottom: 0.25rem;">Estimasi Waktu</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Mulai Perbaikan</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Selesai Perbaikan</p></th>
                        <th style="width: 60px;"><p style="text-align: center; margin-bottom: 0.25rem;">Durasi Perbaikan</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Keluar Bengkel</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Note</p></th>
                        <th><p style="text-align: center; margin-bottom: 0.25rem;">Pemakaian Sparepart</p></th>
                        <th style="width: 80px;"><p style="text-align: center; margin-bottom: 0.25rem;">Status</p></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    

                    $db = \Config\Database::connect();
                    $no = 1;
                    foreach ($dtaBengkel as $row){ 
                        if($row->idTujuan == 9){
                            $st = 'Kirim Ke Customer';
                        } elseif($row->idTujuan == 10){
                            $st = 'Kembali Ke Pabrik';
                        } elseif($row->idTujuan == 11){
                            $st = 'Keluar Bengkel';
                        } elseif($row->idTujuan == 12){
                            $st = 'Masuk Bengkel';
                        } elseif($row->idTujuan == 14){
                            $st = 'Selesai Cek Kerusakan';
                        } elseif($row->idTujuan == 15){
                            $st = 'Mulai Perbaikan';
                        } elseif($row->idTujuan == 16){
                            $st = 'Selesai Perbaikan';
                        } else {
                            $st = '-';
                        }
                        
                        $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_VehicleFind] @carId = '$row->idKendaraan' ";
                        $q = $db->query($sql);
                        foreach ($q->getResult() as $row1) {
                            $jenis = $row1->szType;
                            $noPol = $row1->szNopol;
                        }

                        $q = $db->table('GTE_LogPerbaikan')
                            ->where('idAntrian', $row->idAntrian)
                            ->get()->getRow();
                        if($q){
                            $perbaikan = $q->perbaikan;
                            $est = $q->estimasi;
                            $hr = floor($est / 24);
                            $jm = $est - ($hr * 24);
                            $estimasi = $hr . ' Hari ' . $jm . ' Jam';
                            $noBKB = $q->noBKB;
                            $note = $q->note;
                        }else{
                            $perbaikan = '';
                            $estimasi = '';
                            $noBKB = '';
                            $note = '';
                        }

                        $jamCheckIn = '-';
                        $wDelayIn = '-';
                        if ($row->checkIn != '1900-01-01 00:00:00.000') {
                            $jamCheckIn = date("d M Y  H:i:s", strtotime($row->checkIn));
                            $selisih = strtotime($row->checkIn) - strtotime($row->datang);
                            if ($selisih < 360000){
                                $jam = floor($selisih / 3600);
                                $menit = floor(($selisih - ($jam * 3600) ) / 60);
                                $wDelayIn = substr('00', strlen(strval($jam))) . strval($jam)  . ':' . substr('00', strlen(strval($menit))) . strval($menit);
                            } else {
                                $wDelayIn = '-';
                            }
                        }

                        $jamMulai = '-';
                        if ($row->start != '1900-01-01 00:00:00.000') {
                            $jamMulai = date("d M Y  H:i:s", strtotime($row->start));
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
                    ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td><?= $noPol; ?></td>
                        <td><?= $jenis; ?></td>
                        <td align="center"><?= date("d M Y  H:i:s", strtotime($row->datang)); ?></td>
                        <td align="center"><?= $jamCheckIn; ?></td>
                        <td align="center"><?= $wDelayIn; ?></td>
                        <td><?= isset($perbaikan) ? $perbaikan : '-'; ?></td>
                        <td align="center"><?= isset($estimasi) ? $estimasi : '-'; ?></td>
                        <td align="center"><?= $jamMulai; ?></td>
                        <td align="center"><?= $jamSelesai; ?></td>
                        <td align="center"><?= $wPerbaikan; ?></td>
                        <td align="center"><?= $jamKeluar; ?></td>
                        <td align="center"><?= $note;?></td>
                        <td align="center">
                            <?php 
                            if($noBKB != ''){ 
                                $sql = "SELECT a.szIdStockOut, a.szEmpName, a.szNopol, a.szdtCreate, b.* , c.szProductName
                                        from ISBENGKEL.dbo.INV_StockOutDist a 
                                        left join ISBENGKEL.dbo.INV_StockOutDist_Item b on a.szIdStockOut = b.szIdStockOut
                                        left join ISBENGKEL.dbo.INV_Produk c on b.szProductId = c.szProductId
                                        where a.szIdStockOut = '$noBKB'";
                                $q = $db->query($sql);
                                $tot = 0;
                                foreach ($q->getResult() as $row2) {
                                      $tot = $tot + $row2->decAmount;
                                }
                                echo 'Rp. ' . number_format($tot,0); 
                            ?>
                            <br>  
                            <button class="btn btn-outline-info btn-sm btnDetail" data-id="<?= $noBKB;?>">
                                <span class="fa-solid fa-magnifying-glass " title="Detail" ></span>
                            </button>
                            <?php } ?>
                        </td>
                        <td align="center"><?= $st;?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>    
                        

<?= $this->endSection() ?>