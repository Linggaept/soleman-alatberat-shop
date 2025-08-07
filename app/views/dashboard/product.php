<style>
    #card-filter {
        position: sticky;
        top: 110px; /* Sesuaikan nilai ini sesuai keinginanmu. Ini adalah jarak dari atas viewport saat elemen menjadi sticky. */
        align-self: flex-start; /* Penting jika parent menggunakan flexbox untuk memastikan item sticky berada di bagian atas */
    }
    .slider-track {
      height: 5px;
      background: #d3d3d3;
      position: relative;
      margin-top: 10px;
      border-radius: 5px;
    }

    .range-input {
      position: absolute;
      width: 100%;
      height: 20px; /* untuk memastikan thumb-nya berada di area yang bisa diklik */
      pointer-events: none;
    }

    .range-input input[type="range"] {
      pointer-events: auto;
      width: 100%;
      position: absolute;
      top: -8px; /* fix sejajarkan thumb dengan garis */
      background: none;
      -webkit-appearance: none;
      height: 20px;
    }

    input[type="range"]::-webkit-slider-thumb {
      -webkit-appearance: none;
      height: 20px;
      width: 20px;
      border-radius: 50%;
      background: #000;
      cursor: pointer;
      position: relative;
      z-index: 3;
    }

    input[type="range"]::-moz-range-thumb {
      height: 20px;
      width: 20px;
      border-radius: 50%;
      background: #000;
      cursor: pointer;
      border: none;
    }

    input[type="range"]::-ms-thumb {
      height: 20px;
      width: 20px;
      border-radius: 50%;
      background: #000;
      cursor: pointer;
      border: none;
    }

    .selected-track {
      position: absolute;
      height: 5px;
      background: #000;
      top: 0;
      z-index: 2;
      border-radius: 5px;
    }
</style>
<section class="hero py-5">
    <div class="container">
        <div class="d-flex flex-row-fluid mb-10 mb-xl-0 mt-10">
            <div class="card card-flush card-p-0 shadow-none bg-transparent border-0 w-100">
                <div class="row card-body">
                    <div class="col-md-4 col-lg-4 col-sm-12">
                        <form action="<?= base_url('product') ?>" method="GET" class="card my-5 w-100" id="card-filter">
                            <div class="card-header d-flex justify-content-center align-items-center">
                                <h3 class="fs-1 text-primary fw-bold">Filter Produk</h3>
                            </div>
                            <div class="card-body py-10">
                                <div class="fv-row mb-5 px-5">
                                    <div class="position-relative d-flex align-items-center">
                                        <i class="fa-solid fa-magnifying-glass position-absolute text-muted fs-2 ms-2" style="z-index : 10"></i>
                                        <input type="search" name="search" class="form-control mb-3 mb-lg-0 ps-10" placeholder="Cari produk..." value="<?= htmlspecialchars($search ?? '') ?>" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="fv-row mb-5 px-5">
                                    <select name="id_category[]" class="form-select" multiple="multiple" data-control="select2" data-placeholder="Pilih Kategori">
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach($category ?? [] as $row): ?>
                                            <option <?= (isset($id_category) && is_array($id_category) && in_array($row->id_category, $id_category)) ? 'selected' : ''; ?> value="<?= htmlspecialchars($row->id_category); ?>"><?= htmlspecialchars($row->name); ?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <div class="fv-row mb-7 px-5">
                                    <label class="fw-semibold fs-6 mb-2">Range Harga</label>
                                    <div class="p-3 bg-light mb-2">
                                        <div class="slider-track mt-3">
                                            <div class="selected-track" id="selectedTrack"></div>
                                            <div class="range-input">
                                                <input type="range" name="min_price" id="minRange" min="0" max="<?= htmlspecialchars($mp ?? 100000); ?>" step="1000" value="<?= htmlspecialchars($min_price ?? 0); ?>">
                                                <input type="range" name="max_price" id="maxRange" min="0" max="<?= htmlspecialchars($mp ?? 100000); ?>" step="1000" value="<?= htmlspecialchars($max_price ?? ($mp ?? 100000)); ?>">
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between mt-2">
                                            <span id="minText">Rp 0</span>
                                            <span id="maxText">Rp <?= htmlspecialchars(number_format($max_price ?? ($mp ?? 0), 0, ',', '.')); ?></span>
                                        </div>
                                    </div>

                                </div>
                                </div>
                            <div class="card-footer px-5 py-5">
                                <button type="submit" class="btn btn-primary w-100">Filter Data</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-8 col-lg-8 col-sm-12">
                        <div class="row">
                            <?php if($product) : ?>
                            <?php foreach($product AS $row) :?>
                            <div class="col-md-4 col-lg-4 col-sm-12 my-4 d-flex justify-content-center align-items-center">
                                <a role="button" onclick="detail_product(<?= htmlspecialchars($row->id_product); ?>)" data-bs-target="#modalDetailProduct" data-bs-toggle="modal" class="card cursor-pointer card-flush flex-row-fluid p-6 pb-5 hover-product" style="width : 250px">
                                    <div class="card-body text-center d-flex justify-content-center align-items-center flex-column">
                                        <div class="w-100 background-partisi mb-3 rounded" style="background-image : url('<?= htmlspecialchars(image_check($row->image,'product')) ?>');height : 200px"></div>
                                        <div class="mb-2">
                                            <div class="text-center">
                                                <span class="text-hvr fw-bold text-gray-800 cursor-pointer text-hover-primary fs-3 fs-xl-1"><?= htmlspecialchars($row->name); ?></span>
                                                <span class="text-hvr text-gray-500 fw-semibold d-block fs-6 mt-n1"><?= htmlspecialchars($row->category); ?></span>
                                            </div>
                                        </div>
                                        <span class="text-success text-end fw-bold fs-2">Rp. <?= htmlspecialchars(number_format($row->price,0,',','.')); ?></span>
                                    </div>
                                </a>
                            </div>
                            <?php endforeach;?>
                            <?php else : ?>
                                <div class="col-md-12 w-100 d-flex justify-content-center align-items-center flex-column">
                                    <div class="w-250px h-250px background-partisi-contain" style="background-image : url('<?= htmlspecialchars(image_check('empty.svg','default')); ?>')"></div>
                                    <h2 class="text-primary fw-bold fs-1 text-center mw-350px">Tidak ada produk</h2>
                                    <p class="text-muted fw-semibold fs-5 text-center mw-350px">Tidak ada produk ditemukan! Silahkan gunakan pencarian lain atau hubungi admin jika terjadi kesalahan</p>
                                </div>
                            <?php endif;?>

                            <div class="w-100 d-flex justify-content-center align-items-center">
                                <?php if(ceil($total ?? 0) > 0): ?>
                                <nav class="d-flex mt-5" aria-label="pagination">
                                    <ul class="pagination pagination-alt">
                                        <?php
                                            // Ambil semua parameter GET saat ini, kecuali 'offset'
                                            $current_query_params = $_GET;
                                            unset($current_query_params['offset']);
                                            $query_string = http_build_query($current_query_params);

                                            // Tentukan base URL untuk paginasi
                                            // Jika ada parameter filter, tambahkan '?' lalu string query, lalu '&'
                                            // Jika tidak ada parameter filter, cukup tambahkan '?'
                                            $base_pagination_url = base_url('product') . ($query_string ? '?' . $query_string . '&' : '?');
                                        ?>

                                        <?php if (($offset ?? 1) > 1): // Pastikan $offset memiliki nilai default ?>
                                            <li class="page-item">
                                                <a class="page-link" href="<?= htmlspecialchars($base_pagination_url); ?>offset=<?= htmlspecialchars(($offset ?? 1) - 1); ?>" aria-label="Previous">
                                                <span aria-hidden="true"><i class="fa-solid fa-arrow-left"></i></span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for ($i = 1; $i <= ceil($total ?? 0); $i++) { ?>
                                            <li class="page-item <?= $i == ($offset ?? 1) ? 'active' : '' ?>">
                                                <a class="page-link" href="<?= htmlspecialchars($base_pagination_url); ?>offset=<?= htmlspecialchars($i); ?>"><?= htmlspecialchars($i);?></a>
                                            </li>
                                        <?php } ?>

                                        <?php if (($offset ?? 1) < ceil($total ?? 0)): // Pastikan $offset memiliki nilai default ?>
                                            <li class="page-item">
                                                <a class="page-link" href="<?= htmlspecialchars($base_pagination_url); ?>offset=<?= htmlspecialchars(($offset ?? 1) + 1); ?>" aria-label="Next">
                                                <span aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                                <?php endif;?>
                            </div>

                        </div>
                    </div>

                </div>
                </div>
            </div>

    </div>
</section>

<script>
    const minRange = document.getElementById('minRange');
    const maxRange = document.getElementById('maxRange');
    const selectedTrack = document.getElementById('selectedTrack');
    const minText = document.getElementById('minText');
    const maxText = document.getElementById('maxText');

    // Pastikan max value dari range input terdefinisi
    const max = parseInt(maxRange.max);

    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function updateTrack() {
        let min = parseInt(minRange.value);
        let maxVal = parseInt(maxRange.value);

        // Pastikan min tidak lebih besar dari max dan sebaliknya
        if (min > maxVal) {
            // Tukar nilai jika min lebih besar dari max
            [min, maxVal] = [maxVal, min];
            minRange.value = min; // Perbarui nilai input agar sesuai dengan tampilan
            maxRange.value = maxVal; // Perbarui nilai input agar sesuai dengan tampilan
        }

        // Hitung persentase untuk mengisi track yang dipilih
        const percent1 = (min / max) * 100;
        const percent2 = (maxVal / max) * 100;

        selectedTrack.style.left = percent1 + '%';
        selectedTrack.style.width = (percent2 - percent1) + '%';

        minText.textContent = formatRupiah(min);
        maxText.textContent = formatRupiah(maxVal);
    }

    // Event listener untuk memperbarui track saat slider digeser
    minRange.addEventListener('input', updateTrack);
    maxRange.addEventListener('input', updateTrack);

    // Panggil updateTrack saat halaman pertama kali dimuat untuk mengatur tampilan awal
    updateTrack();

    // Inisialisasi Select2 (pastikan library Select2 sudah dimuat di halaman)
    // Jika Anda menggunakan jQuery, pastikan skrip jQuery dimuat sebelum ini.
    $(document).ready(function() {
        $('[data-control="select2"]').select2();
    });
</script>