<?= $this->extend('layout') ?>

<?= $this->section('content');
    $ses = session();
    $alert = $ses->getFlashdata('alert');
    $msg = $ses->getFlashdata('msg');
?>

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <a href="<?= base_url($route);?>" class="btn btn-outline-success btn-sm" >
            <span class="fa-solid fa-share " title="Check In" ></span> Pos <?= $st ?></a>
            <a href="<?= base_url('pos3');?>" class="btn btn-outline-success btn-sm" >
            <span class="fa-solid fa-share " title="Check In" ></span> Pos 3</a>
            <a href="<?= base_url('logPos');?>" class="btn btn-outline-success btn-sm" >
            <span class="fa-solid fa-table-list " title="Check In" ></span> Log Pos</a>
            <button  class="btn btn-outline-secondary btn-sm" id="btnTKendaraan" name="btnTKendaraan" data-bs-toggle="modal" data-bs-target = "#modalTKendaraan" >
            <span class="fa-solid fa-truck " title="Check In" ></span> Tambah</button>
            <hr>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <!--
            <button class="btn btn-outline-info btn-small" data-bs-toggle="modal" data-bs-target = "#modalTambah" >
            <i class="fa-solid fa-circle-plus" title="Tambah" ></i> Antrian</button>
            -->
            <?php if ($alert) { ?>
                <div class="alert alert-<?= $alert; ?> alert-dismissible fade show" role="alert">
                    <strong><?= $msg; ?></strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } ?>
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title">Data Kendaraan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tabelData" style="width:100%; font-size: small;">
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
                                    $db = \Config\Database::connect();
                                    $no=1;
                                    Foreach($dataKendaraan as $row){
                                        $type = substr($row->szType,0,5);
                                        $drv = '';
                                        $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_DriverFind] @nopol = '$row->szNopol' ";
                                        $q = $db->query($sql);
                                        foreach ($q->getResult() as $row1) {
                                            $drv = $row1->szDriverName;
                                        }
                                        if ($type == 'MOTOR'){
                                            $b = 'border-secondary';
                                            $bg = 'table-secondary';
                                        }elseif ($type == 'PENUM'){
                                            $b = 'border-success';
                                            $bg = 'table-success';
                                        }else{
                                            $bg = 'table-primary';
                                            $b = 'border-primary';
                                        }
                                        ?>
                                        <tr>
                                            <td align="center" ><?= $no++;?></td>
                                            <td align="center" ><?= $row->szNopol;?></td>
                                            <td align="center" class="<?= $bg?>"><?= $row->szType; ?></td>
                                            
                                            <td align="center">
                                                <button class="btn btn-outline-secondary btn-sm btnTambah" data-id="<?php echo $row->szCarId;?>" data-name="<?php echo $row->szNopol;?>" data-jenis="<?= $row->szType; ?>" data-keterangan="<?= $drv; ?>">
                                                <span class="fa-solid fa-plus " title="Detail" ></span> Tambah</button>
                                                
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
                    <h5 class="card-title">Data Antrian Kendaraan</h5>
                </div>
                <div class="card-body vh-100 overflow-scroll">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tabelD" style="width:100%; font-size: small;">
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
                                                <?php if ($jenis == 'PENUMPANG' || $row->idStatus == 12){ ?>
                                                    <a href="#" class="btn btn-outline-success btn-sm btnOut" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?php echo $row->keterangan;?>"  >
                                                    <span class="fa-solid fa-share " title="Check In" ></span> Keluar</a>
                                                <?php }else{ ?>
                                                    <a href="#" class="btn btn-outline-warning btn-sm btnEdit" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-status="<?php echo $st;?>" data-keterangan="<?php echo $row->keterangan;?>"  >
                                                    <span class="fa-solid fa-repeat " title="Detail" ></span> Edit</a><br>
                                                    <?php if ($row->idStatus == 1 || $row->idStatus == 2){ ?>
                                                        <a href="#" class="btn btn-outline-info btn-sm mt-1 btnIn" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?php echo $row->keterangan;?>"  >
                                                        <span class="fa-solid fa-share " title="Check In" ></span> Check In</a><br>
                                                    <?php }else{ ?>
                                                        <a href="#" class="btn btn-outline-success btn-sm mt-1 btnOut" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?= $row->keterangan; ?>">
                                                        <span class="fa-solid fa-truck-fast " title="Check Out" ></span> Check Out</a><br>
                                                    <?php } ?>
                                                    <a href="#" class="btn btn-outline-danger btn-sm mt-1 btnDel" data-id="<?php echo $row->id;?>" data-name="<?php echo $row->noPolisi;?>" data-jenis="<?= $jenis ?>"  data-status="<?php echo $st;?>" data-keterangan="<?php echo $row->keterangan;?>"  >
                                                    <span class="fa-solid fa-trash-can " title="Check In" ></span> Hapus</a>
                                                <?php } ?>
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
<div class="modal fade" id="modalTKendaraan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Kendaraan Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="modal-data"></div>                             
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>

<form action="LogHistory/simpan_antrian" method="post">
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Antrian</h5>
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
                <label>Tujuan</label>
                <select class="form-select tujuan" name="tujuan" id="tujuan" required>
                    <option value="">-Pilih Tujuan-</option>
                    <option value="1">Parkir Antri Pos 1 (Karton)</option>
                    <option value="2">Parkir Antri Pos 2 (Galon)</option>
                    <option value="12">Bengkel</option>
                    <option value="13">Parkir Pos 3 (Antri)</option>
                </select>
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
<form action="LogHistory/simpan_ganti_status" method="post">
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ganti Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">No Polisi</label>
                    <input type="text" name="noPolisi" class="form-control noPolisi" readonly="">
                </div>
                <div class="form-group">
                    <label for="">Status Awal</label>
                    <input type="text" name="st" class="form-control st" readonly="">
                </div>
                <div class="form-group">
                    <label>Tujuan Baru</label>
                    <select class="form-select" name="tujuan" id="tujuan" required>
                        <option value="">-Pilih Tujuan-</option>
                        <option value="1">Parkir Antri Pos 1</option>
                        <option value="2">Parkir Antri Pos 2</option>
                        <option value="3">Bengkel</option>
                        <option value="4">Parkir Tidak Muat</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Keterangan</label>
                <input type="text" name="ket" id="ket" class="form-control ket" >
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
<form action="LogHistory/check_in" method="post">
    <div class="modal fade" id="modalIn" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Check In Pos</h5>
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
<form action="LogHistory/check_out" method="post">
    <div class="modal fade" id="modalOut" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Check Out Pos</h5>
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
                        <option value="1">Kirim ke Customer</option>
                        <option value="2">Kembali ke Pabrik</option>
                        <option value="3">Pos 2 (Muat Barang)</option>
                        <option value="4">Bengkel</option>
                        <option value="5">POS 3 Parkir</option>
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
<form action="LogHistory/tkeluar" method="post">
    <div class="modal fade" id="modalOut" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Keluar Pos 1</h5>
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
<form action="delAntrian" method="post">
    <div class="modal fade" id="modalDel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Hapus Antrian</h5>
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
                    <label for="">Keterangan</label>
                    <input type="text" name="ket" class="form-control ket" >
                </div>
            </div>
            <div class="modal-footer">
                <input type="hidden" name="id" class="id">
                <button type="button" class="btn btn-danger btn-small" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success btn-small">Hapus</button>
            </div>
            </div>
        </div>
    </div>
</form>
<script type="text/javascript">
    $(document).ready(function(){
        $('#modalTKendaraan').on('show.bs.modal', function (e) {
            
            /* fungsi AJAX untuk melakukan fetch data */
            //console.log (idDetail);
            $.ajax({
                url : "<?php echo base_url('tambahKendaraan'); ?>",
                method: "POST",
                success : function(data){
                    $('.modal-data').html(data);
                    /* menampilkan data dalam bentuk dokumen HTML */
                }
            });
        });
        $('.btnTambah').on('click',function(){
            const id = $(this).data('id');
            const noPol = $(this).data('name');
            const jenis = $(this).data('jenis');
            const ket = $(this).data('keterangan');
            //console.log(id );
            // Set data to Form Edit
            $('.id').val(id);
            $('.noPolisi').val(noPol);
            $('.jenis').val(jenis);
            $('.ket').val(ket);
            $('.tujuan').val('');
            // Call Modal Edit
            $('#modalTambah').modal('show');
        });
        $('.btnEdit').on('click',function(){
            const id = $(this).data('id');
            const noPol = $(this).data('name');
            const st = $(this).data('status');
            const ket = $(this).data('keterangan');
            // Set data to Form Edit
            $('.id').val(id);
            $('.noPolisi').val(noPol);
            $('.st').val(st);
            $('.ket').val(ket);
            // Call Modal Edit
            $('#modalEdit').modal('show');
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
        $('.btnOut').on('click',function(){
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
            $('#modalOut').modal('show');
        });
        $('.btnDel').on('click',function(){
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
            $('#modalDel').modal('show');
        });
        $('#tabelData').DataTable();
    });

</script>
<?= $this->endSection() ?>