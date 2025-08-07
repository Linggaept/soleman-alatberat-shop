<!--begin::Form-->
<?php
    $ship = json_decode($setting->shipping_detail);
?>
<form id="form_sosmed_panel" method="POST" class="form" action="<?= base_url('setting/setup_sosmed',true);?>">
    <!--begin::Form-->
    <div class="d-flex flex-stack bg-primary rounded-3 p-6 mb-10 w-100" style="min-height : 150px">
        <!--begin::Content-->
        <div class="fs-6 fw-bold text-white">
            <span class="d-block mb-5">Provinsi</span>
            <span class="d-block mb-5">Kota</span>
            <span class="d-block mb-5">Kecamatan</span>
            <span class="d-block mb-5">Kelurahan / Desa</span>
        </div>
        <!--end::Content-->
        <!--begin::Content-->
        <div class="fs-6 fw-bold text-white text-end">
            <span class="d-block mb-5"><b><?= (isset($ship->province)) ? $ship->province : ' - '; ?></b></span>
            <span class="d-block mb-5"><b><?= (isset($ship->city)) ? $ship->city : ' - '; ?></b></span>
            <span class="d-block mb-5"><b><?= (isset($ship->district)) ? $ship->district : ' - '; ?></b></span>
            <span class="d-block mb-5"><b><?= (isset($ship->subdistrict)) ? $ship->subdistrict : ' - '; ?></b></span>
        </div>
        <!--end::Content-->
    </div>
    <button class="btn btn-border-primary w-100 py-5" type="button" onclick="form_shipping()" data-bs-toggle="modal" data-bs-target="#kt_modal_shipping">Setting Alamat Toko / Gudang</button>
</form>
<!--end::Form-->