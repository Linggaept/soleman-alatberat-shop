<div class="w-100" style="height : auto">
    <?php if($result) : ?>
        <?php $no = 1;foreach($result AS $row) : $num = $no++;?>
        <label for="expedisi-<?= $num; ?>" class="expedisi-card d-flex flex-stack card rounded-3 py-2 px-2 mb-5 w-100 cursor-pointer hover-product">
            <input type="radio" class="d-none" name="ongkir" value="<?= $num; ?>" id="expedisi-<?= $num; ?>" onchange="set_expedisi_active(this,<?= $num;?>)" data-code="<?= $row['code']; ?>" data-service="<?= $row['service'] ?>" data-name="<?= $row['name'] ?>" data-cost="<?= $row['cost'] ?>" data-etd="<?= $row['etd'] ?>" data-description="<?= $row['description']; ?>">
            <div class="row w-100 mb-2">
                <div class="col-md-4 col-lg-4 col-sm-4">
                    <div class="w-100 d-flex flex-column mb-2">
                        <span class="fw-semibold fs-8 text-muted">Kode</span>
                        <span class="fw-bold fs-7 text-primary"><?= $row['code']; ?></span>
                    </div>
                </div>
                <div class="col-md-8 col-lg-8 col-sm-8">
                    <div class="w-100 d-flex flex-column mb-2">
                        <span class="fw-semibold fs-8 text-muted">Servis</span>
                        <span class="fw-bold fs-7 text-primary"><?= $row['service']; ?></span>
                    </div>
                </div>
            </div>
            <div class="w-100 d-flex flex-column ps-3 mb-2">
                <span class="fw-semibold fs-8 text-muted">Nama</span>
                <span class="fw-bold fs-7 text-primary"><?= $row['name']; ?></span>
            </div>
            <div class="w-100 d-flex flex-column ps-3 mb-2">
                <span class="fw-semibold fs-8 text-muted">Ongkos</span>
                <span class="fw-bold fs-7 text-primary">Rp. <?= number_format($row['cost'],0,',','.'); ?></span>
            </div>
            <div class="row w-100 mb-2">
                <div class="col-md-4 col-lg-4 col-sm-4 mb-2">
                    <div class="w-100 d-flex flex-column">
                        <span class="fw-semibold fs-8 text-muted">ETD</span>
                        <span class="fw-bold fs-7 text-primary"><?= ($row['etd']) ? $row['etd'] : ' - '; ?></span>
                    </div>
                </div>
                <div class="col-md-8 col-lg-8 col-sm-8 mb-2">
                    <div class="w-100 d-flex flex-column">
                        <span class="fw-semibold fs-8 text-muted">Deskripsi</span>
                        <p class="fw-bold fs-7 text-primary"><?= $row['description']; ?></p>
                    </div>
                </div>
            </div>
        </label>
        <?php endforeach;?>
    
    <?php else: ?>
        <div class="w-100 d-flex justify-content-center align-items-center flex-column">
            <div class="w-250px h-250px background-partisi-contain" style="background-image : url('<?= htmlspecialchars(image_check('empty.svg','default')); ?>')"></div>
            <h2 class="text-primary fw-bold fs-1 text-center mw-350px">Tidak ada expedisi</h2>
            <p class="text-muted fw-semibold fs-5 text-center mw-350px">Tidak ada expedisi ditemukan! Silahkan gunakan pencarian lain atau hubungi admin jika terjadi kesalahan</p>
        </div>
    <?php endif;?>
</div>