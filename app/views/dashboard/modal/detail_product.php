<div class="w-100 row">
    <?php if(!isset($_SESSION[WEB_NAME.'_id_user'])) : ?>
    <div class="w-100 alert alert-warning mb-5">Login terlebih dahulu untuk melakukan transaksi</div>
    <?php endif;?>
    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="w-100 background-partisi mb-3 rounded" style="background-image : url('<?= image_check($result->image,'product') ?>');height : 400px"></div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="d-flex flex-column">
            <div class="mb-5 d-flex justify-content-between align-items-center">
                <span class="badge badge-primary"><?= $result->category; ?></span>
                <?php if(isset($_SESSION[WEB_NAME.'_id_user'])) : ?> 
                <form action="<?= base_url('dashboard/addCart') ?>" method="POST" id="form_add_cart">
                    <input type="hidden" name="id_product" value="<?= $result->id_product; ?>">
                    <button data-loader="big" type="button" id="button-add-cart" onclick="submit_form(this,'#form_add_cart')" class="btn btn-sm btn-success">
                        <i class="fa-solid fa-cart-plus fs-3 me-3"></i> Keranjang
                    </button>
                </form>
                
                <?php endif;?>
            </div>
            
            <h3 class="text-primary fs-1 fw-bold mb-4"><?= $result->name ?></h3>
            <span class="text-muted fw-semibold fs-3">Rp. <?= number_format($result->price,0,',','.') ?></span>
            <hr>
            <div>
                <?= $result->description; ?>
            </div>
        </div>
    </div>
</div>