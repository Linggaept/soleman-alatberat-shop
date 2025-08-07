<?php
    $segment1 = uri_segment(0);
    $segment2 = uri_segment(1);
?>
<!--begin::Header-->
<div id="kt_header" class="header align-items-stretch shadow-sm" data-kt-sticky="true"
    data-kt-sticky-name="header" data-kt-sticky-offset="{default: '200px', lg: '300px'}">
    <!--begin::Container-->
    <div class="container-sm d-flex align-items-center px-lg-20 px-sm-5">
        <!--begin::Heaeder menu toggle-->
        <div class="d-flex topbar align-items-center d-lg-none ms-n2 me-3" title="Show aside menu">
            <div class="btn btn-icon btn-active-light-primary btn-custom w-30px h-30px w-md-40px h-md-40px"
                id="kt_header_menu_mobile_toggle">
                <i class="ki-duotone ki-abstract-14 fs-1">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </div>
        </div>
        <!--end::Heaeder menu toggle-->
        <!--begin::Header Logo-->
        <div class="header-logo me-5 me-md-10 flex-grow-1 flex-lg-grow-0">
            <a href="<?= base_url('dashboard'); ?>">
                <?php if(isset($setting->logo) && $setting->logo != '' && file_exists('./data/setting/'.$setting->logo)) : ?>
                <img alt="Logo" src="<?= image_check($setting->logo,'setting'); ?>" class="logo-default h-60px" />
                <?php endif;?>
                <?php if(isset($setting->logo) && $setting->logo != '' && file_exists('./data/setting/'.$setting->logo)) : ?>
                <img alt="Logo" src="<?= image_check($setting->logo,'setting'); ?>" class="logo-sticky h-60px" />
                <?php endif;?>
            </a>
        </div>
        <!--end::Header Logo-->
        <!--begin::Wrapper-->
        <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1">
            <!--begin::Navbar-->
            <div class="d-flex align-items-stretch" id="kt_header_nav">
                <!--begin::Menu wrapper-->
                <div class="header-menu align-items-stretch">
                    <!--begin::Menu-->
                    <div class="menu menu-rounded menu-column menu-lg-row menu-state-primary my-5 my-lg-0 align-items-stretch px-2 px-lg-0" id="#kt_header_menu" data-kt-menu="true">
                        <!--begin:Menu item-->
                        <div class="menu-item head-custom  <?= (!$segment1 || $segment1 == 'dashboard') ? 'active' : ''; ?>">
                            <!--begin:Menu link-->
                            <a href="<?= base_url('dashboard'); ?>" class="menu-link py-3 px-7 d-flex justify-content-center align-items-center flex-column">
                                <i class="fa-solid fa-house text-dark fs-2"></i>
                                <span class="menu-title fs-3 text-dark">Beranda</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <?php if(!isset($_SESSION[WEB_NAME.'_id_user']) || $_SESSION[WEB_NAME.'_id_role'] == 2) : ?>
                        <!--begin:Menu item-->
                        <div class="menu-item head-custom <?= ($segment1 == 'product') ? 'active' : ''; ?>">
                            <!--begin:Menu link-->
                            <a href="<?= base_url('product'); ?>" class="menu-link py-3 px-7 d-flex justify-content-center align-items-center flex-column">
                                <i class="fa-solid fa-pen-ruler text-dark fs-2"></i>
                                <span class="menu-title fs-3 text-dark">Produk</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <?php endif;?>

                        <?php if(isset($_SESSION[WEB_NAME.'_id_user']) && $_SESSION[WEB_NAME.'_id_role'] == 1) : ?>
                        <!--begin:Menu item-->
                        <div class="menu-item head-custom <?= ($segment1 == 'master' && $segment2 == 'user') ? 'active' : ''; ?>">
                            <!--begin:Menu link-->
                            <a href="<?= base_url('master/user'); ?>" class="menu-link py-3 px-7 d-flex justify-content-center align-items-center flex-column">
                                <i class="fa-solid fa-users text-dark fs-2"></i>
                                <span class="menu-title fs-3 text-dark">User</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item head-custom <?= ($segment1 == 'master' && $segment2 == 'category') ? 'active' : ''; ?>">
                            <!--begin:Menu link-->
                            <a href="<?= base_url('master/category'); ?>" class="menu-link py-3 px-7 d-flex justify-content-center align-items-center flex-column">
                                <i class="fa-solid fa-tags text-dark fs-2"></i>
                                <span class="menu-title fs-3 text-dark">Kategori</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <!--begin:Menu item-->
                        <div class="menu-item head-custom <?= ($segment1 == 'master' && $segment2 == 'product') ? 'active' : ''; ?>">
                            <!--begin:Menu link-->
                            <a href="<?= base_url('master/product'); ?>" class="menu-link py-3 px-7 d-flex justify-content-center align-items-center flex-column">
                                <i class="fa-solid fa-pen-ruler text-dark fs-2"></i>
                                <span class="menu-title fs-3 text-dark">Produk</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <?php endif;?>
                        <?php if(isset($_SESSION[WEB_NAME.'_id_user']) && $_SESSION[WEB_NAME.'_id_role'] == 2) : ?>
                        <!--begin:Menu item-->
                        <div class="menu-item head-custom <?= ($segment1 == 'cart') ? 'active' : ''; ?>">
                            <!--begin:Menu link-->
                            <a href="<?= base_url('cart'); ?>" class="menu-link py-3 px-7 d-flex justify-content-center align-items-center flex-column">
                                 <i class="fa-solid fa-cart-shopping text-dark fs-2"></i>
                                <span class="menu-title fs-3 text-dark">Keranjang</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <?php endif;?>



                        <?php if(isset($_SESSION[WEB_NAME.'_id_role']) && in_array($_SESSION[WEB_NAME.'_id_role'],[1])) : ?>
                        <!--begin:Menu item-->
                        <div class="menu-item head-custom <?= ($segment1 == 'report') ? 'active' : ''; ?>">
                            <!--begin:Menu link-->
                            <a href="<?= base_url('report'); ?>" class="menu-link py-3 px-7 d-flex justify-content-center align-items-center flex-column">
                                 <i class="fa-solid fa-chart-simple text-dark fs-2"></i>
                                <span class="menu-title fs-3 text-dark">Laporan</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <?php endif;?>


                        <?php if(isset($_SESSION[WEB_NAME.'_id_role']) && in_array($_SESSION[WEB_NAME.'_id_role'],[1])) : ?>
                        <!--begin:Menu item-->
                        <div class="menu-item head-custom <?= ($segment1 == 'setting' && $segment2 == 'umum') ? 'active' : ''; ?>">
                            <!--begin:Menu link-->
                            <a href="<?= base_url('setting/umum'); ?>" class="menu-link py-3 px-7 d-flex justify-content-center align-items-center flex-column">
                                 <i class="fa-solid fa-gear text-dark fs-2"></i>
                                <span class="menu-title fs-3 text-dark">Pengaturan</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                        <?php endif;?>
                        
                    </div>
                    <!--end::Menu-->
                </div>
                <!--end::Menu wrapper-->
            </div>
            <!--end::Navbar-->
            <!--begin::Toolbar wrapper-->
            <div class="topbar d-flex align-items-stretch flex-shrink-0" style="min-width : 70px;">
                <?php if(isset($_SESSION[WEB_NAME.'_id_user'])) : ?>
                <!--begin::User-->
                <div class="d-flex align-items-center me-lg-n2 ms-1 ms-lg-3"
                    id="kt_header_user_menu_toggle">
                    <!--begin::Menu wrapper-->
                    <div class="btn btn-icon btn-active-light-primary btn-custom w-40px h-40px w-md-50px h-md-50px"
                        data-kt-menu-trigger="click" data-kt-menu-attach="parent"
                        data-kt-menu-placement="bottom-end">
                        <div class="background-partisi" style="width : 50px;height : 50px;border-radius : 100%;background-image : url('<?= image_check($_SESSION[WEB_NAME.'_image'] ?? ' - ', 'user','user') ?>');"></div>
                    </div>
                    <!--begin::User account menu-->
                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"
                        data-kt-menu="true">
                        <!--begin::Menu item-->
                        <div class="menu-item px-3">
                            <div class="menu-content d-flex align-items-center px-3">
                                <!--begin::Avatar-->
                                <div class="symbol symbol-50px me-5">
                                        <div class="background-partisi" style="width : 50px;height : 50px;border-radius : 100%;background-image : url('<?= image_check($_SESSION[WEB_NAME.'_image'] ?? ' - ', 'user','user') ?>');"></div>
                                </div>
                                <!--end::Avatar-->
                                <!--begin::Username-->
                                <div class="d-flex flex-column">
                                    <div class="fw-bold d-flex align-items-center fs-5"><?= $_SESSION[WEB_NAME.'_name'] ?? ' - '; ?>
                                    </div>
                                    <a href="#" class="fw-semibold text-muted text-hover-primary fs-7"><?= $_SESSION[WEB_NAME.'_email'] ?? ' - '; ?></a>
                                </div>
                                <!--end::Username-->
                            </div>
                        </div>
                        <!--end::Menu item-->
                        <!--begin::Menu separator-->
                        <div class="separator my-2"></div>
                        <!--end::Menu separator-->
                        <!--begin::Menu item-->
                        <div class="menu-item px-5">
                            <a href="<?= base_url('profile'); ?>" class="menu-link px-5 <?= ($segment1 == 'profile') ? 'active' : ''; ?>">Profil</a>
                        </div>
                        <!--end::Menu item-->
                        <!--end::Menu item-->
                        <?php if($_SESSION[WEB_NAME.'_id_role'] == 2) : ?>
                        <!--begin::Menu item-->
                        <div class="menu-item px-5">
                            <a href="<?= base_url('report'); ?>" class="menu-link px-5 <?= ($segment1 == 'report') ? 'active' : ''; ?>">Riwayat Transaksi</a>
                        </div>
                        <!--end::Menu item-->
                        <?php endif;?>
                        <!--begin::Menu separator-->
                        <!--begin::Menu separator-->
                        <div class="separator my-2"></div>
                        <!--end::Menu separator-->
                        <!--begin::Menu item-->
                        <div class="menu-item px-5">
                            <a href="<?= base_url('logout') ?>" onclick="confirm_alert(this,event,'Apakah anda yakin akan meninggalkan sistem?')" class="menu-link px-5">Keluar</a>
                        </div>
                        <!--end::Menu item-->
                    </div>
                    <!--end::User account menu-->
                    <!--end::Menu wrapper-->
                </div>
                <!--end::User -->
                <?php else : ?>
                    <div class="h-100 d-flex justify-content-center align-items-center">
                        <button type="button" data-bs-target="#modalLogin" data-bs-toggle="modal" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket me-2"></i>Login</button>
                    </div>
                    
                <?php endif;?>
                <!--begin::Aside mobile toggle-->
                <!--end::Aside mobile toggle-->
            </div>
            <!--end::Toolbar wrapper-->
        </div>
        <!--end::Wrapper-->

    </div>
    <!--end::Container-->
</div>
<!--end::Header-->