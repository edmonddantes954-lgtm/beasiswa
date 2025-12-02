<?= $this->session->flashdata('pesan'); ?>

<div class="card">
    <div class="card-header">
        <a href="<?= base_url('beasiswa/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Beasiswa
        </a>
    </div>

    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>ID</th>
                    <th>Nama Beasiswa</th>
                    <th>Sumber Dana</th>
                    <th>Jenis Potongan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach($beasiswa as $b): ?>
                <tr class="text-center">
                    <td><?= $no++ ?></td>
                    <td><?= $b->id_beasiswa ?></td>
                    <td><?= $b->nama_beasiswa ?></td>
                    <td><?= $b->sumber_dana ?></td>
                    <td><?= $b->jenis_potongan ?></td>
                    <td>
                        <button data-toggle="modal" data-target="#edit<?= $b->id_beasiswa ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </button>

                        <a onclick="return confirm('Yakin hapus data?')"
                           href="<?= base_url('beasiswa/delete/'.$b->id_beasiswa) ?>"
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
<?php foreach($beasiswa as $b): ?>
<div class="modal fade" id="edit<?= $b->id_beasiswa ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Data Beasiswa</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <form method="POST" action="<?= base_url('beasiswa/edit/'.$b->id_beasiswa) ?>">

        <div class="modal-body">

            <div class="form-group">
                <label>Nama Beasiswa</label>
                <input type="text" name="nama_beasiswa" class="form-control" value="<?= $b->nama_beasiswa ?>">
            </div>

            <div class="form-group">
                <label>Sumber Dana</label>
                <input type="text" name="sumber_dana" class="form-control" value="<?= $b->sumber_dana ?>">
            </div>

            <div class="form-group">
                <label>Jenis Potongan</label>
                <select name="jenis_potongan" class="form-control">
                    <option value="Penuh" <?= $b->jenis_potongan=='Penuh'?'selected':'' ?>>Penuh</option>
                    <option value="Nominal" <?= $b->jenis_potongan=='Nominal'?'selected':'' ?>>Nominal</option>
                    <option value="Persen" <?= $b->jenis_potongan=='Persen'?'selected':'' ?>>Persen</option>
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
