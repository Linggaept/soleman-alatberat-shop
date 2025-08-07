<!--begin::Javascript-->
    <script>
    
        var BASE_URL = BASEURL = '<?= base_url('',true); ?>';
        var hostUrl = "<?= assets_url('',true); ?>/admin/";
        var css_btn_confirm = 'btn btn-primary';
        var css_btn_cancel = 'btn btn-danger';
        var base_foto = '<?= image_check('notfound.jpg','default') ?>';
        var user_base_foto = '<?= image_check('user.jpg','default') ?>';
        addEventListener('keypress', function(e) {
            if (e.keyCode === 13 || e.which === 13) {
                e.preventDefault();
                return false;
            }
        });
        var div_loading = '<div class="logo-spinner-parent">\
                            <div class="logo-spinner">\
                                <img src="<?= image_check($setting->icon,'setting','blank'); ?>" alt="">\
                                <div class="logo-spinner-loader-big"></div>\
                            </div>\
                            <p id="text_loading">Tunggu sebentar...</p>\
                        </div>';
                    
    </script>
    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="<?= assets_url('admin/') ?>plugins/global/plugins.bundle.js"></script>
    <script src="<?= assets_url('admin/') ?>js/scripts.bundle.js"></script>
    <!--end::Global Javascript Bundle-->
    <!--begin::Vendors Javascript(used for this page only)-->
    <script src="<?= assets_url('public/') ?>plugins/custom/fslightbox/fslightbox.bundle.js"></script>
    <script src="<?= assets_url('public/') ?>plugins/custom/datatables/datatables_id.bundle.js"></script>
    <!--end::Vendors Javascript-->
    <script src="<?= assets_url(''); ?>/public/js/mekanik.js"></script>
    <script src="<?= assets_url(''); ?>/public/js/function.js"></script>
    <script src="<?= assets_url(''); ?>/public/js/global.js"></script>
    <script src="<?= assets_url(''); ?>/public/js/custom-datatable.js"></script>
    <!--end::Custom Javascript-->
    <!--end::Javascript-->

    <script>
        // Toggle Password Visibility
        document.querySelectorAll('[id^="togglePassword"]').forEach(toggle => {
            toggle.addEventListener('click', function () {
                const input = this.parentElement.querySelector('input');
                const icon = this.querySelector('i');
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        });

        // Switch Login <-> Register
        function toAuth(show, hide) {
            document.querySelector(hide).classList.add('d-none');
            document.querySelector(show).classList.remove('d-none');
        }
    </script>
    <?php

    if (isset($js_add) && is_array($js_add)) {
        foreach ($js_add as $js) {
            echo $js;
        }
    } else {
        echo (isset($js_add) && ($js_add != "") ? $js_add : "");
    }

    ?>