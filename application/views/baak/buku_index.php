<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Buku</h1>
    <div>
        <a href="<?= base_url('dashboard/tambah_buku'); ?>"
            class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Buku
        </a>
        <!-- ini untuk export spreadsheet -->
        <a href="<?= site_url('dashboard/export_spreadsheet_buku'); ?>"

            class="btn btn-sm btn-success">
            <i class="fas fa-file"></i>Spreadsheet
        </a>
        
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($buku as $bk) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $bk->kode_buku; ?></td>
                            <td><?= $bk->judul; ?></td>
                            <td><?= $bk->penulis; ?></td>
                            <td><?= $bk->penerbit; ?></td>

                            <td>
                                <!-- ini untuk export pdf -->
                                <a href="<?php echo site_url('dashboard/export_pdf_buku'); ?>" class="btn btn-success btn-sm" target="_blank">
                                    <i class="fas fa-file"> Pdf</i>
                                </a>
                                <a href="<?= base_url('dashboard/edit_buku/' . $bk->kode_buku); ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="<?= base_url('dashboard/hapus_buku/' . $bk->kode_buku); ?>"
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