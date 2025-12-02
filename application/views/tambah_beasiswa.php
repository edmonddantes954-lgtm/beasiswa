<form action="<?= base_url('beasiswa/tambah_aksi') ?>" method="POST">

    <div class="form-group">
        <label>Nama Beasiswa</label>
        <input type="text" name="nama_beasiswa" class="form-control">
        <?= form_error('nama_beasiswa','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <div class="form-group">
        <label>Sumber Dana</label>
        <input type="text" name="sumber_dana" class="form-control">
        <?= form_error('sumber_dana','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <div class="form-group">
        <label>Jenis Potongan</label>
        <select name="jenis_potongan" class="form-control">
            <option value="">-- Pilih Jenis Potongan --</option>
            <option value="Penuh">Penuh</option>
            <option value="Nominal">Nominal</option>
            <option value="Persen">Persen</option>
        </select>
        <?= form_error('jenis_potongan','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <button type="submit" class="btn btn-primary btn-sm">
        <i class="fas fa-save"></i> Simpan
    </button>

    <button type="reset" class="btn btn-danger btn-sm">
        <i class="fas fa-trash"></i> Reset
    </button>

</form>
