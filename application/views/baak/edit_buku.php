<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Data Buku</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('dashboard/proses_edit_buku'); ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="kode_buku" value="<?= $buku->kode_buku; ?>">

                    <div class="form-group">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" class="form-control" value="<?= $buku->judul; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="<?= $buku->penulis; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= $buku->penerbit; ?>" required>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-success btn-block">Simpan Perubahan</button>
                    <a href="<?= base_url('dashboard/data_buku'); ?>" class="btn btn-secondary btn-block">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>