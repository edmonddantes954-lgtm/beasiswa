<?= $this->session->flashdata('pesan'); ?>

<div class="card">
    <div class="card-header">
        <a href="<?= base_url('penerima_beasiswa/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Penerima Beasiswa
        </a>
    </div>

    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>ID</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Beasiswa</th>
                    <th>Semester</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach($penerima as $p): ?>
                <tr class="text-center">
                    <td><?= $no++ ?></td>
                    <td><?= $p->id_penerima ?></td>
                    <td><?= $p->nim ?></td>
                    <td><?= $p->nama ?></td>
                    <td><?= $p->nama_beasiswa ?></td>
                    <td><?= $p->nama_semester ?></td>
                    <td>
                        <button data-toggle="modal" data-target="#edit<?= $p->id_penerima ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </button>

                        <a onclick="return confirm('Yakin hapus data?')"
                           href="<?= base_url('penerima_beasiswa/delete/'.$p->id_penerima) ?>"
                           class="btn btn-danger btn-sm">
                           <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit -->
<?php foreach($penerima as $p): ?>
<div class="modal fade" id="edit<?= $p->id_penerima ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Data Penerima Beasiswa</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <form method="POST" action="<?= base_url('penerima_beasiswa/edit/'.$p->id_penerima) ?>">

        <div class="modal-body">

            <div class="form-group">
                <label>NIM Mahasiswa</label>
                <select name="nim" class="form-control">
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php foreach($mahasiswa as $m): ?>
                        <option value="<?= $m->nim ?>" <?= $p->nim==$m->nim?'selected':'' ?>><?= $m->nim ?> - <?= $m->nama ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Beasiswa</label>
                <select name="id_beasiswa" class="form-control">
                    <option value="">-- Pilih Beasiswa --</option>
                    <?php foreach($beasiswa as $b): ?>
                        <option value="<?= $b->id_beasiswa ?>" <?= $p->id_beasiswa==$b->id_beasiswa?'selected':'' ?>><?= $b->nama_beasiswa ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <select name="id_semester" class="form-control">
                    <option value="">-- Pilih Semester --</option>
                    <?php foreach($semester as $s): ?>
                        <option value="<?= $s->id_semester ?>" <?= $p->id_semester==$s->id_semester?'selected':'' ?>><?= $s->nama_semester ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            <button type="reset" class="btn btn-danger btn-sm">Reset</button>
        </div>

      </form>

    </div>
  </div>
</div>
<?php endforeach; ?>
