<div class="container-fluid">
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title">Detail Kendaraan <?= $noPolisi ?></h5>
                </div>
                <div class="card-body">
                    <?php Foreach($dataKendaraan as $row){ ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tabelData" style="width:100%">
                            <tr>
                                <td align="left">Tahun Pembuatan</td>
                                <td align="right"><?= $row->tahun ?></td>
                                <td rowspan="4" align="center"><img src="<?= base_url('/assets/NoPhoto.jpg');?>" alt="" width="125" height="140"></td>
                            </tr>
                            <tr>
                                <td align="left">No Rangka</td>
                                <td align="right"><?= $row->szSasisId ?></td>
                            </tr>
                            <tr>
                                <td align="left">No Mesin</td>
                                <td align="right"><?= $row->szMachineId ?></td>
                            </tr>
                            <tr>
                                <td align="left">Jenis Kendaraan</td>
                                <td align="right"><?= $row->szType ?></td>
                            </tr>
                            <tr>
                                <td align="left">Tanggal STNK</td>
                                <td align="right" colspan="2"><?= $row->stnk ?></td>
                            </tr>
                            <tr>
                                <td align="left">Tanggal KIR</td>
                                <td align="right" colspan="2"><?= $row->kir ?></td>
                            </tr>
                            <tr>
                                <td align="left">Nama Supir</td>
                                <td align="right" colspan="2"><?= $row->szDriverName ?></td>
                            </tr>
                            <tr>
                                <td align="left">Segmentasi</td>
                                <td align="right" colspan="2"><?= $row->segmen ?></td>
                            </tr>
                            <tr>
                                <td align="left">Nama Perusahaan</td>
                                <td align="right" colspan="2"><?= $row->carrierName ?></td>
                            </tr>
                        </table>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

</div>