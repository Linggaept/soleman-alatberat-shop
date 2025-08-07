let transactionTable;
let currentFilterStartDate = '';
let currentFilterEndDate = '';

document.addEventListener('DOMContentLoaded', function () {
    transactionTable = initGlobalDatatable('#table_transaction', function () {
        return {
            filter_start_date: currentFilterStartDate,
            filter_end_date: currentFilterEndDate
        };
    });

    // Trigger reload on each filter
    document.querySelectorAll('.table-filter').forEach(el => {
        el.addEventListener('change', function () {
            if (transactionTable) transactionTable.ajax.reload();
        });
    });
});


function filter_apply() {
    currentFilterStartDate = $('#start_date').val();
    currentFilterEndDate = $('#end_date').val();

    // Konversi ke objek Date
    const startDate = new Date(currentFilterStartDate);
    const endDate = new Date(currentFilterEndDate);

    // Cek apakah endDate lebih kecil dari startDate
    if (endDate < startDate) {
        show_alert("warning","Tanggal akhir tidak boleh lebih kecil dari tanggal mulai.");
        return; // hentikan eksekusi
    }

    if (transactionTable) {
        transactionTable.ajax.reload();
    }
    $('input[name="start_date"]').val(currentFilterStartDate);
    $('input[name="end_date"]').val(currentFilterEndDate);
}


let map;

function modal_map(element,lat,long) {
    var address = $(element).data('address');
    setTimeout(() => {
        if (!map) {
        map = L.map('map').setView([lat, long], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap',
            maxZoom: 18,
        }).addTo(map);
        L.marker([lat, long]).addTo(map).bindPopup('Lokasi tujuan').openPopup();
        } else {
        map.invalidateSize(); // refresh ukuran jika sudah pernah dibuat
        }
    }, 300);
    $('#address_set').text(address);
}