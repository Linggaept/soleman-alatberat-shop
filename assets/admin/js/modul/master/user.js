let userTable;
let currentFilterStatus = '';
let currentFilterRole = '';

document.addEventListener('DOMContentLoaded', function () {
    userTable = initGlobalDatatable('#table_user', function () {
        return {
            filter_status: currentFilterStatus,
            filter_role: currentFilterRole
        };
    });

    // Trigger reload on each filter
    document.querySelectorAll('.table-filter').forEach(el => {
        el.addEventListener('change', function () {
            if (userTable) userTable.ajax.reload();
        });
    });
});



function filter_apply(){
    currentFilterRole = $('#filter_role').val();
    currentFilterStatus = $('#filter_status').val();
    if (userTable) {
        userTable.ajax.reload();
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
    $('#select_id_role').select2({
        dropdownParent: $('#form_user')
    });
});

function ubah_data(element, id) {
    var foto = $(element).data('image');
    var form = document.getElementById('form_user');
    $('#title_modal').text(title[0]);
    form.setAttribute('action', BASE_URL + 'master/update_user');
    document.getElementById("user_file").value = "";
    $.ajax({
        url: BASE_URL + 'setting/get_single/tb_user/id_user',
        method: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function (data) {
            image.style.backgroundImage = "url('" + foto + "')";
            $('input[name="id_user"]').val(data.id_user);
            $('input[name="name"]').val(data.name);
            $('input[name="username"]').val(data.username);
            $('select[name="id_role"]').val(data.id_role);
            $('select[name="id_role"]').trigger('change');
            $('input[name="phone"]').val(data.phone);
            $('input[name="email"]').val(data.email);
            $('input[name="name_image"]').val(data.image);
            $('#form_user label.password').removeClass('required');
        }
    })
}

function tambah_data() {
    var form = document.getElementById('form_user');
    form.setAttribute('action', BASE_URL + 'master/insert_user');
    $('#title_modal').text(title[1]);
    image.style.backgroundImage = "url('" + user_base_foto + "')";
    document.getElementById("user_file").value = "";
    $('#form_user input[type="text"]').val('');
    $('#form_user input[type="date"]').val('');
     $('#form_user input[type="password"]').val('');
    $('#form_user textarea').val('');
}

