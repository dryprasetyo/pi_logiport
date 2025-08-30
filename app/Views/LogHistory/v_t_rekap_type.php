<div class="card">
    <div class="card-header bg-secondary text-white text-start">
        <h5 class="card-title">Rekap Log Kendaraan</h5>
        <input type="hidden" id="tAwal" value="<?= $tAwal; ?>">
        <input type="hidden" id="tAkhir" value="<?= $tAkhir; ?>">
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered table-striped"  style="width:100%; font-size: small;">
                <thead>
                    <tr class="table-secondary">
                        <th rowspan="2" style="width: 35px; ">No</th>
                        <th rowspan="2" >Vehicle Type</th>
                        <th rowspan="2" >Total</th>
                        <th colspan="5" >Average Duration</th>
                    </tr>
                    <tr class="table-secondary">
                        <th style="width: 200px; ">Queue</th>
                        <th style="width: 200px; ">Delay In</th>
                        <th style="width: 200px; ">Load/Unload</th>
                        <th style="width: 200px; ">Delay Out</th>
                        <th style="width: 200px; ">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! $data) { ?>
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
                            Foreach($data as $row){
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
                                    <td align="left"><a href="#" class="btnDetail" data-tipe="<?php echo $row->tipe; ?>"><?= $row->tipe;?></a></td>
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
</div>
<script type="text/javascript">
    $(document).ready(function(){
        $('.btnDetail').click(function(e){
            e.preventDefault();
            var tipe = $(this).data('tipe');
            var tAwal = $('#tAwal').val();
            var tAkhir = $('#tAkhir').val();
            console.log(tipe, tAwal, tAkhir);
            $.ajax({
                type: "POST",
                url: "<?= base_url('detailType'); ?>",
                data: {tipe:tipe, tAwal:tAwal, tAkhir:tAkhir},
                cache:false,
                success: function(data){
                    $('#modalDetail').modal('show');
                    $('.modal-data').html(data);
                }
            });
        });
    });
</script>
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDetailLabel">Detail Type Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body modal-data">
                <!-- Data will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

    