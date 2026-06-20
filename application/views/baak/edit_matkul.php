<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Data Matakuliah</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('dashboard/proses_edit_matkul'); ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="kode_matkul" value="<?= $matkul->kode_matkul; ?>">

                    <div class="form-group">
                        <label>Nama Matakuliah</label>
                        <input type="text" name="nama_matkul" class="form-control" value="<?= $matkul->nama_matkul; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>SKS</label>
                        <input type="number" name="sks" class="form-control" value="<?= $matkul->sks; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Semester</label>
                        <input type="number" name="semester" class="form-control" value="<?= $matkul->semester; ?>" required>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-success btn-block">Simpan Perubahan</button>
                    <a href="<?= base_url('dashboard/data_matkul'); ?>" class="btn btn-secondary btn-block">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>