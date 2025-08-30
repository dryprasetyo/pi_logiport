<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <!--
            <button class="btn btn-outline-info btn-small" data-bs-toggle="modal" data-bs-target = "#modalTambah" >
            <i class="fa-solid fa-circle-plus" title="Tambah" ></i> Antrian</button>
            -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title">Data Kendaraan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tabelData" style="width:100%">
                            <thead><tr>
                                <th><p align="center">No</p></th>
                                <th><p align="center">No Polisi</p></th>
                                <th><p align="center">Tipe Kendaraan</p></th>
                                <th><p align="center">Aksi</p></th>
                            </tr></thead>
                            <tbody>
                                <?php if (! $dataKendaraan) { ?>
                                    <tr>
                                        <td colspan="4" align="center">Data Masih Kosong</td>
                                    </tr>
                                <?php } else {
                                    $no=1;
                                    Foreach($dataKendaraan as $row){
                                        $type = substr($row->szType,0,5);
                                        if ($type == 'BESAR'){
                                            $bg = 'table-primary';
                                            $b = 'border-primary';
                                        }elseif ($type == 'SEDAN'){
                                            $b = 'border-secondary';
                                            $bg = 'table-secondary';
                                        }else{
                                            $b = 'border-success';
                                            $bg = 'table-success';
                                        }
                                        ?>
                                        <tr>
                                            <td align="center" ><?= $no++;?></td>
                                            <td align="center" ><?= $row->szNopol;?></td>
                                            <td align="center" class="<?= $bg?>"><?= $row->szType; ?></td>
                                            <td align="center">
                                                <button class="btn btn-outline-secondary btnTambah" data-id="<?php echo $row->szCarId;?>" data-name="<?php echo $row->szNopol;?>" data-jenis="<?= $row->szType; ?>">
                                                <span class="fa-solid fa-plus " title="Detail" ></span> Masuk</button>
                                            </td>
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
    </div>
    <hr>
    <div class="row">
        <div class="col">
            
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title">Data Kendaraan Parkir</h5>
                </div>
                <div class="card-body vh-100 overflow-scroll">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tabelD" style="width:100%">
                            <thead><tr>
                                <th><p align="center">No</p></th>
                                <th><p align="center">No Polisi</p></th>
                                <th><p align="center">Jam Masuk</p></th>
                                <th><p align="center">Status</p></th>
                                <th><p align="center">Aksi</p></th>
                            </tr></thead>
                            <tbody>
                                <?php if (! $data) { ?>
                                    <tr>
                                        <td colspan="5" align="center">Data Masih Kosong</td>
                                    </tr>
                                <?php } else {
                                    $db = \Config\Database::connect();
                                    $no=1;
                                    Foreach($data as $row){
                                        //$sql = "SELECT * FROM dbo.INV_Vehicle WHERE szCarId = '$row->idKendaraan' ";
                                        $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_VehicleFind] @carId = '$row->idKendaraan' ";
                                        $q = $db->query($sql);
                                        foreach ($q->getResult() as $row1) {
                                            $jenis = $row1->szType;
                                        }
                                        $sql = "SELECT * FROM dbo.GTE_Status WHERE id = '$row->idStatus' ";
                                        $q = $db->query($sql);
                                        foreach ($q->getResult() as $row1) {
                                            $st = $row1->keterangan;
                                        }
                                        $jam = date("d M Y H:i:s", strtotime($row->tanggalLog));
                                        ?>
                                        <tr>
                                            <td align="center"><?= $no++;?></td>
                                            <td align="center"><?= $row->noPolisi;?></td>
                                            <td align="center"><?= $jam;?></td>
                                            <td align="center"><?= $st;?><br><?= $row->keterangan;?></td>
                                            <td align="center">
                                                <a href="#" class="btn btn-outline-info btnIn" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?php echo $row->keterangan;?>"  >
                                                <span class="fa-solid fa-share " title="Check In" ></span> Keluar</a>
                                            </td>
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
    </div>
</div>

<!-- Modal -->
<form action="LogHistory/mparkir" method="post">
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Masuk Area Parkir</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="">No Polisi</label>
                <input type="text" name="noPolisi" class="form-control noPolisi" readonly="">
            </div>
            <div class="form-group">
                <label for="">Jenis Kendaraan</label>
                <input type="text" name="jenis" class="form-control jenis" readonly="">
            </div>
            <div class="form-group">
                <label for="">Keterangan</label>
                <input type="text" name="ket" id="ket" class="form-control ket" value="">
            </div>
        </div>
        <div class="modal-footer">
            <input type="hidden" name="id" class="id">
            <button type="button" class="btn btn-danger btn-small" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success btn-small">Simpan</button>
        </div>
        </div>
    </div>
    </div>
</form>

<form action="LogHistory/kparkir" method="post">
    <div class="modal fade" id="modalIn" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Masuk Area Parkir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">No Polisi</label>
                    <input type="text" name="noPolisi" class="form-control noPolisi" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Jenis Kendaraan</label>
                    <input type="text" name="jenis" class="form-control jenis" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Status</label>
                    <input type="text" name="st" class="form-control st" readonly="">
                </div>
                <div class="form-group">
                    <label>Tujuan</label>
                    <select class="form-select" name="tujuan" id="tujuan" required>
                        <option value="">-- Pilih Tujuan --</option>
                        <option value="1">Antri Pos 1</option>
                        <option value="2">Antri Pos 2</option>
                        <option value="12">Pos 3 (Bengkel)</option>
                        <option value="9">Kirim ke Customer</option>
                        <option value="10">Kembali ke Pabrik</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Keterangan</label>
                    <input type="text" name="ket" class="form-control ket" >
                </div>
            </div>
            <div class="modal-footer">
                <input type="hidden" name="id" class="id">
                <button type="button" class="btn btn-danger btn-small" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success btn-small">Simpan</button>
            </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(document).ready(function(){
        
        $('.btnTambah').on('click',function(){
            const id = $(this).data('id');
            const noPol = $(this).data('name');
            const jenis = $(this).data('jenis');
            //console.log(id );
            // Set data to Form Edit
            $('.id').val(id);
            $('.noPolisi').val(noPol);
            $('.jenis').val(jenis);
            $('.ket').val('');
            $('.tujuan').val('');
            // Call Modal Edit
            $('#modalTambah').modal('show');
        });
        
        $('.btnIn').on('click',function(){
            const id = $(this).data('id');
            const noPol = $(this).data('name');
            const st = $(this).data('status');
            const jenis = $(this).data('jenis');
            const ket = $(this).data('keterangan');
            // Set data to Form Edit
            $('.id').val(id);
            $('.noPolisi').val(noPol);
            $('.st').val(st);
            $('.jenis').val(jenis);
            $('.ket').val(ket);
            // Call Modal Edit
            $('#modalIn').modal('show');
        });
        $('#tabelData').DataTable();
        $('#tabelD').DataTable();
    });

</script>
<?= $this->endSection() ?>