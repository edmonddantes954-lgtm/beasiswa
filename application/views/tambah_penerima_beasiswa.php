<form action="<?= base_url('penerima_beasiswa/tambah_aksi') ?>" method="POST">

    <div class="form-group">
        <label>NIM Mahasiswa</label>
        <select name="nim" class="form-control">
            <option value="">-- Pilih Mahasiswa --</option>
            <?php foreach($mahasiswa as $m): ?>
                <option value="<?= $m->nim ?>"><?= $m->nim ?> - <?= $m->nama ?></option>
            <?php endforeach; ?>
        </select>
        <?= form_error('nim','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <div class="form-group">
        <label>Beasiswa</label>
        <select name="id_beasiswa" class="form-control">
            <option value="">-- Pilih Beasiswa --</option>
            <?php foreach($beasiswa as $b): ?>
                <option value="<?= $b->id_beasiswa ?>"><?= $b->nama_beasiswa ?></option>
            <?php endforeach; ?>
        </select>
        <?= form_error('id_beasiswa','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <div class="form-group">
        <label>Semester</label>
        <select name="id_semester" class="form-control">
            <option value="">-- Pilih Semester --</option>
            <?php foreach($semester as $s): ?>
                <option value="<?= $s->id_semester ?>"><?= $s->nama_semester ?></option>
            <?php endforeach; ?>
        </select>
        <?= form_error('id_semester','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <button type="submit" class="btn btn-primary btn-sm">
        <i class="fas fa-save"></i> Simpan
    </button>

    <button type="reset" class="btn btn-danger btn-sm">
        <i class="fas fa-trash"></i> Reset
    </button>

</form>
