<div class="container-fluid">
    <form class="form-inline" method="post" action="<?= base_url('s_BengkelCheckIn'); ?>">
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
                <textarea class="form-control" name="perbaikan" id="perbaikan" rows="2"></textarea>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-4">Tempat Perbaikan</div>
            <div class="col-8">
                <select class="form-select form-select-sm" name="tempatPerbaikan" id="tempatPerbaikan" required>
                    <option value="1">Internal</option>
                    <option value="2">External</option>
                    <option value="3">Asuransi</option>
                </select>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-4">Estimasi Waktu</div>
            <div class="col-2">
                <input type="text" class="form-control form-control-sm" name="estimasiHari" id="estimasiHari" placeholder="Hari" value="0" style="text-align: right;">
            </div>
            <div class="col-2">Hari</div>
            <div class="col-2">
                <input type="text" class="form-control form-control-sm" name="estimasiJam" id="estimasiJam" placeholder="Jam" value="0" style="text-align: right;">
            </div>
            <div class="col-2">Jam</div>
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