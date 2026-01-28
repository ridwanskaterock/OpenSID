<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><?= $heading ?></h3>
        <div class="pull-right">
             <!-- Optional: Link to admin if needed, or keeping it hidden for general public -->
             <!-- <a href="<?= site_url('lapak/admin') ?>" class="btn btn-xs btn-success"><i class="fa fa-user"></i> Admin Lapak</a> -->
        </div>
    </div>
    <div class="box-body">
        <div class="row">
            <?php if(!empty($produk)): ?>
                <?php foreach($produk as $p): ?>
                    <div class="col-md-4 col-sm-6" style="margin-bottom: 20px;">
                        <div class="thumbnail" style="height: 100%; border: 1px solid #ddd; padding: 0;">
                            <?php
                                $folder = isset($desa_folder) ? $desa_folder : 'desa';
                                $img_url = base_url($folder . '/upload/lapak/' . $p['gambar']);
                                // Check if local file exists (optional, might slow down if checking every time, but safer)
                            ?>
                            <div style="height: 200px; overflow: hidden; background-color: #eee; position: relative;">
                                <img src="<?= $img_url ?>"
                                     onerror="this.src='<?= base_url('assets/images/404-image-not-found.jpg') ?>'"
                                     alt="<?= $p['nama'] ?>"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="caption" style="padding: 15px;">
                                <h4 style="font-size: 18px; font-weight: bold; margin-top: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= $p['nama'] ?>"><?= $p['nama'] ?></h4>
                                <p style="color: #e74c3c; font-weight: bold; font-size: 16px;">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                                <p class="text-muted" style="font-size: 12px;"><i class="fa fa-user"></i> <?= $p['penjual'] ?></p>
                                <p style="margin-top: 15px;">
                                    <a href="<?= site_url('lapak/detail/' . $p['id']) ?>" class="btn btn-primary btn-block" role="button">Lihat Detail</a>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-12">
                    <div class="alert alert-warning">
                        <h4><i class="fa fa-warning"></i> Maaf!</h4>
                        Belum ada produk yang tersedia saat ini.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
