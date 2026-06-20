<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow mb-4" style="border-radius: 12px;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-plus"></i> Tambah Data Matakuliah</h6>
            </div>
            <div class="card-body">
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger small">
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('dashboard/proses_tambah_matkul'); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="small">Kode Mata Kuliah</label>
                        <input type="text" name="kode_matkul" class="form-control" placeholder="Masukkan Kode Mata Kuliah" required>
                    </div>

                    <div class="form-group">
                        <label class="small">Nama Matakuliah</label>
                        <input type="text" name="nama_matkul" class="form-control" placeholder="Masukkan Nama Matakuliah" required>
                    </div>

                    <div class="form-group">
                        <label class="small">SKS</label>
                        <input type="text" name="sks" class="form-control" placeholder="Masukkan SKS" required>
                    </div>

                    <div class="form-group">
                        <label class="small">Semester</label>
                        <input type="text" name="semester" class="form-control" placeholder="Masukkan Semester" required>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-save"></i> Simpan Data Mahasiswa
                    </button>
                    <a href="<?= base_url('dashboard/data_mahasiswa'); ?>" class="btn btn-secondary btn-block">
                        Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>