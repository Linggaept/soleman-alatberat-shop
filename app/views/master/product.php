<section class="hero py-5">
    <div class="container">

        <!-- TABLE -->
        <!--begin::Row-->
        <div class="row gx-5 gx-xl-10 mb-xl-10">
            <div class="card mb-5 mb-xl-8 mt-10">
                <div class="d-flex flex-stack flex-wrap ms-10 mt-10">
                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column align-items-start">
                        <!--begin::Title-->
                        <h1 class="d-flex text-dark fw-bold m-0 fs-3">Tabel Produk</h1>
                        <!--end::Title-->
                        <!--begin::Breadcrumb-->
                        <ul class="breadcrumb breadcrumb-dot fw-semibold text-gray-600 fs-7">
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-gray-600">
                                <a class="text-gray-600 text-hover-primary">Master</a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-gray-600">Produk</li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                    </div>
                    <!--end::Page title-->
                </div>
                <!--begin::Body-->
                <!--begin::Header-->
                <div class="card-header border-0 pt-5">
                    
                    <!--begin::Card title-->
                    <div class="card-title">
                        <!--begin::Search-->
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" class="form-control form-control-solid w-250px ps-12 search-datatable" placeholder="Cari"  />
                        </div>
                        <!--end::Search-->
                    </div>
                    <!--end::Card title-->
                    <div class="card-toolbar">
                        <div class="d-flex justify-content-end me-3">
                            <!--begin::Filter-->
                            <button type="button" class="btn btn-sm btn-secondary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                <i class="ki-duotone ki-filter fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>Penyaringan
                            </button>
                            <!--begin::Menu 1-->
                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                                <!--begin::Header-->
                                <div class="px-7 py-5">
                                    <div class="fs-5 text-dark fw-bold">Pilih Penyaringan</div>
                                </div>
                                <!--end::Header-->
                                <!--begin::Separator-->
                                <div class="separator border-gray-200"></div>
                                <!--end::Separator-->
                                <!--begin::Content-->
                                <div class="px-7 py-5">
                                    <!--begin::Input group-->
                                    <div class="mb-5">
                                        <label class="form-label fs-6 fw-semibold">Status</label>
                                        <select id="filter_status" class="form-select form-select-solid filter-input table-filter" data-control="select2" data-placeholder="Pilih Status">
                                            <option value="all">Semua</option>
                                            <option value="Y">Aktif</option>
                                            <option value="N">Tidak Aktif</option>
                                        </select>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="mb-10">
                                        <label class="form-label fs-6 fw-semibold">Kategori</label>
                                        <select id="filter_category" class="form-select form-select-solid filter-input table-filter" data-control="select2" data-placeholder="Pilih Kategori">
                                            <option value="all">Semua</option>
                                            <?php foreach($category AS $row): ?>
                                                <option value="<?= $row->id_category; ?>"><?= $row->name; ?></option>
                                            <?php endforeach;?>
                                        </select>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Actions-->
                                    <div class="d-flex justify-content-end">
                                        <button type="button" onclick="filter_apply()" class="btn btn-primary fw-semibold px-6">Terapkan</button>
                                    </div>
                                    <!--end::Actions-->
                                </div>
                                <!--end::Content-->
                            </div>
                            <!--end::Menu 1-->
                            <!--end::Filter-->  
                        </div>
                        <!--end::Toolbar-->
                        <!--begin::Add product-->
                        <button type="button" class="btn btn-sm btn-primary" onclick="tambah_data()" data-bs-toggle="modal" data-bs-target="#kt_modal_product">
                            <i class="ki-duotone ki-plus fs-2"></i>Tambah Produk</button>
                        <!--end::Add product-->
                    </div>
                </div>
                <!--end::Header-->
                    <!--begin::Card body-->
                <div class="card-body table-responsive pt-0">
                    <!--begin::Table-->
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="table_product" data-url="<?= base_url('table/product'); ?>">
                        <thead>
                            <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                <th class="min-w-10px pe-2" data-orderable="false" data-searchable="false">No</th>
                                <th class="min-w-200px">Nama Produk</th>
                                <th class="min-w-150px">Kategori</th>
                                <th class="min-w-200px" data-orderable="false" data-searchable="false">Gambar</th>
                                <th class="min-w-150px">Harga</th>
                                <th class="min-w-100px text-center">Status</th>
                                <th class="text-end min-w-70px" data-orderable="false" data-searchable="false">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-600">
                        </tbody>
                    </table>
                    <!--end::Table-->
                </div>
                <!--end::Card body-->
            </div>
        </div>
        <!--end::Row-->
    </div>
</section>

<!-- Modal Tambah product -->
<div class="modal fade" id="kt_modal_product"  data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-800px">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="title_modal" data-title="Edit Produk|Tambah Produk"></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body mx-5 mx-xl-15 my-7">
                <!--begin::Form-->
                <form id="form_product" class="form" action="<?= base_url('master/insert_product',true) ?>" method="POST" enctype="multipart/form-data">
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column me-n7 pe-7" id="#">
                        
                        <!--begin::Input group-->
                        <div class="fv-row mb-7 d-flex justify-content-center align-items-center flex-column">
                            <!--begin::Label-->
                            <label class="required d-block fw-semibold fs-6 mb-5">Gambar</label>
                            <!--end::Label-->
                            <!--begin::Image input-->
                            <div class="image-input background-partisi" data-kt-image-input="true" style="background-image: url('<?= image_check('default.jpg','default') ?>')">
                                <!--begin::Image preview wrapper-->
                                <div id="display_image" class="image-input-wrapper w-200px h-200px background-partisi" style="background-image: url('<?= image_check('default.jpg','default') ?>')"></div>
                                <!--end::Image preview wrapper-->

                                <!--begin::Edit button-->
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="Edit Data">
                                    <i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>

                                    <!--begin::Inputs-->
                                    <input type="file"  id="product_file" name="image" accept=".png, .jpg, .jpeg, .jfif" />
                                    <input type="hidden" name="avatar_remove" />
                                    <input type="hidden" name="name_image">
                                    <!--end::Inputs-->
                                </label>
                                <!--end::Edit button-->

                                <!--begin::Cancel button-->
                                <span class="hps_foto btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow hps_image" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="Batal">
                                    <i class="ki-outline ki-cross fs-3"></i>
                                </span>
                                <!--end::Cancel button-->

                                <!--begin::Remove button-->
                                <span class="hps_foto btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow hps_image" data-kt-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="Hapus Data">
                                    <i class="ki-outline ki-cross fs-3"></i>
                                </span>
                                <!--end::Remove button-->
                            </div>
                            <!--end::Image input-->
                            <!--begin::Hint-->
                            <div class="form-text">Tipe: png, jpg, jpeg.</div>
                            <!--end::Hint-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7" id="req_name">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">Nama Produk</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" name="name" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="Masukkan Nama Produk" autocomplete="off" />
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="fv-row mb-7" id="req_id_category">
                            <!--begin::Label-->
                            <label id="label_id_category" class="id_category required fw-semibold fs-6 mb-2">Kategori</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id="select_id_category" name="id_category" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Kategori">
                                <option value="">Pilih Kategori</option>
                                <?php foreach($category AS $row): ?>
                                    <option value="<?= $row->id_category; ?>"><?= $row->name; ?></option>
                                <?php endforeach;?>
                            </select>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="fv-row mb-7" id="req_weight">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">Bobot / Berat</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <div class="input-group">
                                <input type="number" name="weight" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="Masukkan Berat / Bobot" autocomplete="off" />
                                <span class="input-group-text" id="gram-crime">Gram</span>
                            </div>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="fv-row mb-7" id="req_price">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">Harga</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <!--begin::Input-->
                            <div class="input-group">
                                <span class="input-group-text" id="rupiah-crime">Rp. </span>
                                <input type="text" id="siuang" onkeyup="matauang(this,'#real_value')" class="form-control mb-3 mb-lg-0" placeholder="Masukkan Harga" autocomplete="off" aria-describedby="rupiah-crime"/>
                            </div>
                            <input type="hidden" name="price" id="real_value">
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="fv-row mb-7" id="req_description">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">Deskripsi</label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <textarea name="description" class="form-control form-control-solid mb-3 mb-lg-0" id="description" placeholder="Masukkan Deskripsi Produk" cols="30" rows="10"></textarea>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->


                        <!--begin::Input group-->
                        <input type="hidden" name="id_product">

                    </div>
                    <!--end::Scroll-->
                    <!--begin::Actions-->
                    <div class="text-center pt-15">
                        <button type="button" id="submit_product" data-editor="description" onclick="submit_form(this,'#form_product')" class="btn btn-primary">
                            <span class="indicator-label">Simpan</span>
                        </button>
                    </div>
                    <!--end::Actions-->
                </form>
                <!--end::Form-->
            </div>
        </div>
    </div>
</div>