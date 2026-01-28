<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Tambah Produk Baru</h3>
        <div class="pull-right">
            <a href="<?= site_url('lapak/admin') ?>" class="btn btn-sm btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <div class="box-body">
        <?= form_open_multipart('lapak/simpan', ['class' => 'form-horizontal']) ?>

            <div class="form-group">
                <label class="col-sm-2 control-label">Nama Produk</label>
                <div class="col-sm-8">
                    <input type="text" name="nama" class="form-control" required placeholder="Contoh: Kripik Singkong">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Harga (Rp)</label>
                <div class="col-sm-4">
                    <input type="number" name="harga" class="form-control" required placeholder="Contoh: 15000">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Deskripsi</label>
                <div class="col-sm-8">
                    <textarea name="deskripsi" class="form-control" rows="4" required placeholder="Jelaskan detail produk..."></textarea>
                </div>
            </div>

            <hr>
            <h4>Data Penjual</h4>

            <div class="form-group">
                <label class="col-sm-2 control-label">Nama Penjual</label>
                <div class="col-sm-6">
                    <input type="text" name="penjual" class="form-control" required placeholder="Nama Anda / Toko">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">No. Telepon / WA</label>
                <div class="col-sm-4">
                    <input type="text" name="telepon" class="form-control" required placeholder="Contoh: 08123456789">
                    <p class="help-block">Pastikan nomor terdaftar di WhatsApp.</p>
                </div>
            </div>

            <hr>

            <div class="form-group">
                <label class="col-sm-2 control-label">Foto Produk</label>
                <div class="col-sm-6">
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <p class="help-block">Format: JPG, PNG, GIF. Maksimal 2MB.</p>
                </div>
            </div>

            <div class="box-footer">
                <div class="col-sm-offset-2 col-sm-10">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Produk</button>
                </div>
            </div>

        <?= form_close() ?>
    </div>
</div>
