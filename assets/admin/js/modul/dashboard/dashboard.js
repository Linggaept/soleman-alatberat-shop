let frequentTable;
document.addEventListener('DOMContentLoaded', function () {
    frequentTable = initGlobalDatatable('#table_frequent');

    // Trigger reload on each filter
    document.querySelectorAll('.table-filter').forEach(el => {
        el.addEventListener('change', function () {
            if (frequentTable) frequentTable.ajax.reload();
        });
    });
});

