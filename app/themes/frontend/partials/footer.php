<!--begin::Footer Section-->
<div class="mb-0 mt-10">
    <!--begin::Curve top-->
    <div class="landing-curve landing-dark-color">
        <svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z" fill="currentColor"></path>
        </svg>
    </div>
    <!--end::Curve top-->
    <!--begin::Wrapper-->
    <div class="landing-dark-bg pt-20">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Row-->
            <div class="row py-10 py-lg-20">
                <?php if($setting->logo_white || $setting->meta_description || $setting->meta_address) : ?>
                <div class="col-lg-6">
                    <!--begin::Logo-->
                    <?php if(isset($setting->logo_white) && $setting->logo_white != '' && file_exists('./data/setting/'.$setting->logo_white)) : ?>
                    <a class="mb-10" href="<?= base_url('home') ?>">
                        <img alt="Dark Logo" src="<?= image_check($setting->logo_white,'setting') ?>" class="h-40px h-md-60px" />
                    </a>
                    <?php endif;?>
                    <!--end::Logo image-->
                    <p class="text-white fs-6 mb-7 mt-7"><?= $setting->meta_description; ?></p>

                    <p class="text-white fs-6"><?= $setting->meta_address; ?></p>
                </div>
                <?php endif;?>
                <!--begin::Col-->
                <div class="col-lg-6">
                    <!--begin::Navs-->
                    <div class="d-flex justify-content-start">
                        <?php
                            $soshow = false;
                            if ($sosmed) {
                                foreach ($sosmed as $key) {
                                    if ($key->url != null && $key->url != '') {
                                        $soshow = true;
                                    }
                                }
                            }
                        ?>
                        <?php if($soshow == true) : ?>
                        <!--begin::Links-->
                        <div class="d-flex fw-semibold flex-column">
                            <!--begin::Subtitle-->
                            <h4 class="fw-bold text-gray-500 mb-6">Sosial Media</h4>
                            <!--end::Subtitle-->
                            <?php foreach($sosmed AS $row) : ?>
                                <?php if($row->url != null && $row->url != '') : ?>
                                <!--begin::Link-->
                                <a href="<?= $row->url; ?>" class="mb-6">
                                    <i class="<?= $row->icon; ?> text-white fs-2 me-3"></i>
                                    <span class="text-white opacity-50 text-hover-primary fs-5 mb-6"><?= ($row->name_sosmed) ? $row->name_sosmed : $row->name; ?></span>
                                </a>
                                <!--end::Link-->
                                <?php endif;?>
                            <?php endforeach;?>
                        </div>
                        <!--end::Links-->
                        <?php endif;?>

                        <?php if($web_email || $web_phone) : ?>
                        <!--begin::Links-->
                        <div class="d-flex fw-semibold flex-column ms-10">
                            <!--begin::Subtitle-->
                            <h4 class="fw-bold text-gray-500 mb-6">Kontak Kami</h4>
                            <!--end::Subtitle-->
                            <?php if($web_email) : ?>
                                <?php foreach($web_email AS $row) : ?>
                                <!--begin::Link-->
                                <a role="button" class="mb-6">
                                    <i class="fa-solid fa-envelope text-white fs-2 me-3"></i>
                                    <span class="text-white opacity-50 text-hover-primary fs-5 mb-6"><?= $row->email; ?></span>
                                </a>
                                <!--end::Link-->
                                <?php endforeach;?>
                            <?php endif;?>
                            <?php if($web_phone) : ?>
                                <?php foreach($web_phone AS $row) : ?>
                                <!--begin::Link-->
                                <a role="button" class="mb-6">
                                    <i class="fa-solid fa-phone text-white fs-2 me-3"></i>
                                    <span class="text-white opacity-50 text-hover-primary fs-5 mb-6"><?= ($row->name != '') ? $row->name.' | '.phone_format('0'.$row->phone) : phone_format('0'.$row->phone); ?></span>
                                </a>
                                <!--end::Link-->
                                <?php endforeach;?>
                            <?php endif;?>
                        </div>
                        <!--end::Links-->
                        <?php endif;?>
                    </div>
                    <!--end::Navs-->
                </div>
                <!--end::Col-->
                
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
        <!--begin::Separator-->
        <div class="landing-dark-separator"></div>
        <!--end::Separator-->
        <!--begin::Container-->
        <div class="container">
            <!--begin::Wrapper-->
            <div class="d-flex flex-column flex-md-row flex-stack py-7 py-lg-10">
                <!--begin::Copyright-->
                <div class="d-flex align-items-center order-2 order-md-1">
                    <!--begin::Logo-->
                    <?php if(isset($setting->icon) && $setting->icon != '' && file_exists('./data/setting/'.$setting->icon)) : ?>
                    <a href="<?= base_url('home') ?>">
                        <img alt="Icon" src="<?= image_check($setting->icon,'setting') ?>" class="h-15px h-md-20px" />
                    </a>
                    <?php endif;?>
                    <!--end::Logo image-->
                    <!--begin::Logo image-->
                    <span class="mx-5 fs-6 fw-semibold text-gray-600 pt-1" href="<?= base_url() ?>">&copy; 2025 <?= $setting->meta_title ?></span>
                    <!--end::Logo image-->
                </div>
                <!--end::Copyright-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Wrapper-->
</div>
<!--end::Footer Section-->


<?php if (!isset($_SESSION[WEB_NAME . '_id_user']) || $_SESSION[WEB_NAME . '_id_user'] == '') : ?>
<div class="modal fade" id="modalLogin" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true" aria-labelledby="modalLoginLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" id="width_modal_auth">
        <div class="modal-content rounded">
            <div class="modal-body position-relative">
                <div class="w-100 position-absolute d-flex justify-content-end align-items-center px-10 pt-6" style="left: 0; top: 0;">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Form Login -->
                <form id="formLogin" method="POST" action="<?= base_url('auth/login'); ?>" class="pt-5 px-10">
                    <div class="mb-3 text-center">
                        <h2 class="form-label fs-1 text-primary">Login</h2>
                    </div>

                    <div class="mb-3" id="req_login_username">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan username Anda" autocomplete="off" autofocus>
                    </div>

                    <div class="mb-3 position-relative" id="req_login_password">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan kata sandi Anda" autocomplete="off">
                            <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                <i class="fa-solid fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <button type="button" id="button_login" onclick="submit_form(this,'#formLogin')" class="btn btn-primary w-100">Masuk</button>

                    <div class="text-center mt-3">
                        <p>Belum memiliki akun? <a role="button" onclick="toAuth('#formRegister','#formLogin')" class="text-primary">Daftar sekarang</a></p>
                    </div>
                </form>

                <!-- Form Register -->
                <form id="formRegister" class="pt-5 px-10 d-none" method="POST" action="<?= base_url('auth/register'); ?>">
                    <div class="mb-3 text-center">
                        <h2 class="form-label fs-1 text-primary">Daftar</h2>
                    </div>

                    <div class="mb-3" id="req_register_name">
                        <label for="register-name" class="form-label required">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" id="register-name" placeholder="Masukkan nama lengkap Anda" autocomplete="off">
                    </div>

                    <div class="mb-3" id="req_register_username">
                        <label for="register-username" class="form-label required">Username</label>
                        <input type="text" name="username" class="form-control" id="register-username" placeholder="Masukkan username anda" autocomplete="off">
                    </div>

                    <div class="mb-3" id="req_register_email">
                        <label for="register-email" class="form-label required">Email</label>
                        <input type="text" name="email" class="form-control" id="register-email" placeholder="Masukkan alamat email Anda" autocomplete="off">
                    </div>

                    <div class="mb-3" id="req_register_phone">
                        <label for="register-phone" class="form-label required">No. Telpon</label>
                        <div class="input-group">
                            <span class="input-group-text" id="basic-addon1">+62</span>
                            <input type="number" name="phone" class="form-control" id="register-phone" placeholder="Masukkan nomor telepon Anda" autocomplete="off">
                        </div>
                    </div>

                    <div class="mb-3 position-relative" id="req_register_password">
                        <label for="password2" class="form-label required">Kata Sandi</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="password" id="password2" placeholder="Masukkan kata sandi Anda" autocomplete="off">
                            <span class="input-group-text" id="togglePassword2" style="cursor: pointer;">
                                <i class="fa-solid fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 position-relative" id="req_register_repassword">
                        <label for="password3" class="form-label required">Konfirmasi Kata Sandi</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="repassword" id="password3" placeholder="Masukkan konfirmasi kata sandi Anda" autocomplete="off">
                            <span class="input-group-text" id="togglePassword3" style="cursor: pointer;">
                                <i class="fa-solid fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <button type="button" onclick="submit_form(this,'#formRegister')" id="button_register" class="btn btn-primary w-100 text-white rounded-3 shadow-sm hover-shadow">Daftar</button>

                    <div class="text-center mt-3">
                        <p>Sudah memiliki akun? <a role="button" class="text-primary" onclick="toAuth('#formLogin','#formRegister')">Login di sini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<div class="modal fade" id="modalDetailProduct" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true" aria-labelledby="modalDetailProductLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered mw-1000px">
        <div class="modal-content rounded">
            <div class="modal-body position-relative">
                <div class="w-100 position-absolute d-flex justify-content-end align-items-center px-10 pt-6" style="left: 0; top: 0;">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="pt-5 px-10" id="display_detail_product">
                    
                </div>
            </div>
        </div>
    </div>
</div>