<form action="<?= base_url('mahasiswa/tambah_aksi') ?>" method="POST">

    <div class="form-group">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control">
        <?= form_error('nim','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <div class="form-group">
        <label>Nama Mahasiswa</label>
        <input type="text" name="nama" class="form-control">
        <?= form_error('nama','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <div class="form-group">
        <label>Program Studi</label>
        <input type="text" name="prodi" class="form-control">
        <?= form_error('prodi','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <div class="form-group">
        <label>Angkatan</label>
        <input type="text" name="angkatan" class="form-control">
        <?= form_error('angkatan','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <div class="form-group">
        <label>Status Mahasiswa</label>
        <select name="status_mahasiswa" class="form-control">
            <option value="">-- Pilih Status --</option>
            <option value="Aktif">Aktif</option>
            <option value="Cuti">Cuti</option>
            <option value="Lulus">Lulus</option>
            <option value="DO">Drop Out (DO)</option>
        </select>
        <?= form_error('status_mahasiswa','<div class="text-small text-danger">','</div>'); ?>
    </div>

    <button type="submit" class="btn btn-primary btn-sm">
        <i class="fas fa-save"></i> Simpan
    </button>

    <button type="reset" class="btn btn-danger btn-sm">
        <i class="fas fa-trash"></i> Reset
    </button>

</form>
