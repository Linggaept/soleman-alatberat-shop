let productTable;
let currentFilterStatus = '';
let currentFilterCategory = '';

document.addEventListener('DOMContentLoaded', function () {
    productTable = initGlobalDatatable('#table_product', function () {
        return {
            filter_status: currentFilterStatus,
            filter_category: currentFilterCategory
        };
    });

    // Trigger reload on each filter
    document.querySelectorAll('.table-filter').forEach(el => {
        el.addEventListener('change', function () {
            if (productTable) productTable.ajax.reload();
        });
    });
});



function filter_apply(){
    currentFilterCategory = $('#filter_category').val();
    currentFilterStatus = $('#filter_status').val();
    if (productTable) {
        productTable.ajax.reload();
    }
}



var image = document.getElementById('display_image');
var title = $('#title_modal').data('title').split('|');
$(function () {

    $('.hps_foto').on('click', function () {
        // console.log('hapus');
        $('input[name=name_image]').val("");
    });

    

});


$(document).ready(function() {
    $('#select_id_category').select2({
        dropdownParent: $('#form_product')
    });
});

function ubah_data(element, id) {
    var foto = $(element).data('image');
    var form = document.getElementById('form_product');
    $('#title_modal').text(title[0]);
    form.setAttribute('action', BASE_URL + 'master/update_product');
    document.getElementById("product_file").value = "";
    $.ajax({
        url: BASE_URL + 'setting/get_single/tb_product/id_product',
        method: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function (data) {
            image.style.backgroundImage = "url('" + foto + "')";
            $('input[name="id_product"]').val(data.id_product);
            $('input[name="name"]').val(data.name);
            $('input[name="weight"]').val(data.weight);
            $('select[name="id_category"]').val(data.id_category);
            $('select[name="id_category"]').trigger('change');
            $('input[name="price"]').val(data.price);
            $('#siuang').val(format_uang(data.price.toString()));
            $('input[name="name_image"]').val(data.image);
            mydescription.setData(data.description);
        }
    })
}

function tambah_data() {
    var form = document.getElementById('form_product');
    form.setAttribute('action', BASE_URL + 'master/insert_product');
    $('#title_modal').text(title[1]);
    image.style.backgroundImage = "url('" + base_foto + "')";
    document.getElementById("product_file").value = "";
    $('#form_product input[type="text"]').val('');
    $('#form_product input[type="date"]').val('');
    $('#form_product input[type="number"]').val('');
    $('#form_product textarea').val('');
    $('#form_product select').val('');
    $('#form_product select').trigger('change');
    mydescription.setData('');
}






ClassicEditor.create(document.querySelector('#description'), {
    toolbar: {
        items: CKEditor_tool,
    },
    alignment: {
        options: ['left', 'center', 'right', 'justify'],
    },
    table: {
        contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'],
    },
    link: {
        addTargetToExternalLinks: true, // Add 'target="_blank"' for external links
        decorators: {
            openInNewTab: {
                mode: 'manual',
                label: 'Open in a new tab',
                attributes: {
                    target: '_blank',
                    rel: 'noopener noreferrer'
                }
            }
        }
    },
    fontColor: {
        colors: font_color,
        columns: 5,
        documentColors: 10,
        colorPicker: true,
    },
    fontBackgroundColor: {
        colors: font_color,
    },
    language: 'en',
    licenseKey: '',
}).then((editor) => {
    mydescription = editor;
})
.catch((error) => {
    console.error(error);
});