<form action="<?= base_url('dashboard/ongkir_setup',true) ?>" method="POST" enctype="multipart/form-data" id="form_alamat" class="row">
    <div class="col-md-12 col-lg-12 col-sm-12" id="form_address">
        <!--begin::Form-->
        <div class="d-flex flex-stack bg-primary rounded-3 p-6 mb-10 w-100" style="min-height : 150px">
            <!--begin::Content-->
            <div class="fs-6 fw-bold text-white">
                <span class="d-block mb-5">Total Produk</span>
                <span class="d-block mb-5">Total Pembelian</span>
                <span class="d-block mb-5">Total Berat</span>
            </div>
            <!--end::Content-->
            <!--begin::Content-->
            <div class="fs-6 fw-bold text-white text-end">
                
                <span class="d-block mb-5"><?= number_format($total_produk,0,',','.'); ?> Produk</span>
                <span class="d-block mb-5"><?= number_format($total_buy,0,',','.'); ?> Unit</span>
                <span class="d-block mb-5"><?= number_format($total_weight,0,',','.'); ?> Gram</span>
            </div>
            <!--end::Content-->
        </div>
        <div class="form">
            <!--begin::Scroll-->
            <input type="hidden" id="total_weight" name="total_weight" value="<?= $total_weight; ?>">
            <div class="d-flex flex-column me-n7 pe-7" id="#">
                <!--begin::Input group-->
                <div class="fv-row mb-7" id="req_id_province">
                    <!--begin::Label-->
                    <label id="label_id_province" class="required fw-semibold fs-6 mb-2">Provinsi</label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <select id="select_id_province" name="id_province" onchange="set_city(this,<?= (isset($shipping_code[1])) ? $shipping_code[1] : 0; ?>)" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Provinsi">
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
                <div class="fv-row mb-7" id="req_id_city">
                    <!--begin::Label-->
                    <label id="label_id_city" class="required fw-semibold fs-6 mb-2">Kota</label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <select id="select_id_city" name="id_city" onchange="set_district(this,<?= (isset($shipping_code[2])) ? $shipping_code[2] : 0; ?>)" class="form-select form-select-solid" data-control="select2">

                    </select>
                    <!--end::Input-->
                </div>
                <!--end::Input group-->

                <!--begin::Input group-->
                <div class="fv-row mb-7" id="req_id_district">
                    <!--begin::Label-->
                    <label id="label_id_district" class="required fw-semibold fs-6 mb-2">Kecamatan</label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <select id="select_id_district" name="id_district" onchange="set_subdistrict(this,<?= (isset($shipping_code[3])) ? $shipping_code[3] : 0; ?>)" class="form-select form-select-solid" data-control="select2">

                    </select>
                    <!--end::Input-->
                </div>
                <!--end::Input group-->

                <!--begin::Input group-->
                <div class="fv-row mb-7" id="req_id_subdistrict">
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
                <div class="fv-row mb-7" id="req_address">
                    <!--begin::Label-->
                    <label class="required fw-semibold fs-6 mb-2">Alamat Lengkap</label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <textarea name="address" class="form-control form-control-solid mb-3 mb-lg-0" id="address" placeholder="Masukkan Alamat Lengkap" cols="30" rows="2"><?= $address; ?></textarea>
                    <!--end::Input-->
                </div>
                <!--end::Input group-->


                <!--begin::Input group-->
                <input type="hidden" name="province" id="province">
                <input type="hidden" name="city" id="city">
                <input type="hidden" name="district" id="district">
                <input type="hidden" name="subdistrict" id="subdistrict">

                <input type="hidden" name="code" id="code">
                <input type="hidden" name="name" id="name">
                <input type="hidden" name="service" id="service">
                <input type="hidden" name="cost" id="cost">
                <input type="hidden" name="etd" id="etd">
                <input type="hidden" name="description" id="description">

            </div>
            <!--end::Scroll-->
            <!--begin::Actions-->
            <div class="text-center pt-15">
                <button type="button" id="submit_address" data-loader="big" onclick="submit_form(this,'#form_alamat')" class="btn btn-primary">
                    <span class="indicator-label">Simpan</span>
                </button>
            </div>
            <!--end::Actions-->
        </div>
        <!--end::Form-->
    </div>
    <div class="col-md-5 col-lg-5 col-sm-12 d-none" id="list_expedisi" style="overflow-y : auto;max-height : 700px">
        
    </div>
</form>
