<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Detail Produk</h3>
        <div class="pull-right">
            <a href="<?= site_url('lapak') ?>" class="btn btn-sm btn-default"><i class="fa fa-arrow-left"></i> Kembali ke Pasar</a>
        </div>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-md-5">
                <div class="thumbnail">
                    <?php $folder = isset($desa_folder) ? $desa_folder : 'desa'; ?>
                    <img src="<?= base_url($folder . '/upload/lapak/' . $p['gambar']) ?>"
                         onerror="this.src='<?= base_url('assets/images/404-image-not-found.jpg') ?>'"
                         class="img-responsive"
                         style="width: 100%;"
                         alt="<?= $p['nama'] ?>">
                </div>
            </div>
            <div class="col-md-7">
                <h2 style="margin-top: 0; font-weight: bold;"><?= $p['nama'] ?></h2>
                <h3 style="color: #e74c3c; font-weight: bold;">Rp <?= number_format($p['harga'], 0, ',', '.') ?></h3>
                <hr>

                <h4>Deskripsi:</h4>
                <p style="font-size: 16px; line-height: 1.6;"><?= nl2br($p['deskripsi']) ?></p>

                <hr>
                <div class="well">
                    <h4>Informasi Penjual</h4>
                    <p><strong>Nama:</strong> <?= $p['penjual'] ?></p>
                    <p><strong>Telepon:</strong> <?= $p['telepon'] ?></p>
                </div>

                <div style="margin-top: 20px;">
                    <?php
                        $phone = preg_replace('/^0/', '62', $p['telepon']); // Normalize 0812 -> 62812
                        $phone = preg_replace('/[^0-9]/', '', $phone); // Remove non-numeric
                        $text = urlencode("Halo, saya tertarik dengan produk *" . $p['nama'] . "* yang ada di Pasar Desa.");
                        $wa_link = "https://wa.me/{$phone}?text={$text}";
                    ?>
                    <a href="<?= $wa_link ?>" target="_blank" class="btn btn-success btn-lg btn-block">
                        <i class="fa fa-whatsapp"></i> Hubungi Penjual via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
