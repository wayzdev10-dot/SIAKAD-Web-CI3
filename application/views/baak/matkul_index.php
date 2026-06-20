<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Matakuliah</h1>
    <a href="<?= base_url('dashboard/tambah_matkul'); ?>" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data Matakuliah
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Kode Matakuliah</th>
                        <th>Nama Matakuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($matakuliah as $mtkl) : ?>
                        <tr>
                            <td><?= $mtkl->kode_matkul; ?></td>
                            <td><?= $mtkl->nama_matkul; ?></td>
                            <td><?= $mtkl->sks; ?></td>
                            <td><?= $mtkl->semester; ?></td>

                            <td>
                                <a href="<?= base_url('dashboard/edit_matkul/' . $mtkl->kode_matkul); ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="<?= base_url('dashboard/hapus_matkul/' . $mtkl->kode_matkul); ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>