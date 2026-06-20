<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow mb-4" style="border-radius: 12px;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-book"></i> Tambah Data Buku</h6>
            </div>
            <div class="card-body">
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger small">
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('dashboard/proses_tambah_buku'); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="small">Kode Buku</label>
                        <input type="text" name="kode_buku" class="form-control" placeholder="Masukkan Kode Buku" required>
                    </div>

                    <div class="form-group">
                        <label class="small">Judul Buku</label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan Judul Buku" required>
                    </div>

                    <div class="form-group">
                        <label class="small">Penulis</label>
                        <input type="text" name="penulis" class="form-control" placeholder="Masukkan Penulis" required>
                    </div>

                    <div class="form-group">
                        <label class="small">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" placeholder="Masukkan Penerbit" required>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-save"></i> Simpan Data Buku
                    </button>
                    <a href="<?= base_url('dashboard/data_buku'); ?>" class="btn btn-secondary btn-block">
                        Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>