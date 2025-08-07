<!--begin::Authentication - Sign-in -->
<div class="d-flex flex-column flex-lg-row flex-column-fluid">
    <!--begin::Body-->
    <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12">
        <!--begin::Wrapper-->
        <div class="bg-body d-flex flex-column flex-center rounded-4 w-md-600px p-10" style="opacity : 0.97;">
            <!--begin::Content-->
            <div class="d-flex flex-center flex-column align-items-stretch h-lg-100 w-md-400px">
            <!--begin::Wrapper-->
            <div class="d-flex flex-center flex-column flex-column-fluid pb-15 pb-lg-20">
                <!--begin::Form-->
                <form class="form w-100" method="POST" novalidate="novalidate" id="form_login" action="<?= base_url('auth/login_process') ?>">
                    <!--begin::Heading-->
                    <div class="text-center mb-11">
                        <?php if($setting->logo) : ?>
                        <img class="mb-4" src="<?= image_check($setting->logo,'setting') ?>" alt="" width="150px">
                        <?php endif;?>
                        <p>Masukkan email & kata sandi untuk melanjutkan akses</p>
                        <!--end::Title-->
                    </div>
                    <!--begin::Heading-->
                    <!--begin::Input group=-->
                    <div class="fv-row mb-8" id="req_email">
                        <!--begin::Email-->
                        <input type="text" placeholder="Masukkan alamat email" name="email" autocomplete="off" class="form-control bg-transparent" />
                        <!--end::Email-->
                    </div>
                    <!--end::Input group=-->
                    <div class="fv-row mb-3" id="req_password">
                        <!--begin::Password-->
                        <input type="password" placeholder="Masukkan kata sandi" name="password" autocomplete="off" class="form-control bg-transparent" />
                        <!--end::Password-->
                    </div>
                    <!--end::Input group=-->
                    <!--begin::Submit button-->
                    <div class="d-grid mb-10">
                        <button type="submit" id="button_login" class="btn btn-primary mt-5">
                        <!--begin::Indicator label-->
                        <span class="indicator-label">Masuk</span>
                        </button>
                    </div>
                    <!--end::Submit button-->
                    <!--begin::Sign up-->
                    <!--end::Sign up-->
                </form>
                <!--end::Form-->
            </div>
            <!--end::Wrapper-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Wrapper-->
    </div>
    <!--end::Body-->
</div>
<!--end::Authentication - Sign-in-->