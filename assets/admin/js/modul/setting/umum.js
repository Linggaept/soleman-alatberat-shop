

// The DOM elements you wish to replace with Tagify
var input1 = document.querySelector("#keyword_website");

// Initialize Tagify components on the above inputs
new Tagify(input1);



function tambah_contact(element) {
    const div = document.getElementById('parent_phone');
    const child = div.childElementCount;
    var newCount = (child + 1);

    var html ='';
    html += '<div class="input-group mb-3" id="phone-frame-'+newCount+'">';
    html += '<input type="text" name="name_phone['+newCount+']" class="form-control form-control-lg" placeholder="Nama teller (Opsional)" autocomplete="off"/>';
    html += '<span class="input-group-text" id="phone-62-'+newCount+'">+62</span>';
    html += '<input id="phone" type="text" name="phone['+newCount+']" class="form-control form-control-lg" placeholder="Masukkan nomor telepon" autocomplete="off" aria-describedby="phone-62-'+newCount+'"/>';
    html += '<button class="btn btn-light-danger" type="button" onclick="hapus_contact('+newCount+')">';
    html += ' <i class="fa fa-trash fs-4"></i>';
    html += '</button></div>';

    div.insertAdjacentHTML('beforeend',html);
}


function hapus_contact(num) {
    $('#phone-frame-'+num).remove();
}



function tambah_email(element) {
    const div = document.getElementById('parent_email');
    const child = div.childElementCount;
    var newCount = (child + 1);

    var html ='';
    html += '<div class="input-group mb-3" id="email-frame-'+newCount+'">';
    html += '<input id="email" type="text" name="email['+newCount+']" class="form-control form-control-lg" placeholder="Masukkan alamat email" autocomplete="off"/>';
    html += '<button class="btn btn-light-danger" type="button" onclick="hapus_email('+newCount+')">';
    html += ' <i class="fa fa-trash fs-4"></i>';
    html += '</button></div>';

    div.insertAdjacentHTML('beforeend',html);
}


function hapus_email(num) {
    $('#email-frame-'+num).remove();
}


var title = $('#title_modal_sosmed').data('title').split('|');
function ubah_sosmed(element, id) {
    var form = document.getElementById('form_sosmed');
    $('#title_modal_sosmed').text(title[1]);
    form.setAttribute('action', BASE_URL + 'setting/ubah_sosmed');
    $.ajax({
        url: BASE_URL + 'setting/get_single/sosmed',
        method: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function (data) {
            $('#form_sosmed input[name="id_sosmed"]').val(data.id_sosmed);
            $('#form_sosmed input[name="name"]').val(data.name);
            $('#form_sosmed input[name="icon"]').val(data.icon);
        }
    })
}

function tambah_sosmed() {
    var form = document.getElementById('form_sosmed');
    form.setAttribute('action', BASE_URL + 'setting/tambah_sosmed');
    $('#title_modal_sosmed').text(title[0]);
    $('#form_sosmed input').val('');
}


function set_url_params(pageValue) {
  const url = new URL(window.location.href);
  url.searchParams.set('page', pageValue);
  window.history.pushState({}, '', url);
}



function form_shipping() {
    $.ajax({
        url: BASE_URL + 'setting/get_form_shipping',
        method: 'POST',
        dataType : 'json',
        beforeSend: function(){
            $('#display_form_alamat').html(div_loading);
        },
        success: function (data) {
            $('#display_form_alamat').html(data.html);
            if (data.id_province && data.id_province > 0) {
                $('#select_id_province').val(data.id_province);
                $('#select_id_province').trigger('change');
                
            }
            $('#select_id_province').select2({
                dropdownParent: $('#form_alamat')
            });
            $('#select_id_city').select2({
                placeholder : 'Pilih Provinsi Terlebih Dahulu',
                dropdownParent: $('#form_alamat')
            });
            $('#select_id_district').select2({
                placeholder : 'Pilih Kota Terlebih Dahulu',
                dropdownParent: $('#form_alamat')
            });
            $('#select_id_subdistrict').select2({
                placeholder : 'Pilih Kecamatan Terlebih Dahulu',
                dropdownParent: $('#form_alamat')
            });
            
        }
    })
}


function set_city(element) {
    var id_province = $(element).val();
    var province = $(element).find('option:selected').data('name');
    var val_city = $('#val_city').val();
    $('#province').val(province);
    $('#city').val('');
    $('#select_id_city').val('');
    $('#select_id_city').trigger('change');
   
    
    if (id_province) {
        $.ajax({
            url: BASE_URL + 'setting/get_city',
            method: 'POST',
            data : {id_province : id_province},
            dataType : 'json',
            success: function (data) {
                if (data.status == false) {
                    Swal.fire({
                        html: data.message,
                        icon: 'warning',
                        buttonsStyling: !1,
                        confirmButtonText: 'Ok',
                        customClass: { confirmButton: css_btn_confirm }
                    });
                }else{
                    $('#select_id_city').html(data.option);
                    if (val_city) {
                        $('#select_id_city').val(val_city);
                        $('#select_id_city').trigger('change');
                    }
                    $('#select_id_city').select2({
                        placeholder : 'Pilih Kota',
                        dropdownParent: $('#form_alamat')
                    });
                }
            
            }
        })
    }
    



   
}

function set_district(element) {
    var id_city = $(element).val();
    var city = $(element).find('option:selected').data('name');
    var val_district = $('#val_district').val();

    $('#district').val('');
    $('#select_id_district').val('');
    $('#select_id_district').trigger('change');

    if (id_city) {
        $('#city').val(city);
        $.ajax({
            url: BASE_URL + 'setting/get_district',
            method: 'POST',
            data : {id_city : id_city},
            dataType : 'json',
            success: function (data) {
                if (data.status == false) {
                    Swal.fire({
                        html: data.message,
                        icon: 'warning',
                        buttonsStyling: !1,
                        confirmButtonText: 'Ok',
                        customClass: { confirmButton: css_btn_confirm }
                    });
                }else{
                    $('#select_id_district').html(data.option);
                    if (val_district) {
                        $('#select_id_district').val(val_district);
                        $('#select_id_district').trigger('change');
                    }
                    $('#select_id_district').select2({
                    placeholder : 'Pilih Kecamatan',
                    dropdownParent: $('#form_alamat')
                });
                }
            
            }
        })
    }
    

   
}


function set_subdistrict(element) {
    var id_district = $(element).val();
    var district = $(element).find('option:selected').data('name');
    var val_subdistrict = $('#val_subdistrict').val();

    $('#subdistrict').val('');
    $('#select_id_subdistrict').val('');
    $('#select_id_subdistrict').trigger('change');

    if (id_district) {
        $('#district').val(district);
        $.ajax({
            url: BASE_URL + 'setting/get_subdistrict',
            method: 'POST',
            data : {id_district : id_district},
            dataType : 'json',
            success: function (data) {
                if (data.status == false) {
                    Swal.fire({
                        html: data.message,
                        icon: 'warning',
                        buttonsStyling: !1,
                        confirmButtonText: 'Ok',
                        customClass: { confirmButton: css_btn_confirm }
                    });
                }else{
                    $('#select_id_subdistrict').html(data.option);
                    if (val_subdistrict) {
                        $('#select_id_subdistrict').val(val_subdistrict);
                        $('#select_id_subdistrict').trigger('change');
                    }
                    $('#select_id_subdistrict').select2({
                        placeholder : 'Pilih Kelurahan / Desa',
                        dropdownParent: $('#form_alamat')
                    });
                }
            
            }
        })
    }
    

   
}


function set_name_sub(element) {
    var subdistrict = $(element).find('option:selected').data('name');

    $('#subdistrict').val(subdistrict);

   
}