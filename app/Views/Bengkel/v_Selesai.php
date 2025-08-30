<div class="container-fluid">
    <form class="form-inline" method="post" action="<?= base_url('s_BengkelSelesai'); ?>">
        <div class="row mb-1">
            <div class="col-4">No Polisi</div>
            <div class="col-8">
                <input type="text" class="form-control form-control-sm" name="noPolisi" id="noPolisi" value="<?= $noPolisi; ?>" readonly>
                <input type="hidden" name="idAntrian" id="idAntrian" value="<?= $idAntrian; ?>">
                <input type="hidden" name="idKendaraan" id="idKendaraan" value="<?= $idKendaraan; ?>">
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-4">Tipe Kendaraan</div>
            <div class="col-8">
                <input type="text" class="form-control form-control-sm" name="tipeKendaraan" id="tipeKendaraan" value="<?= $jenis; ?>" readonly>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-4">Jenis Perbaikan</div>
            <div class="col-8">
                <textarea class="form-control" name="perbaikan" id="perbaikan" rows="3"><?= $perbaikan; ?></textarea>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-4">Keterangan</div>
            <div class="col-8">
                <textarea class="form-control" name="ket" id="ket" rows="2"><?= $keterangan; ?></textarea>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary btn-sm">
                    <span class="fa-solid fa-save" title="Simpan"></span> Simpan
                </button>
            </div>
        </div>
    </form>
</div>