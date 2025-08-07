<?php
// Cara 2: Pakai var_dump
session_start();

?>



<style>
    #reload_pane {
        position: sticky;
        top: 110px;
        /* Sesuaikan nilai ini sesuai keinginanmu. Ini adalah jarak dari atas viewport saat elemen menjadi sticky. */
        align-self: flex-start;
        /* Penting jika parent menggunakan flexbox untuk memastikan item sticky berada di bagian atas */
    }

    #snap-midtrans {
        width: 100% !important;
    }
</style>
<section class="hero py-5">
    <div class="container">

        <!-- TABLE -->
        <!--begin::Row-->
        <div class="row mb-xl-10">
            <div class="col-md-8 col-lg-8 col-sm-12">
                <div class="card mb-5 mb-xl-8 mt-10">
                    <div class="d-flex flex-stack flex-wrap ms-10 mt-10">
                        <!--begin::Page title-->
                        <div class="page-title d-flex flex-column align-items-start">
                            <!--begin::Title-->
                            <h1 class="d-flex text-dark fw-bold m-0 fs-3">Keranjang Saya</h1>
                            <!--end::Title-->
                            <!--begin::Breadcrumb-->
                            <ul class="breadcrumb breadcrumb-dot fw-semibold text-gray-600 fs-7">
                                <!--begin::Item-->
                                <li class="breadcrumb-item text-gray-600">
                                    <a class="text-gray-600 text-hover-primary">Daftar belanja saya</a>
                                </li>
                                <!--end::Item-->
                            </ul>
                            <!--end::Breadcrumb-->
                        </div>
                        <!--end::Page title-->
                        <!--begin::Search-->
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" class="form-control form-control-solid w-200px ps-12 search-datatable me-5" placeholder="Cari" />
                        </div>
                        <!--end::Search-->
                    </div>
                    <!--begin::Body-->
                    <!--begin::Card body-->
                    <div class="card-body table-responsive pt-0">
                        <!--begin::Table-->
                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="table_cart" data-url="<?= base_url('table/cart/' . $disabled); ?>">
                            <thead>
                                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                    <th class="min-w-200px">Produk</th>
                                    <th class="min-w-100px text-center" data-orderable="false" data-searchable="false">Jumlah</th>
                                    <th class="min-w-150px" data-orderable="false" data-searchable="false">Total</th>
                                    <th class="text-end min-w-50px" data-orderable="false" data-searchable="false">Aksi</th>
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
            <div class="col-md-4 col-lg-4 col-sm-12" id="base_pane">
                <div id="reload_pane">
                    <div class="d-flex flex-stack bg-success rounded-3 p-6 mb-5 mt-10" style="min-height : 150px">
                        <!--begin::Content-->
                        <div class="fs-6 fw-bold text-white">
                            <span class="d-block lh-1 mb-3">Subtotal</span>
                            <span class="d-block mb-5">Ongkir</span>
                            <span class="d-block fs-2 lh-1">Total</span>
                        </div>
                        <!--end::Content-->
                        <!--begin::Content-->
                        <div class="fs-6 fw-bold text-white text-end">
                            <input type="hidden" id="value_ongkir" value="<?= (empty($ship) || !isset($ship['cost'])) ? '0' : $ship['cost']; ?>">
                            <input type="hidden" id="active_code" value="<?= ($paramscode) ? $paramscode : 0; ?>">
                            <input type="text" id="recipient_name" class="form-control form-control-solid mb-3 hidden"  placeholder="Nama Penerima" value="<?= $_SESSION['alatberat_name'] ? $_SESSION['alatberat_name'] : ''; ?>" <?= (empty($ship)) ? 'disabled' : ''; ?> hidden>
                            <input type="text" id="recipient_phone" class="form-control form-control-solid mb-3 hidden" placeholder="No. Telepon Penerima" value="<?= $_SESSION['alatberat_phone'] ? $_SESSION['alatberat_phone'] : ''; ?>" <?= (empty($ship)) ? 'disabled' : ''; ?> hidden>
                            <input type="text" id="recipient_email" class="form-control form-control-solid mb-3 hidden" placeholder="Alamat Penerima" value="<?= $_SESSION['alatberat_email'] ? $_SESSION['alatberat_email'] : ''; ?>" <?= (empty($ship)) ? 'disabled' : ''; ?> hidden>
                            <span class="d-block lh-1 mb-3">Rp. <?= number_format($total_price, 0, ',', '.'); ?></span>
                            <span class="d-block mb-5">Rp. <span id="display_ongkir"><?= (empty($ship) || !isset($ship['cost'])) ? '0' : number_format($ship['cost'], 0, ',', '.') ?></span></span>
                            <span class="d-block fs-2 lh-1">Rp. <span id="display_final_total" data-total="<?= (empty($ship) || !isset($ship['cost'])) ? $total_price : ($total_price + $ship['cost']) ?>"><?= (empty($ship) || !isset($ship['cost'])) ? number_format($total_price, 0, ',', '.') : number_format(($total_price + $ship['cost']), 0, ',', '.') ?></span></span>
                        </div>
                        <!--end::Content-->
                    </div>
                    <?php if (empty($ship)) : ?>
                        <?php if ($total_price <= 0) : ?>
                            <button type="button" class="btn btn-primary w-100" id="btn_cek_ongkir" disabled="true">Alamat Pengiriman</button>
                        <?php else : ?>
                            <button type="button" class="btn btn-primary w-100" id="btn_cek_ongkir" onclick="form_shipping()">Alamat Pengiriman</button>
                        <?php endif; ?>
                    <?php else : ?>
                        <div class="d-flex flex-stack bg-primary rounded-3 p-6 mb-5 w-100" style="min-height : 150px">
                            <!--begin::Content-->
                            <div class="fs-8 fw-bold text-white">
                                <span class="d-block mb-5">Provinsi</span>
                                <span class="d-block mb-5">Kota</span>
                                <span class="d-block mb-5">Kecamatan</span>
                                <span class="d-block mb-5">Kelurahan / Desa</span>
                                <span class="d-block mb-5">Alamat</span>
                                <span class="d-block mb-5">Ekspedisi</span>
                                <span class="d-block mb-5">Estimasi Tiba</span>
                            </div>
                            <!--end::Content-->
                            <!--begin::Content-->
                            <div class="fs-8 fw-bold text-white text-end">

                                <span class="d-block mb-5"><?= (isset($ship['province'])) ? $ship['province'] : ' - '; ?></span>
                                <span class="d-block mb-5"><?= (isset($ship['city'])) ? $ship['city'] : ' - '; ?></span>
                                <span class="d-block mb-5"><?= (isset($ship['district'])) ? $ship['district'] : ' - '; ?></span>
                                <span class="d-block mb-5"><?= (isset($ship['subdistrict'])) ? $ship['subdistrict'] : ' - '; ?></span>
                                <span class="d-block mb-5"><?= (isset($ship['address'])) ? $ship['address'] : ' - '; ?></span>
                                <span class="d-block mb-5"><?= (isset($ship['name'])) ? $ship['name'] : ' - '; ?></span>
                                <span class="d-block mb-5"><?= (isset($ship['etd'])) ? $ship['etd'] : ' - '; ?></span>
                            </div>
                            <!--end::Content-->
                        </div>
                        <div class="d-flex w-100 row">
                            <div class="col-md-6 col-lg-6 col-sm-12">
                                <button type="button" class="btn btn-warning w-100" id="btn_cek_ongkir" onclick="form_shipping('<?= $ship['shipping_code'] ?? '' ?>','<?= $ship['address'] ?? '' ?>')">Ganti Alamat</button>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12">
                                <button type="button" class="btn btn-primary w-100" id="btn_payment" onclick="payment_popup()">Bayar</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
        <!--end::Row-->
    </div>
</section>


<div class="modal fade" id="modalAlamat" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true" aria-labelledby="modalAlamatLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered mw-700px" id="width_cart">
        <div class="modal-content rounded">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Form Pengiriman</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body position-relative">
                <div class="pt-5 px-10" id="display_form_alamat">

                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalPaymentMidtrans" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true" aria-labelledby="modalPaymentMidtransLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content rounded">
            <div class="modal-body position-relative p-0" id="display_midtrans">
            </div>
        </div>
    </div>
</div>

<script src="/assets/admin/js/modul/dashboard/cart.js"></script>