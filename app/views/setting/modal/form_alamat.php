<form id="form_alamat" class="form" action="<?= base_url('setting/update_shipping') ?>" method="POST" enctype="multipart/form-data">
    <!--begin::Scroll-->
    <div class="d-flex flex-column me-n7 pe-7" id="#">
        <!--begin::Input group-->
        <div class="fv-row mb-7" id="req_shipping_id_province">
            <!--begin::Label-->
            <label id="label_id_province" class="required fw-semibold fs-6 mb-2">Provinsi</label>
            <!--end::Label-->
            <!--begin::Input-->
            <select id="select_id_province" name="id_province" onchange="set_city(this)" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Provinsi">
                <option value="">Pilih Provinsi</option>
                <?php if($province['data']['meta']['code'] == 200) : ?>
                    <?php foreach($province['data']['data'] AS $row): ?>
                        <option data-name="<?= $row['name'] ?>" value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
                    <?php endforeach;?>
                <?php endif;?>
            </select>
            <!--end::Input-->
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="fv-row mb-7" id="req_shipping_id_city">
            <!--begin::Label-->
            <label id="label_id_city" class="required fw-semibold fs-6 mb-2">Kota</label>
            <!--end::Label-->
            <!--begin::Input-->
            <select id="select_id_city" name="id_city" onchange="set_district(this)" class="form-select form-select-solid" data-control="select2">
            </select>
            <!--end::Input-->
        </div>
        <!--end::Input group-->

        <!--begin::Input group-->
        <div class="fv-row mb-7" id="req_shipping_id_district">
            <!--begin::Label-->
            <label id="label_id_district" class="required fw-semibold fs-6 mb-2">Kecamatan</label>
            <!--end::Label-->
            <!--begin::Input-->
            <select id="select_id_district" name="id_district" onchange="set_subdistrict(this)" class="form-select form-select-solid" data-control="select2">
            </select>
            <!--end::Input-->
        </div>
        <!--end::Input group-->

        <!--begin::Input group-->
        <div class="fv-row mb-7" id="req_shipping_id_subdistrict">
            <!--begin::Label-->
            <label id="label_id_subdistrict" class="required fw-semibold fs-6 mb-2">Kelurahan</label>
            <!--end::Label-->
            <!--begin::Input-->
            <select id="select_id_subdistrict" name="id_subdistrict" onchange="set_name_sub(this)" class="form-select form-select-solid" data-control="select2">
            </select>
            <!--end::Input-->
        </div>
        <!--end::Input group-->

        <!--begin::Input group-->
        <input type="hidden" name="province" id="province">
        <input type="hidden" name="city" id="city">
        <input type="hidden" name="district" id="district">
        <input type="hidden" name="subdistrict" id="subdistrict">

        <input type="hidden" value="<?= (isset($ship->id_province)) ? $ship->id_province : ''; ?>" name="val_province" id="val_province">
        <input type="hidden" value="<?= (isset($ship->id_city)) ? $ship->id_city : ''; ?>" name="val_city" id="val_city">
        <input type="hidden" value="<?= (isset($ship->id_district)) ? $ship->id_district : ''; ?>" name="val_district" id="val_district">
        <input type="hidden" value="<?= (isset($ship->id_subdistrict)) ? $ship->id_subdistrict : ''; ?>" name="val_subdistrict" id="val_subdistrict">

    </div>
    <!--end::Scroll-->
    <!--begin::Actions-->
    <div class="text-center pt-15">
        <button type="button" id="submit_ongkir" data-loader="big" onclick="submit_form(this,'#form_alamat')" class="btn btn-primary">
            <span class="indicator-label">Simpan</span>
        </button>
    </div>
    <!--end::Actions-->
</form>
<!--end::Form-->