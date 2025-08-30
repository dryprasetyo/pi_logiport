<div class="container-fluid">
    <form class="form-inline" method="post" action="<?= base_url('simpanKendaraan'); ?>">
        <div class="row">
            <div class="form-floating mb-2">
                <input type="text" name="noPolisi" class="form-control" placeholder="No Polisi" required>
                <label for="noPolisi">No Polisi</label>
            </div>
            <div class="form-floating mb-2">
                <select class="form-select" name="type" id="type"  required>
                <?php Foreach($dataType as $row){ ?>
                    <option value=<?= $row->id; ?>><?= $row->tipeKendaraan; ?></option>
                <?php } ?>
                </select>
                <label for="type">Type Kendaraan</label>
            </div>
            <div class="form-floating mb-2">
                <select class="form-select" name="carrier" id="carrier" required>
                    <?php Foreach($dataCarrier as $row){ ?>
                        <option value=<?= $row->szCarrierId; ?>><?= $row->szName; ?></option>
                    <?php } ?>
                </select>
                <label for="carrier">Nama Perusahaan</label>
            </div>
            <div class="form-floating mb-2">
                <input type="text" name="supir" class="form-control" placeholder="Nama Supir">
                <label for="supir">Nama Supir</label>
            </div>
        </div>
        <div class="row">
            <div class="col-6"></div>
            <div class="col-6 text-end">
                <button type="submit" class="btn btn-primary btn-sm">
                    <span class="fa-solid fa-save" title="Simpan"></span> Simpan
                </button>
            </div>
        </div>
    </form>

</div>