<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->
<?php include 'partials/head.php'; ?>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled">
    
    <!--begin::Main-->
    <!--begin::Root-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Page-->
        <div class="page d-flex flex-row flex-column-fluid">
            <!--begin::Wrapper-->
            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                <?php include 'partials/navbar.php'; ?>

                <!--begin::Container-->
                <div id="kt_content_container" class="d-flex flex-column-fluid align-items-start container-xxl">
                    <!--begin::Post-->
                    <div class="content flex-row-fluid" id="kt_content">
                        <?= $content;?>
                    </div>
                    <!--end::Post-->
                </div>
                <!--end::Container-->
                <?php include 'partials/footer.php'; ?>
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>

    <?php include_once __DIR__ . '/../global_extension/loading_modal.php'; ?>
    <?php include_once __DIR__ . '/../global_extension/modal_embed.php'; ?>
    <!--end::Root-->
    <?php include 'partials/script.php'; ?>
</body>
<!--end::Body-->

</html>