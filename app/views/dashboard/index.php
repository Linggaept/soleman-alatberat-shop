<section class="hero py-5">
    <div class="container">
        <div class="position-relative">
            <div class="w-100 first-banner" style="background-image : url('<?= image_check('excavator.jpg','default'); ?>')"></div>
            <div class="w-100 h-100 position-absolute d-flex justify-content-center align-items-center flex-column" style="top : 0px;left : 0px">
                
                <h3 class="text-white text-center text-banner">Telusuri Produk Kami</h3>
                <form method="GET" action="<?= base_url('product'); ?>" class="input-group main-search">
                     <!--begin::Input-->
                    <input type="search" name="search" class="form-control form-control-solid" placeholder="Cari produk" autocomplete="off" />
                    <!--end::Input-->
                    <button type="submit" class="btn btn-warning"><i class="fa-solid fa-magnifying-glass fs-2"></i></button>
                </form>
               
            </div>
        </div>

        <?php if($category) : ?>
        <div class="card w-100 shadow mt-10">
            <div class="card-body my-5">
                <div class="row">
                    <?php foreach($category AS $row) : ?>
                    <div class="col-lg-3 col-md-3 col-sm-6 my-5">
                        <a href="<?= base_url('product').'?'.urlencode('id_category[]').'='.$row->id_category ?>" class="w-100 d-flex justify-content-center align-items-center flex-column cursor-pointer hovering-category">
                            <div class="w-50px h-50px rounded-circle bg-primary d-flex justify-content-center align-items-center mb-2 rounded-icon">
                                <i class="fa-solid fa-tags fs-2x text-white"></i>
                            </div>
                            
                            <span class="fs-3 text-primary fw-semibold"><?= $row->name; ?></span>
                        </a>
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
        <?php endif;?>


        <div class="d-flex flex-row-fluid mb-10 mb-xl-0 mt-10">
            <!--begin::Pos food-->
            <div class="card card-flush card-p-0 shadow-none bg-transparent border-0 w-100">
                <!--begin::Body-->
                <div class="card-body">
                    <!--begin::Wrapper-->
                    <div class="row">
                        <?php if($product) : ?>
                        <?php foreach($product AS $row) :?>
                        <div class="col-md-3 col-lg-3 col-sm-12 my-4 d-flex justify-content-center align-items-center">
                             <!--begin::Card-->
                            <a role="button" onclick="detail_product(<?= $row->id_product; ?>)" data-bs-target="#modalDetailProduct" data-bs-toggle="modal" class="card cursor-pointer card-flush flex-row-fluid p-6 pb-5 hover-product" style="width : 250px">
                                <!--begin::Body-->
                                <div class="card-body text-center d-flex justify-content-center align-items-center flex-column">
                                    <!--begin::Food img-->
                                    <div class="w-100 background-partisi mb-3 rounded" style="background-image : url('<?= image_check($row->image,'product') ?>');height : 200px"></div>
                                    <!--end::Food img-->
                                    <!--begin::Info-->
                                    <div class="mb-2">
                                        <!--begin::Title-->
                                        <div class="text-center">
                                            <span class="text-hvr fw-bold text-gray-800 cursor-pointer text-hover-primary fs-3 fs-xl-1"><?= $row->name; ?></span>
                                            <span class="text-hvr text-gray-500 fw-semibold d-block fs-6 mt-n1"><?= $row->category; ?></span>
                                        </div>
                                        <!--end::Title-->
                                    </div>
                                    <!--end::Info-->
                                    <!--begin::Total-->
                                    <span class="text-success text-end fw-bold fs-2">Rp. <?= number_format($row->price,0,',','.') ?></span>
                                    <!--end::Total-->
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Card-->
                        </div>
                        <?php endforeach;?>
                        <?php else : ?>
                             <div class="col-md-12 card rounded shadow mx-2 w-100 d-flex justify-content-center align-items-center flex-column">
                                <div class="w-250px h-250px background-partisi-contain" style="background-image : url('<?= image_check('empty.svg','default'); ?>')"></div>
                                <h2 class="text-primary fw-bold fs-1 text-center mw-350px">Tidak ada produk</h2>
                                <p class="text-muted fw-semibold fs-5 text-center mw-400px">Tidak ada produk ditemukan! Silahkan gunakan pencarian lain atau hubungi admin jika terjadi kesalahan</p>
                            </div>
                        <?php endif;?>
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end: Card Body-->
            </div>
            <!--end::Pos food-->
        </div>
        
    </div>
</section>
