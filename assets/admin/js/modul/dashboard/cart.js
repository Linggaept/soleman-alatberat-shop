let cartTable;

document.addEventListener("DOMContentLoaded", function () {
  cartTable = initGlobalDatatable("#table_cart");

  // Trigger reload on each filter
  document.querySelectorAll(".table-filter").forEach((el) => {
    el.addEventListener("change", function () {
      if (cartTable) cartTable.ajax.reload();
    });
  });
});

function filter_apply() {
  if (cartTable) {
    cartTable.ajax.reload();
  }
}

function qty_setup(id, type, price) {
  var now = $("#display-qty-" + id).val();
  var final = Number(now);
  if (type == "min") {
    if (Number(now) > 1) {
      final = Number(now) - 1;
      update_ajax(id, final);
    }
  } else {
    final = Number(now) + 1;
    update_ajax(id, final);
  }

  $("#display-qty-" + id).val(final);
  var total = Number(final) * price;
  $("#display-total-" + id).text(format_uang(total.toString()));
}

function update_ajax(id, qty) {
  $.ajax({
    url: BASE_URL + "dashboard/setupCart",
    method: "POST",
    data: { id: id, qty: qty },
    dataType: "json",
    success: function (data) {
      let nowurl = window.location.origin + window.location.pathname;
      $("#base_pane").load(nowurl + " #reload_pane");
      if (data.status != true) {
        show_alert(
          "warning",
          "Gagal menyesuaikan keranjang! Tidak valid silahkan refresh"
        );
      }
    },
  });
}

function form_shipping(code = "", address = "") {
  $.ajax({
    url: BASE_URL + "dashboard/get_form_shipping",
    method: "POST",
    dataType: "json",
    data: { code: code, address: address },
    beforeSend: function () {
      $("#display_form_alamat").html(div_loading);
    },
    success: function (data) {
      if (data.status == true) {
        $("#modalAlamat").modal("show");

        $("#display_form_alamat").html(data.html);
        $("#select_id_province").select2({
          dropdownParent: $("#form_alamat"),
        });
        $("#select_id_city").select2({
          placeholder: "Pilih Provinsi Terlebih Dahulu",
          dropdownParent: $("#form_alamat"),
        });
        $("#select_id_district").select2({
          placeholder: "Pilih Kota Terlebih Dahulu",
          dropdownParent: $("#form_alamat"),
        });
        $("#select_id_subdistrict").select2({
          placeholder: "Pilih Kecamatan Terlebih Dahulu",
          dropdownParent: $("#form_alamat"),
        });

        if (code) {
          let arr = code.split("|");
          $("#select_id_province").val(arr[0]);
          $("#select_id_province").trigger("change");
        }

        set_expedisi();
      } else {
        Swal.fire({
          html: data.message,
          icon: "warning",
          buttonsStyling: !1,
          confirmButtonText: "Ok",
          customClass: { confirmButton: css_btn_confirm },
        });
      }
    },
  });
}

function set_city(element, id_city = 0) {
  var id_province = $(element).val();
  var province = $(element).find("option:selected").data("name");

  $("#province").val(province);
  $("#city").val("");
  $("#select_id_city").val("");
  $("#select_id_city").trigger("change");

  if (id_province) {
    $.ajax({
      url: BASE_URL + "dashboard/get_city",
      method: "POST",
      data: { id_province: id_province },
      dataType: "json",
      success: function (data) {
        if (data.status == false) {
          Swal.fire({
            html: data.message,
            icon: "warning",
            buttonsStyling: !1,
            confirmButtonText: "Ok",
            customClass: { confirmButton: css_btn_confirm },
          });
        } else {
          $("#select_id_city").html(data.option);
          if (id_city && id_city > 0) {
            $("#select_id_city").val(id_city);
            $("#select_id_city").trigger("change");
          }
          $("#select_id_city").select2({
            placeholder: "Pilih Kota",
            dropdownParent: $("#form_alamat"),
          });
        }
      },
    });
  }

  set_expedisi();
}

function set_district(element, id_district = 0) {
  var id_city = $(element).val();
  var city = $(element).find("option:selected").data("name");

  $("#district").val("");
  $("#select_id_district").val("");
  $("#select_id_district").trigger("change");

  if (id_city) {
    $("#city").val(city);
    $.ajax({
      url: BASE_URL + "dashboard/get_district",
      method: "POST",
      data: { id_city: id_city },
      dataType: "json",
      success: function (data) {
        if (data.status == false) {
          Swal.fire({
            html: data.message,
            icon: "warning",
            buttonsStyling: !1,
            confirmButtonText: "Ok",
            customClass: { confirmButton: css_btn_confirm },
          });
        } else {
          $("#select_id_district").html(data.option);
          if (id_district && id_district > 0) {
            $("#select_id_district").val(id_district);
            $("#select_id_district").trigger("change");
          }
          $("#select_id_district").select2({
            placeholder: "Pilih Kecamatan",
            dropdownParent: $("#form_alamat"),
          });
        }
      },
    });
  }

  set_expedisi();
}

function set_subdistrict(element, id_subdistrict = 0) {
  var id_district = $(element).val();
  var district = $(element).find("option:selected").data("name");

  $("#subdistrict").val("");
  $("#select_id_subdistrict").val("");
  $("#select_id_subdistrict").trigger("change");

  if (id_district) {
    $("#district").val(district);
    $.ajax({
      url: BASE_URL + "dashboard/get_subdistrict",
      method: "POST",
      data: { id_district: id_district },
      dataType: "json",
      success: function (data) {
        if (data.status == false) {
          Swal.fire({
            html: data.message,
            icon: "warning",
            buttonsStyling: !1,
            confirmButtonText: "Ok",
            customClass: { confirmButton: css_btn_confirm },
          });
        } else {
          $("#select_id_subdistrict").html(data.option);
          if (id_subdistrict && id_subdistrict > 0) {
            $("#select_id_subdistrict").val(id_subdistrict);
            $("#select_id_subdistrict").trigger("change");
          }
          $("#select_id_subdistrict").select2({
            placeholder: "Pilih Kelurahan / Desa",
            dropdownParent: $("#form_alamat"),
          });
        }
      },
    });
  }

  set_expedisi();
}

function set_name_sub(element) {
  var subdistrict = $(element).find("option:selected").data("name");

  $("#subdistrict").val(subdistrict);

  set_expedisi();
}

function set_expedisi() {
  var id_province = $("#select_id_province").val();
  var id_city = $("#select_id_city").val();
  var id_district = $("#select_id_district").val();
  var id_subdistrict = $("#select_id_subdistrict").val();
  var total_weight = $("#total_weight").val();

  if (id_province && id_city && id_district && id_subdistrict && total_weight) {
    $("#width_cart").removeClass("mw-700px").addClass("mw-900px");
    $("#form_address")
      .removeClass("col-md-12")
      .removeClass("col-lg-12")
      .addClass("col-lg-7")
      .addClass("col-md-7");
    $("#list_expedisi").removeClass("d-none");
    $("#list_expedisi").html("");
    $.ajax({
      url: BASE_URL + "dashboard/get_expedisi",
      method: "POST",
      data: {
        id_district: id_district,
        id_subdistrict: id_subdistrict,
        total_weight: total_weight,
      },
      dataType: "json",
      beforeSend: function () {
        $("#list_expedisi").html(div_loading);
      },
      success: function (data) {
        if (data.status == false) {
          Swal.fire({
            html: data.message,
            icon: "warning",
            buttonsStyling: !1,
            confirmButtonText: "Ok",
            customClass: { confirmButton: css_btn_confirm },
          });
        } else {
          $("#list_expedisi").html(data.html);
        }
      },
    });
  } else {
    $("#width_cart").addClass("mw-700px").removeClass("mw-900px");
    $("#form_address")
      .addClass("col-md-12")
      .addClass("col-lg-12")
      .removeClass("col-lg-7")
      .removeClass("col-md-7");
    $("#list_expedisi").addClass("d-none");
    $("#list_expedisi").html("");
  }
}

function set_expedisi_active(element, id) {
  var code = $(element).data("code");
  var service = $(element).data("service");
  var name = $(element).data("name");
  var cost = $(element).data("cost");
  var etd = $(element).data("etd");
  var description = $(element).data("description");

  $("#code").val(code);
  $("#service").val(service);
  $("#name").val(name);
  $("#cost").val(cost);
  $("#etd").val(etd);
  $("#description").val(description);

  $(".expedisi-card.active").removeClass("active");
  $('label[for="expedisi-' + id + '"]').addClass("active");
}

function embedMidtrans(snapToken) {
  $("#display_midtrans").html("");

  // Pastikan snap library sudah loaded
  if (typeof snap === "undefined") {
    console.error("Midtrans Snap library not loaded");
    show_alert("error", "Midtrans library tidak ditemukan");
    return;
  }

  snap.embed(snapToken, {
    embedId: "display_midtrans",
    onSuccess: function (result) {
      console.log("Payment Success:", result);
      $("#modalPaymentMidtrans").modal("hide");

      const transactionData = {
        ...result,
        active_code: $("#active_code").val(),
        ongkir: parseInt($("#value_ongkir").val()) || 0,
      };

      console.log("Saving transaction:", transactionData);

      $.ajax({
        url: BASE_URL + "dashboard/save_transaction",
        method: "POST",
        contentType: "application/json",
        dataType: "json",
        data: JSON.stringify(transactionData),
        success: function (response) {
          console.log("Save Response:", response);
          if (response.status) {
            sessionStorage.setItem("isReload", "true");
            sessionStorage.setItem("alert_icon", "success");
            sessionStorage.setItem("alert_message", response.message);

            setTimeout(() => {
              window.location.reload();
            }, 1000);
          } else {
            show_alert(
              "error",
              "Gagal menyimpan transaksi: " + response.message
            )
            // setTimeout(() => {
            //   window.location.reload();
            // }, 1000);
          }
        },
        error: function (xhr, status, error) {
          console.error("Save Transaction Error:", error);
          show_alert("error", "Gagal menyimpan transaksi");
        },
      });
    },
    onPending: function (result) {
      console.log("Payment Pending:", result);
      handlePaymentModal(
        "Pembayaran Pending",
        "Mohon selesaikan pembayaran Anda",
        snapToken
      );
    },
    onError: function (result) {
      console.error("Payment Error:", result);
      show_alert("error", "Terjadi kesalahan pembayaran");
      $("#modalPaymentMidtrans").modal("hide");
    },
    onClose: function () {
      console.log("Payment modal closed");
      handlePaymentModal(
        "Pembayaran Belum Selesai",
        "Yakin ingin membatalkan pembayaran?",
        snapToken
      );
    },
  });
}

function payment_popup(token = null) {
  // Validasi input
  const ongkir = parseInt($("#value_ongkir").val()) || 0;
  const active_code = $("#active_code").val();
  const subtotal = parseInt($("#display_final_total").data("total")) || 0;

  // // Get user data from session via AJAX
  // $.ajax({
  //   url: BASE_URL + "dashboard/get_user_session",
  //   method: "GET",
  //   dataType: "json",
  //   success: function (data) {
  //     // Set user data to form fields
  //     console.log("User Data:", data);
  //     const recipient_name = data.name;
  //     const recipient_phone = data.phone;
  //     const recipient_email = data.email;

  //     $("#recipient_name").val(recipient_name);
  //     $("#recipient_phone").val(recipient_phone);
  //     $("#recipient_email").val(recipient_email);    },
  // });
  // Tambahkan validasi untuk shipping information
  const province = $("#province").val();
  const city = $("#city").val();
  const district = $("#district").val();
  const subdistrict = $("#subdistrict").val();
  const address = $("#address").val();
  const recipient_name = $("#recipient_name").val();
  const recipient_phone = $("#recipient_phone").val();
  const recipient_email = $("#recipient_email").val();

  // Validasi field yang required
  if (!province || !city || !district || !subdistrict || !address) {
    show_alert("warning", "Harap lengkapi data alamat pengiriman");
    return;
  }

  if (!recipient_name || !recipient_phone || !recipient_email) {
    show_alert("warning", "Harap lengkapi data penerima");
    return;
  }

  // Validasi format email
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(recipient_email)) {
    show_alert("warning", "Format email tidak valid");
    return;
  }

  // Validasi format nomor telepon (minimal 10 digit, maksimal 13 digit)
  const phoneRegex = /^[0-9]{10,13}$/;
  if (!phoneRegex.test(recipient_phone)) {
    show_alert("warning", "Format nomor telepon tidak valid (10-13 digit)");
    return;
  }

  console.log("Payment Data:", {
    ongkir,
    active_code,
    subtotal,
    shipping: {
      province,
      city,
      district,
      subdistrict,
      address,
    },
    recipient: {
      name: recipient_name,
      phone: recipient_phone,
      email: recipient_email,
    },
  });

  // Tampilkan modal
  $("#modalPaymentMidtrans").modal("show");
  $("#display_midtrans").html(div_loading);

  if (token) {
    embedMidtrans(token);
  } else {
    // Request data untuk token dengan data lengkap
    const requestData = {
      ongkir: ongkir,
      active_code: active_code,
      subtotal: subtotal,
      shipping_info: {
        province: province,
        city: city,
        district: district,
        subdistrict: subdistrict,
        address: address,
      },
      recipient_info: {
        name: recipient_name,
        phone: recipient_phone,
        email: recipient_email,
      },
    };

    console.log("Sending request:", requestData);

    $.ajax({
      url: BASE_URL + "dashboard/token",
      method: "POST",
      contentType: "application/json",
      dataType: "json",
      data: JSON.stringify(requestData),
      timeout: 30000,
      success: function (response) {
        console.log("Token Response:", response);

        if (response && response.status && response.token) {
          embedMidtrans(response.token);
        } else {
          const errorMsg =
            response.message ||
            response.error ||
            "Gagal mengambil token pembayaran";
          console.error("Token Error:", errorMsg);
          show_alert("error", errorMsg);
          $("#modalPaymentMidtrans").modal("hide");
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error:", {
          status: xhr.status,
          statusText: xhr.statusText,
          responseText: xhr.responseText,
          error: error,
        });

        let errorMessage = "Gagal mengambil token pembayaran";
        if (xhr.responseText) {
          try {
            const errorResponse = JSON.parse(xhr.responseText);
            errorMessage =
              errorResponse.message || errorResponse.error || errorMessage;
          } catch (e) {
            console.error("Failed to parse error response:", e);
          }
        }

        show_alert("error", errorMessage);
        $("#modalPaymentMidtrans").modal("hide");
      },
    });
  }
}

function handlePaymentModal(title, text, snapToken) {
  Swal.fire({
    title: title,
    text: text,
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Lanjutkan Pembayaran",
    cancelButtonText: "Tutup",
  }).then((result) => {
    if (result.isConfirmed) {
      $("#display_midtrans").html(div_loading);
      payment_popup(snapToken);
    } else {
      $("#modalPaymentMidtrans").modal("hide");
    }
  });
}
