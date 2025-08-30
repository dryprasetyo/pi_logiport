<div class="container p-5">
    <div class="card">
        <div class="card-header bg-info text-white">
            <h4 class="card-title">Tambah Antrian</h4>
        </div>
        <div class="card-body">
            <form method="post" action="<?= base_url('LogHistory/simpan_antrian');?>">
                <div class="form-group">
                    <label for="">No Polisi</label>
                    <select class="form-select" name="noRek" id="noRek">
                        <option value="<?php echo $noPol; ?>"></option>
                        <?php
                            foreach($dataKendaraan as $db)
                            {
                        ?>
                            <option value="<?php echo $db['szCarId']; ?>"><?php echo $db['szNopol'] . " - " . $db['szType']; ?></option>
                        <?php
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Qty</label>
                    <input type="number" name="qty" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="">Harga Beli</label>
                    <input type="number" name="beli" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="">Harga Jual</label>
                    <input type="number" name="jual" class="form-control" required>
                </div>
                <button class="btn btn-success">Tambah Data</button>
            </form>
            
        </div>
    </div>
</div>