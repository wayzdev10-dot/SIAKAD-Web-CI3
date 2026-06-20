<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Data Dosen</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('dashboard/proses_edit_dosen'); ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="nidn" value="<?= $dosen->nidn; ?>">
                    <input type="hidden" name="foto_lama" value="<?= $dosen->foto; ?>">

                    <div class="form-group">
                        <label>Nama Dosen</label>
                        <input type="text" name="nama" class="form-control" value="<?= $dosen->nama; ?>" required>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-success btn-block">Simpan Perubahan</button>
                    <a href="<?= base_url('dashboard/data_dosen'); ?>" class="btn btn-secondary btn-block">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>