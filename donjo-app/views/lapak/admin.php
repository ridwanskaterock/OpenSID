<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Kelola Produk</h3>
        <div class="pull-right">
            <a href="<?= site_url('lapak/tambah') ?>" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i> Tambah Produk</a>
            <a href="<?= site_url('lapak') ?>" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> Lihat Lapak</a>
        </div>
    </div>
    <div class="box-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="100">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Penjual</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($produk)): ?>
                        <?php $no = 1; foreach($produk as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php $folder = isset($desa_folder) ? $desa_folder : 'desa'; ?>
                                <img src="<?= base_url($folder . '/upload/lapak/' . $p['gambar']) ?>"
                                     onerror="this.src='<?= base_url('assets/images/404-image-not-found.jpg') ?>'"
                                     width="80" height="80" style="object-fit: cover;">
                            </td>
                            <td><?= $p['nama'] ?></td>
                            <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                            <td>
                                <?= $p['penjual'] ?><br>
                                <small><?= $p['telepon'] ?></small>
                            </td>
                            <td>
                                <a href="<?= site_url('lapak/hapus/' . $p['id']) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                   <i class="fa fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data produk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
