<?= $this->extend('layout2') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <table width="100%" class="table">
            <tr class="align-bottom">
                <td><div class="form-group">
                    <label>Tipe Kendaraan</label>
                    <select class="form-select tipe" name="tipe" id="tipe" required>
                        <option value="0">-- ALL --</option>
                        <?php Foreach($dataTipe as $row){ ?>
                            <option value=<?= $row->id; ?>><?= $row->tipeKendaraan; ?></option>
                        <?php } ?>
                    </select>
                </div></td>
                <td><div class="form-group">
                    <label>No Polisi</label>
                    <select class="form-select nopol" name="nopol" id="nopol" required>
                        <option value="0">-- ALL --</option>
                        <?php Foreach($dataKendaraan as $row){ ?>
                            <option value=<?= $row->idKendaraan; ?>><?= $row->noPolisi; ?></option>
                        <?php } ?>
                    </select>
                </div></td>
                <td><div class="form-group">
                    <label >Tanggal Awal</label>
                    <input type="date" class="form-control" name="tglAwal" id= "tglAwal" value="<?php echo $tanggal; ?>">
                </div></td>
                <td><div class="form-group">
                    <label >Tanggal Akhir</label>
                    <input type="date" class="form-control" name="tglAkhir" id= "tglAkhir" value="<?php echo $tanggal; ?>">
                </div></td>
                <td align="right"><div class="form-group">
                    <button class="btn btn-outline-primary" name="btnProcess" id="btnProcess">
                    <span class="fa-solid fa-hourglass-start " title="Check In" ></span> Proses Log</button>
                    <button class="btn btn-outline-success" name="btnProcess2" id="btnProcess2">
                    <span class="fa-solid fa-truck-arrow-right " title="Check In" ></span> Rekap Rit</button>
                    <button class="btn btn-outline-secondary" name="btnExcel" id="btnExcel" >
                    <span class="fa-solid fa-file-excel " title="Check In" ></span> To Excel</button>
                </div></td>
            </tr>
        </table>
    </div>
    <div class="row justify-content-md-center text-center">
        <div id = "loading" style="display: none;">
            <img src="<?= base_url('Loading_tr.gif');?>" alt="Loading..." />
        </div>
        <div id="dataGate" name="dataGate"></div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        console.log('noPol');
        $('#tipe').on('change',function(){
            var tipe = $('#tipe').val();
            console.log(tipe);
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('getNopol'); ?>",
                data: {tipe:tipe},
                cache:false,
                success: function(data){
                    $('#nopol').html(data);
                }
            });
        });
        $('#nopol').on('change',function(){
            var nopol = $('#nopol').val();
            console.log(nopol);
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('getTipe'); ?>",
                data: {idKendaraan:nopol},
                cache:false,
                success: function(data){
                    $('#tipe').html(data);
                }
            });
        });
		$('#btnProcess').on('click',function(){
            var tAwal = $('#tglAwal').val();
            var tAkhir = $('#tglAkhir').val();
            var tipe = $('#tipe').val();
            var idKendaraan = $('#nopol').val();
            console.log(idKendaraan + ' ' + tAwal + ' ' + tAkhir);
            $('#loading').show();
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('prosesRekap'); ?>",
                data: {tAwal:tAwal, tAkhir:tAkhir, idKendaraan:idKendaraan, tipe:tipe},
                cache:false,
                success: function(data){
                    $('#loading').hide();
                    $('#dataGate').html(data);
                    document.frm.add.disabled=false;
                }
	        });
        });
        $('#btnProcess2').on('click',function(){
            var tAwal = $('#tglAwal').val();
            var tAkhir = $('#tglAkhir').val();
            var tipe = $('#tipe').val();
            var idKendaraan = $('#nopol').val();
            console.log(idKendaraan + ' ' + tAwal + ' ' + tAkhir);
            $('#loading').show();
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('prosesRekapRit'); ?>",
                data: {tAwal:tAwal, tAkhir:tAkhir, idKendaraan:idKendaraan, tipe:tipe},
                cache:false,
                success: function(data){
                    $('#loading').hide();
                    $('#dataGate').html(data);
                    document.frm.add.disabled=false;
                }
            });
        });
        $('#btnExcel').click(function(){
            var tAwal = $('#tglAwal').val();
            var tAkhir = $('#tglAkhir').val();
            var tipe = $('#tipe').val();
            var idKendaraan = $('#nopol').val();
            console.log(idKendaraan);
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('prosesRekap'); ?>",
                data: {tAwal:tAwal, tAkhir:tAkhir, idKendaraan:idKendaraan, tipe:tipe},
                cache:false,
                success: function(data){
                    document.write(data);
                    fnExcelReport();
                    window.close();
                }
	        });
            
        });
        $('#tabelData').DataTable({});
        
    });
    function fnExcelReport() {
        var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
        var j = 0;
        var tab = document.getElementById('tabelData'); // id of table

        console.log(tab.rows.length);

        for (j = 0; j < tab.rows.length; j++) {
            tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
            //tab_text=tab_text+"</tr>";
        }

        tab_text = tab_text + "</table>";
        tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
        tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

        var msie = window.navigator.userAgent.indexOf("MSIE ");

        // If Internet Explorer
        if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./)) {
            txtArea1.document.open("txt/html", "replace");
            txtArea1.document.write(tab_text);
            txtArea1.document.close();
            txtArea1.focus();

            sa = txtArea1.document.execCommand("SaveAs", true, "Rekap.xls");
        } else {
            // other browser not tested on IE 11
            sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));
        }

        return sa;
    }
    
</script>
<?= $this->endSection() ?>