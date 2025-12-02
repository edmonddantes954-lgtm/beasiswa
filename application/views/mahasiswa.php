<?= $this->session->flashdata('pesan'); ?>

<div class="card">
    <div class="card-header">
        <a href="<?= base_url('mahasiswa/tambah') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Mahasiswa
        </a>
    </div>

    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Angkatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach($mahasiswa as $mhs): ?>
                <tr class="text-center">
                    <td><?= $no++ ?></td>
                    <td><?= $mhs->nim ?></td>
                    <td><?= $mhs->nama ?></td>
                    <td><?= $mhs->prodi ?></td>
                    <td><?= $mhs->angkatan ?></td>
                    <td><?= $mhs->status_mahasiswa ?></td>
                    <td>
                        <button data-toggle="modal" data-target="#edit<?= $mhs->nim ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </button>

                        <a onclick="return confirm('Yakin hapus data?')" 
                           href="<?= base_url('mahasiswa/delete/'.$mhs->nim) ?>" 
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
<?php foreach($mahasiswa as $mhs): ?>
<div class="modal fade" id="edit<?= $mhs->nim ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Data Mahasiswa</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <form method="POST" action="<?= base_url('mahasiswa/edit/'.$mhs->nim) ?>">

        <div class="modal-body">

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $mhs->nama ?>">
            </div>

            <div class="form-group">
                <label>Prodi</label>
                <input type="text" name="prodi" class="form-control" value="<?= $mhs->prodi ?>">
            </div>

            <div class="form-group">
                <label>Angkatan</label>
                <input type="text" name="angkatan" class="form-control" value="<?= $mhs->angkatan ?>">
            </div>

            <div class="form-group">
                <label>Status Mahasiswa</label>
                <select name="status_mahasiswa" class="form-control">
                    <option <?= $mhs->status_mahasiswa=='Aktif'?'selected':'' ?>>Aktif</option>
                    <option <?= $mhs->status_mahasiswa=='Cuti'?'selected':'' ?>>Cuti</option>
                    <option <?= $mhs->status_mahasiswa=='Lulus'?'selected':'' ?>>Lulus</option>
                    <option <?= $mhs->status_mahasiswa=='DO'?'selected':'' ?>>DO</option>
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
