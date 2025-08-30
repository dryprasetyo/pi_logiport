<?= $this->extend('layout2') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <table width="100%" class="table">
            <tr class="align-bottom">
                <td><div class="form-group">
                    <label >Tanggal Awal</label>
                    <input type="date" class="form-control" name="tglAwal" id= "tglAwal" value="<?php echo $tanggal; ?>">
                </div></td>
                <td><div class="form-group">
                    <label >Tanggal Akhir</label>
                    <input type="date" class="form-control" name="tglAkhir" id= "tglAkhir" value="<?php echo $tanggal; ?>">
                </div></td>
                <td align="center"><div class="form-group">
                    <button class="btn btn-outline-primary" name="btnProcess" id="btnProcess">
                    <span class="fa-solid fa-hourglass-start " title="Check In" ></span> Proses</button>
                    <button class="btn btn-outline-primary" name="btnExcel" id="btnExcel" >
                    <span class="fa-solid fa-file-excel " title="Check In" ></span> To Excel</button>
                </div></td>
            </tr>
        </table>
    </div>
    <div class="row justify-content-md-center text-center">
        <div id = "loading" style="display: none;">
            <img src="<?= base_url('Loading_tr.gif');?>" alt="Loading..." />
        </div>
        <div id="dataType" name="dataType"></div>
    </div>
</div>



<script type="text/javascript">
    $(document).ready(function(){
        
		$('#btnProcess').on('click',function(){
            var tAwal = $('#tglAwal').val();
            var tAkhir = $('#tglAkhir').val();
            
            console.log(tAwal + ' ' + tAkhir);
            $('#loading').show();
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('prosesRekapTipe'); ?>",
                data: {tAwal:tAwal, tAkhir:tAkhir},
                cache:false,
                success: function(data){
                    $('#loading').hide();
                    $('#dataType').html(data);
                    document.frm.add.disabled=false;
                }
	        });
        });
        $('#btnExcel').click(function(){
            var tAwal = $('#tglAwal').val();
            var tAkhir = $('#tglAkhir').val();
            
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('prosesRekapTipe'); ?>",
                data: {tAwal:tAwal, tAkhir:tAkhir},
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