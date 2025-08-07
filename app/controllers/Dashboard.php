<?php

class Dashboard extends UserController
{
   var $id_user = '';
   var $id_role = '';
   public function __construct()
   {
      $this->action = $this->model('M_action');
      $this->id_user = session(WEB_NAME . '_id_user');
      $this->id_role = session(WEB_NAME . '_id_role');
      $this->db = new Database;
   }

   public function index()
   {
      $data = [];
      // GLBL
      $data['title'] = 'Beranda';

      // LOAD CSS
      $data['css_add'][] = '<link rel="stylesheet" href="' . assets_url('admin/css/dashboard.css') . '">';
      // LOAD JS
      $data['js_add'][] = '<script>var page = "dashboard"</script>';
      $data['js_add'][] = '<script src="' . assets_url('admin/js/modul/dashboard/dashboard.js') . '"></script>';

      // SET PAGE
      $page = 'index';
      if ($this->id_role == 1) {
         $page = 'dashboard';
      }

      if (!isset($this->id_user) || $this->id_role == 2) {
         // GET DATA
         $kolom = 'tb_product.create_date';
         $odr = 'DESC';
         // // PARAMS
         $params['arrjoin']['tb_category']['statement'] = 'tb_category.id_category = tb_product.id_category';
         $params['arrjoin']['tb_category']['type'] = 'LEFT';
         $params['sort'] = $kolom;
         $params['order'] = $odr;
         $params['limit'] = 8;

         // // WHERE
         $where['tb_product.status'] = 'Y';
         $where['tb_product.delete'] = 'N';

         // Ambil data
         $product = $this->action->get_where_params('tb_product', $where, 'tb_product.*,tb_category.name AS category', $params);
         $category = $this->action->get_all('tb_category', ['status' => 'Y', 'delete' => 'N']);

         // SET DATA
         $data['product'] = $product;
         $data['category'] = $category;
      }
      // DISPLAY
      $this->display('dashboard/' . $page, $data);
   }

   public function report()
   {
      if (!isset($this->id_user)) {
         redirect('home');
      }
      $data = [];
      // GLBL
      $data['title'] = 'Tentang Kami';

      // LOAD JS
      $data['js_add'][] = '<script>var page = "report"</script>';
      $data['js_add'][] = '<script src="' . assets_url('admin/js/modul/dashboard/report.js') . '"></script>';
      $data['js_add'][] = '<script src="' . assets_url('public/leaflet/leaflet.js') . '"></script>';

      //   LOAD CSS
      $data['css_add'][] = '<link rel="stylesheet" href="' . assets_url('public/leaflet/leaflet.css') . '" />';

      $firstDate = date('Y-m-01');
      $lastDate = date('Y-m-t');

      // SET DATA
      $data['start_date'] = $firstDate;
      $data['end_date'] = $lastDate;

      // DISPLAY
      $this->display('dashboard/report', $data);
   }

   public function product()
   {
      // PARAMETER
      $search = $_GET['search'] ?? '';
      $id_category = $_GET['id_category'] ?? [];
      $mp = $this->action->get_single('tb_product', ['status' => 'Y', 'delete' => 'N'], 'MAX(price) AS max_price');
      $min_price = $_GET['min_price'] ?? 0;
      $max_price = $_GET['max_price'] ?? $mp->max_price;
      $offset = (isset($_GET['offset'])) ? $_GET['offset'] : 1;
      $limit = 6;
      $start = ($offset - 1) * $limit;

      $data = [];
      // GLBL
      $data['title'] = 'Listing Produk';
      // LOAD JS
      $data['js_add'][] = '<script>var page = "product"</script>';
      $data['js_add'][] = '<script src="' . assets_url('admin/js/modul/dashboard/product.js') . '"></script>';

      // SET PAGE

      if (!isset($this->id_user) || $this->id_role == 2) {
         // GET DATA
         $kolom = 'tb_product.create_date';
         $odr = 'DESC';
         // // PARAMS
         $params['arrjoin']['tb_category']['statement'] = 'tb_category.id_category = tb_product.id_category';
         $params['arrjoin']['tb_category']['type'] = 'LEFT';
         $params['sort'] = $kolom;
         $params['order'] = $odr;

         // // WHERE
         $where['tb_product.status'] = 'Y';
         $where['tb_product.delete'] = 'N';

         // SEARCH
         if ($search) {
            $params['columnsearch'][] = 'tb_product.name';
            $params['columnsearch'][] = 'tb_category.name';
            $params['search'] = $search;
         }
         // CATEGORY
         if ($id_category) {
            if (!empty($id_category) && is_array($id_category)) {
               $where['tb_product.id_category'] = $id_category;
            }
         }

         if ($min_price) {
            $where['tb_product.price >='] = $min_price;
         }

         if ($max_price) {
            $where['tb_product.price <='] = $max_price;
         }

         // Ambil data
         $jumlah = $this->action->cnt_where_params('tb_product', $where, $params);

         $params['limit'] = $limit;
         $params['offset'] = $start;

         $product = $this->action->get_where_params('tb_product', $where, 'tb_product.*,tb_category.name AS category', $params);
         $category = $this->action->get_all('tb_category', ['status' => 'Y', 'delete' => 'N']);

         // SET DATA
         $data['product'] = $product;
         $data['category'] = $category;
      }
      $data['search'] = $search;
      $data['id_category'] = $id_category;
      $data['min_price'] = $min_price;
      $data['max_price'] = $max_price;
      $data['mp'] = $mp->max_price ?? 0;

      $data['jumlah'] = $jumlah;
      $data['offset'] = $offset;
      $data['start'] = $start;
      $data['total'] = ($jumlah > 0) ? ($jumlah / $limit) : 0;
      // DISPLAY
      $this->display('dashboard/product', $data);
   }

   public function cart()
   {
      // PARAMS GET
      $code = $_GET['code'] ?? '';
      $data = [];
      // GLBL
      $data['title'] = 'Keranjang Saya';

      // LOAD JS
      $data['js_add'][] = '<script>var page = "cart"</script>';
      $data['js_add'][] = '<script src="' . assets_url('admin/js/modul/dashboard/cart.js') . '"></script>';
      $data['js_add'][] = '<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-gTOvTZnFur1aDYZQ"></script>';


      // GET
      $where['tb_product.delete'] = 'N';
      $where['tb_product.status'] = 'Y';
      $where['tb_cart.id_user'] = $this->id_user;

      $params['arrjoin']['tb_product']['statement'] = 'tb_product.id_product = tb_cart.id_product';
      $params['arrjoin']['tb_product']['type'] = 'LEFT';

      // Ambil data
      $result = $this->action->get_where_params('tb_cart', $where, 'tb_product.*,tb_cart.qty,tb_cart.id_cart', $params);

      $total_buy = 0;
      if ($result) {
         foreach ($result as $key) {
            $price = $key->price * $key->qty;
            $total_buy += $price;
         }
      }
      $ship = [];
      $disabled = 0;
      if ($code) {
         $ses = session(WEB_NAME . '_shipping');
         $ship = $ses[$code] ?? [];
         $disabled = (!empty($ship)) ? 1 : 0;
      }
      // SET DATA
      $data['total_price'] = $total_buy;
      $data['ship'] = $ship;
      $data['disabled'] = $disabled;
      $data['paramscode'] = $code;


      // DISPLAY
      $this->display('dashboard/cart', $data);
   }

   public function detail_product()
   {
      $id = $_POST['id'] ?? 0;
      if (!$id) {
         echo "PRODUK TIDAK VALID";
         exit;
      }
      // GET DATA
      // // PARAMS
      $params['arrjoin']['tb_category']['statement'] = 'tb_category.id_category = tb_product.id_category';
      $params['arrjoin']['tb_category']['type'] = 'LEFT';

      // // WHERE
      $where['tb_product.status'] = 'Y';
      $where['tb_product.delete'] = 'N';
      $where['tb_product.id_product'] = $id;

      // Ambil data
      $product = $this->action->get_where_params('tb_product', $where, 'tb_product.*,tb_category.name AS category', $params);
      if (!$product) {
         echo "PRODUK TIDAK DITEMUKAN";
         exit;
      }
      $result = $product[0];
      $data['result'] = $result;
      sleep(1);
      $this->view('dashboard/modal/detail_product', $data, FALSE);
   }

   public function addCart()
   {
      $id_product = $_POST['id_product'] ?? 0;
      if (!$id_product) {
         $data['status'] = false;
         $data['alert']['message'] = 'Data produk tidak valid!';
         echo json_encode($data);
         exit;
      }
      $result = $this->action->get_single('tb_product', ['id_product' => $id_product, 'status' => 'Y', 'delete' => 'N']);
      if (!$result) {
         $data['status'] = false;
         $data['alert']['message'] = 'Data produk tidak ditemukan!';
         echo json_encode($data);
         exit;
      }
      $cek = $this->action->get_single('tb_cart', ['id_user' => $this->id_user, 'id_product' => $id_product]);
      $set['id_user'] = $this->id_user;
      if ($cek) {
         $set['qty'] = ($cek->qty + 1);
      } else {
         $set['qty'] = 1;
      }
      $set['id_product'] = $id_product;
      if ($cek) {
         $action = $this->action->update('tb_cart', $set, ['id_cart' => $cek->id_cart]);
      } else {
         $action = $this->action->insert('tb_cart', $set);
      }

      sleep(1);
      if ($action) {
         $data['status'] = true;
         $data['alert']['message'] = '<b>' . $result->name . '</b> berhasil ditambahkan ke keranjang';
         echo json_encode($data);
         exit;
      } else {
         $data['status'] = false;
         $data['alert']['message'] = '<b>' . $result->name . '</b> gagal ditambahkan ke keranjang';
         echo json_encode($data);
         exit;
      }
   }


   public function setupCart()
   {
      $id_cart = $_POST['id'] ?? 0;
      $qty = $_POST['qty'] ?? 0;

      $set['qty'] = $qty;
      $update = $this->action->update('tb_cart', $set, ['id_cart' => $id_cart]);
      if ($update) {
         $data['status'] = true;
      } else {
         $data['status'] = false;
      }
      echo json_encode($data);
      exit;
   }


   public function get_form_shipping()
   {
      $code = $_POST['code'] ?? '';
      $address = $_POST['address'] ?? '';
      $setting = $this->action->get_single('tb_setting', ['id_setting' => 1]);
      $dtc = $setting->shipping_code;
      $arr_dtc = json_decode($dtc);
      if (!$dtc || !isset($arr_dtc->id_subdistrict) || !isset($arr_dtc->id_district) || !isset($arr_dtc->id_city) || !isset($arr_dtc->id_province)) {
         $data['status'] = false;
         $data['message'] = 'Lokasi tempat pengiriman belum di setting oleh admin!';
         echo json_encode($data);
         exit;
      } else {
         // GET PROVINCE
         $province = rajaongkir_request('destination/province', 'GET');
         // GET
         $where['tb_product.delete'] = 'N';
         $where['tb_product.status'] = 'Y';
         $where['tb_cart.id_user'] = $this->id_user;

         $params['arrjoin']['tb_product']['statement'] = 'tb_product.id_product = tb_cart.id_product';
         $params['arrjoin']['tb_product']['type'] = 'LEFT';

         // Ambil data
         $cart = $this->action->get_where_params('tb_cart', $where, 'tb_product.*,tb_cart.qty,tb_cart.id_cart', $params);
         $total_buy = 0;
         $total_weight = 0;

         if ($cart) {
            foreach ($cart as $key) {
               $total_buy += $key->qty;
               $total_weight += ($key->qty * $key->weight);
            }
         }
         // SET DATA
         $data['province'] = $province;
         $data['total_produk'] = ($cart) ? count($cart) : 0;
         $data['total_buy'] = $total_buy;
         $data['total_weight'] = $total_weight;
         $data['shipping_code'] = ($code) ? explode('|', $code) : [];
         $data['address'] = ($address) ? $address : '';

         $data['status'] = true;
         $data['html'] = $this->view('dashboard/modal/form_alamat', $data, FALSE, TRUE);
         echo json_encode($data);
         exit;
      }
   }


   public function get_city()
   {
      $id_province = $_POST['id_province'] ?? 0;
      if (!$id_province) {
         $data['status'] = false;
         $data['message'] = 'Pilih provinsi terlebih dahulu';
         echo json_encode($data);
         exit;
      }

      // GET CITY
      $city = rajaongkir_request('destination/city/' . $id_province, 'GET');
      $option = '';
      if ($city['data']['meta']['code'] == 200) {
         $option .= '<option value="">Pilih Kota</option>';
         foreach ($city['data']['data'] as $key) {
            $option .= '<option data-name="' . $key['name'] . '" value="' . $key['id'] . '">' . $key['name'] . '</option>';
         }
      }

      $data['status'] = true;
      $data['option'] = $option;
      echo json_encode($data);
      exit;
   }

   public function get_district()
   {
      $id_city = $_POST['id_city'] ?? 0;
      if (!$id_city) {
         $data['status'] = false;
         $data['message'] = 'Pilih kota terlebih dahulu';
         echo json_encode($data);
         exit;
      }

      // GET DISTRICT
      $district = rajaongkir_request('destination/district/' . $id_city, 'GET');
      $option = '';
      if ($district['data']['meta']['code'] == 200) {
         $option .= '<option value="">Pilih Kecamatan</option>';
         foreach ($district['data']['data'] as $key) {
            $option .= '<option data-name="' . $key['name'] . '" value="' . $key['id'] . '">' . $key['name'] . '</option>';
         }
      }

      $data['status'] = true;
      $data['option'] = $option;
      echo json_encode($data);
      exit;
   }

   public function get_subdistrict()
   {
      $id_district = $_POST['id_district'] ?? 0;
      if (!$id_district) {
         $data['status'] = false;
         $data['message'] = 'Pilih kecamatan terlebih dahulu';
         echo json_encode($data);
         exit;
      }

      // GET SUBDISTRICT
      $subdistrict = rajaongkir_request('destination/sub-district/' . $id_district, 'GET');
      $option = '';
      if ($subdistrict['data']['meta']['code'] == 200) {
         $option .= '<option value="">Pilih Kelurahan / Desa</option>';
         foreach ($subdistrict['data']['data'] as $key) {
            $option .= '<option data-name="' . $key['name'] . '" value="' . $key['id'] . '">' . $key['name'] . '</option>';
         }
      }

      $data['status'] = true;
      $data['option'] = $option;
      echo json_encode($data);
      exit;
   }

   public function get_expedisi()
   {
      $id_district = $_POST['id_district'] ?? 0;
      $id_subdistrict = $_POST['id_subdistrict'] ?? 0;
      $total_weight = $_POST['total_weight'] ?? 0;

      $setting = $this->action->get_single('tb_setting', ['id_setting' => 1]);
      $dtc = $setting->shipping_code;
      $arr_dtc = json_decode($dtc);
      if (!$dtc || !isset($arr_dtc->id_subdistrict) || !isset($arr_dtc->id_district) || !isset($arr_dtc->id_city) || !isset($arr_dtc->id_province)) {
         $data['status'] = false;
         $data['message'] = 'Lokasi tempat pengiriman belum di setting oleh admin!';
         echo json_encode($data);
         exit;
      } else {
         $params = [
            'origin'      => $arr_dtc->id_district,
            'destination' => $id_district,
            'weight'      => $total_weight,
            'courier'     => 'jne:sicepat:ide:sap:jnt:ninja:tiki:lion:anteraja:pos:ncs:rex:rpx:sentral:star:wahana:dse',
            'price'       => 'lowest'
         ];

         $headers = [
            'Content-Type: application/x-www-form-urlencoded'
         ];

         $response = rajaongkir_request('calculate/district/domestic-cost', 'POST', $params, $headers);

         if ($response['data']['meta']['code'] == 200) {
            $data['result'] = $response['data']['data'];
            $return['html'] = $this->view('dashboard/modal/list_expedisi', $data, FALSE, TRUE);
            echo json_encode($return);
            exit;
         } else {
            $data['status'] = false;
            $data['message'] = 'Invalid code! Silahkan coba lagi nanti';
            $data['cek'] = $response;
            echo json_encode($data);
            exit;
         }
      }
   }


   public function ongkir_setup()
   {
      // VARIABEL
      $arrVar['id_province']             = 'Provinsi';
      $arrVar['id_city']                 = 'Kota';
      $arrVar['id_district']             = 'Kecamatan';
      $arrVar['id_subdistrict']          = 'Kelurahan / desa';
      $arrVar['address']          = 'Alamat';

      // INFORMASI UMUM
      foreach ($arrVar as $var => $value) {
         $$var = $_POST[$var] ?? '';
         if (!$$var) {
            $data['required'][] = ['req_' . $var, $value . ' tidak boleh kosong !'];
            $arrAccess[] = false;
         } else {
            if ($$var === '') {
               $data['required'][] = ['req_' . $var, $value . " tidak boleh kosong!"];
               $arrAccess[] = false;
            } else {
               $arrAccess[] = true;
            }
         }
      }
      if (!in_array(false, $arrAccess)) {
         $ongkir = $_POST['ongkir'] ?? '';
         if (!$ongkir) {
            $data['status'] = false;
            $data['alert']['message'] = 'Pilih ekspedisi terlebih dahulu!';
            echo json_encode($data);
            exit;
         }
         $session['shipping_code'] = $id_province . '|' . $id_city . '|' . $id_district . '|' . $id_subdistrict;
         $arrVar2['province']             = 'Provinsi';
         $arrVar2['city']                 = 'Kota';
         $arrVar2['district']             = 'Kecamatan';
         $arrVar2['subdistrict']          = 'Kelurahan / desa';
         $arrVar2['code']          = 'Kode pengiriman';
         $arrVar2['service']          = 'Servis pengiriman';
         $arrVar2['name']          = 'Nama pengiriman';
         $arrVar2['cost']          = 'Ongkir';
         $arrVar2['etd']          = 'Estimasi';
         $arrVar2['description']          = 'Deskripsi';

         // INFORMASI UMUM
         foreach ($arrVar2 as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
               $data['status'] = false;
               $data['alert']['message'] = $value . ' tidak valid! Silahkan isi ulang';
               echo json_encode($data);
               exit;
            } else {
               $session[$var] = $$var;
            }
         }

         $session['address'] = $address;

         $paramscode = date('YmdHis');
         unset($_SESSION[WEB_NAME . '_shipping']);
         $_SESSION[WEB_NAME . '_shipping'][$paramscode] = $session;

         $data['status'] = true;
         $data['alert']['message'] = 'Data pengiriman dan ongkos kirim berhasil di simpan!';
         $data['modal']['id'] = '#modalAlamat';
         $data['modal']['action'] = 'hide';
         $data['load'][0]['parent'] = '#base_pane';
         $data['load'][0]['reload'] = base_url('cart') . '?code=' . $paramscode . ' #reload_pane';
         $data['prop'][0]['parent'] = '.normalize-button';
         $data['prop'][0]['one'] = 'disabled';
         $data['prop'][0]['two'] = true;
      } else {
         $data['status'] = false;
      }
      sleep(1.5);
      echo json_encode($data);
      exit;
   }

   // public function get_user_session()
   // {
   //    header('Content-Type: application/json');

   //    // Get user data
   //    $userData = [
   //       'name' => $this->session->userdata('alatberat_name'),
   //       'phone' => $this->session->userdata('alatberat_phone'),
   //       'email' => $this->session->userdata('alatberat_email')
   //    ];

   //    // Debug log
   //    error_log('Session Data: ' . json_encode($userData));

   //    if (empty($userData['name']) || empty($userData['phone']) || empty($userData['email'])) {
   //       echo json_encode([
   //          'status' => false,
   //          'message' => 'Data pengguna tidak lengkap',
   //          'debug' => $userData
   //       ]);
   //       return;
   //    }

   //    echo json_encode($userData);
   // }

   public function token()
   {
      // Set response header untuk JSON
      header('Content-Type: application/json');

      try {
         require_once __DIR__ . '/../config/midtrans.php';

         $orderId = "TRX-" . date('YmdHis') . "-" . rand(1000, 9999);

         // Ambil data JSON dari frontend
         $rawData = file_get_contents("php://input");
         $postData = json_decode($rawData, true);

         // Debug: log data yang diterima
         error_log('Raw Data: ' . $rawData);
         error_log('Post Data: ' . json_encode($postData));

         $ongkir = isset($postData['ongkir']) ? (int)$postData['ongkir'] : 0;
         $activeCode = isset($postData['active_code']) ? $postData['active_code'] : '';
         $subtotal = isset($postData['subtotal']) ? (int)$postData['subtotal'] : 0;

         // Ambil data user
         $user = $this->action->get_single('tb_user', ['id_user' => $this->id_user]);
         if (!$user) {
            throw new Exception('User not found');
         }

         // Ambil data cart
         $where['tb_product.delete'] = 'N';
         $where['tb_product.status'] = 'Y';
         $where['tb_cart.id_user'] = $this->id_user;

         $params_cart['arrjoin']['tb_product']['statement'] = 'tb_product.id_product = tb_cart.id_product';
         $params_cart['arrjoin']['tb_product']['type'] = 'LEFT';

         $result = $this->action->get_where_params('tb_cart', $where, 'tb_product.*, tb_cart.qty, tb_cart.id_cart', $params_cart);

         if (!$result || empty($result)) {
            throw new Exception('Cart is empty');
         }

         $total_buy = 0;
         $item_details = [];

         foreach ($result as $key) {
            $price = (int)$key->price;
            $qty = (int)$key->qty;
            $subtotal_item = $price * $qty;
            $total_buy += $subtotal_item;

            $item_details[] = [
               'id' => (string)$key->id_product,
               'price' => $price,
               'quantity' => $qty,
               'name' => substr(trim($key->name), 0, 50)
            ];
         }

         // Tambahkan ongkir sebagai item terpisah
         if ($ongkir > 0) {
            $item_details[] = [
               'id' => 'SHIPPING',
               'price' => $ongkir,
               'quantity' => 1,
               'name' => 'Ongkos Kirim'
            ];
         }

         $grossAmount = $total_buy + $ongkir;

         // Validasi gross amount
         if ($grossAmount <= 0) {
            throw new Exception('Invalid gross amount: ' . $grossAmount);
         }

         // Parameter minimal untuk Midtrans
         $params = [
            'transaction_details' => [
               'order_id' => $orderId,
               'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
               'first_name' => trim($user->name),
               'email' => trim($user->email),
               'phone' => isset($user->phone) ? trim($user->phone) : '+628123456789'
            ],
            'item_details' => $item_details,
            'enabled_payments' => [
               'credit_card',
               'cimb_clicks',
               'bca_klikbca',
               'bca_klikpay',
               'bri_epay',
               'echannel',
               'permata_va',
               'bca_va',
               'bni_va',
               'other_va',
               'gopay',
               'indomaret',
               'danamon_online',
               'akulaku'
            ]
         ];

         // Debug: log params
         error_log('Midtrans Params: ' . json_encode($params));

         // Generate snap token
         $snapToken = \Midtrans\Snap::getSnapToken($params);

         if (!$snapToken) {
            throw new Exception('Failed to generate snap token');
         }

         $response = [
            'status' => true,
            'token' => $snapToken,
            'order_id' => $orderId,
            'gross_amount' => $grossAmount
         ];

         error_log('Success Response: ' . json_encode($response));
         echo json_encode($response);
      } catch (Exception $e) {
         error_log('Midtrans Token Error: ' . $e->getMessage());
         error_log('Stack trace: ' . $e->getTraceAsString());

         $response = [
            'status' => false,
            'error' => $e->getMessage(),
            'message' => 'Gagal mengambil token pembayaran'
         ];

         echo json_encode($response);
      }
      exit;
   }


   public function save_transaction()
   {
      $rawData = file_get_contents("php://input");
      $data = json_decode($rawData, true);

      if (!$data || !isset($data['transaction_id'])) {
         http_response_code(400);
         echo json_encode(['status' => false, 'message' => 'Data transaksi tidak valid']);
         return;
      }

      // Get shipping session data
      $ses = session(WEB_NAME . '_shipping');
      $active_code = $data['active_code'] ?? null;
      $ship = $ses[$active_code] ?? [];

      if (empty($ship)) {
         echo json_encode([
            'status' => false,
            'message' => 'Data pengiriman tidak ditemukan'
         ]);
         return;
      }

      // Get cart items
      $where['tb_product.delete'] = 'N';
      $where['tb_product.status'] = 'Y';
      $where['tb_cart.id_user'] = $this->id_user;

      $params['arrjoin']['tb_product']['statement'] = 'tb_product.id_product = tb_cart.id_product';
      $params['arrjoin']['tb_product']['type'] = 'LEFT';

      $cart_items = $this->action->get_where_params('tb_cart', $where, 'tb_product.*, tb_cart.qty, tb_cart.id_cart', $params);

      if (!$cart_items) {
         echo json_encode([
            'status' => false,
            'message' => 'Keranjang kosong'
         ]);
         return;
      }

      // Calculate totals
      $total_amount = 0;
      $order_details = [];
      foreach ($cart_items as $item) {
         $subtotal = $item->price * $item->qty;
         $total_amount += $subtotal;

         $order_details[] = [
            'product_id' => $item->id_product,
            'product_name' => $item->name,
            'quantity' => $item->qty,
            'price' => $item->price,
            'weight' => $item->weight,
            'total_weight' => $item->weight * $item->qty,
            'subtotal' => $subtotal
         ];
      }

      // Prepare transaction data
      $transaction = [
         'code_trx' => $data['transaction_id'],
         'order_id' => $data['order_id'],
         'id_user' => $this->id_user,
         'status' => $data['status_code'],
         'payment_type' => $data['payment_type'],
         'invoice_midtrans' => $data['pdf_url'] ?? null,
         'shipping_code' => $ship['shipping_code'],
         'shipping_detail' => json_encode($ship),
         'shipping_courier' => $ship['name'],
         'shipping_service' => $ship['service'],
         'shipping_price' => $ship['cost'],
         'shipping_estimation' => $ship['etd'],
         'shipping_address' => $ship['address'],
         'payment_date' => date('Y-m-d H:i:s'),
         'create_date' => date('Y-m-d H:i:s')
      ];

      // Begin transaction
      $this->db->beginTransaction();

      try {
         // Insert transaction
         $transaction_id = $this->action->insert('tb_transaction', $transaction);

         if (!$transaction_id) {
            throw new Exception('Gagal menyimpan transaksi utama');
         }

         // Insert transaction details
         $transaction_details = [];
         foreach ($cart_items as $item) {
            $transaction_details[] = [
               'id_transaction' => $transaction_id,
               'id_product' => $item->id_product,
               'name' => $item->name,
               'price' => $item->price,
               'qty' => $item->qty,
               'weight' => $item->weight,
               'total' => ($item->price * $item->qty),
               'total_weight' => ($item->weight * $item->qty)
            ];
         }

         $detail_insert = $this->action->insert_batch('tb_transaction_detail', $transaction_details);

         if (!$detail_insert) {
            throw new Exception('Gagal menyimpan detail transaksi');
         }

         // Clear cart
         $this->action->delete('tb_cart', ['id_user' => $this->id_user]);

         // Commit transaction
         $this->db->commit();

         echo json_encode([
            'status' => true,
            'message' => 'Transaksi berhasil disimpan',
            'reload' => true
         ]);
      } catch (Exception $e) {
         // Rollback on error
         $this->db->rollBack();

         error_log('Transaction Error: ' . $e->getMessage());

         echo json_encode([
            'status' => false,
            'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
         ]);
      }
   }






   public function print_transaction()
   {
      $firstDate = date('Y-m-01');
      $lastDate = date('Y-m-t');
      $start_date = $_POST['start_date'] ?? $firstDate;
      $end_date = $_POST['end_date'] ?? $lastDate;
      $where = [];

      $filename = 'Laporan-Transaksi';
      $header = [];
      $body = [];

      if (!empty($start_date)) {
         $filename .= '-' . date('d-m-Y', strtotime($start_date));
         $where['DATE(tb_transaction.create_date) >= '] = $start_date;
      }
      if (!empty($end_date)) {
         $filename .= '-' . date('d-m-Y', strtotime($end_date));
         $where['DATE(tb_transaction.create_date) <= '] = $end_date;
      }

      $filename .= '.xlsx';


      $params['arrjoin']['tb_user']['statement'] = 'tb_user.id_user = tb_transaction.id_user';
      $params['arrjoin']['tb_user']['type'] = 'LEFT';
      $kolom = 'tb_transaction.create_date';
      $odr = 'DESC';

      // Ambil data
      $result = $this->action->get_where_params('tb_transaction', $where, 'tb_transaction.*,tb_user.name,tb_user.email,tb_user.image,(SELECT SUM(total) FROM tb_transaction_detail WHERE tb_transaction.id_transaction = tb_transaction_detail.id_transaction) AS total', $params);

      $params2['sort'] = 'id_transaction';
      $params2['order'] = 'ASC';
      $td = $this->action->get_where_params('tb_transaction_detail', [], 'tb_transaction_detail.*', $params2);
      $list = [];
      if ($td) {
         $id_td = 0;
         $no = 0;
         foreach ($td as $key) {
            if ($id_td != $key->id_transaction) {
               $id_td = $key->id_transaction;
               $no = 0;
            }
            $num = $no++;
            $list[$id_td][$num]['id_product'] = $key->id_product;
            $list[$id_td][$num]['product'] = $key->name;
            $list[$id_td][$num]['price'] = $key->price;
            $list[$id_td][$num]['qty'] = $key->qty;
            $list[$id_td][$num]['total'] = $key->total;
         }
      }
      // Header kolom
      $header = [
         'Tanggal',
         'Nama Pemesan',
         'Email Pembuat',
         'Detail',
         'Harga',
         'Total Harga Produk',
         'Total'
      ];

      // Body data
      if ($result) {
         foreach ($result as $key) {
            $detail = '';
            $total = '';
            $price = '';
            if (isset($list[$key->id_transaction])) {
               $no = 0;
               foreach ($list[$key->id_transaction] as $row) {
                  $num = $no++;
                  if ($num == 0) {
                     $price .= $row['price'];
                     $total .= $row['total'];
                     $detail .= $row['product'] . '(' . $row['qty'] . ')';
                  } else {
                     $price .= ',' . $row['price'];
                     $total .= ',' . $row['total'];
                     $detail .= ',' . $row['product'] . '(' . $row['qty'] . ')';
                  }
               }
            }
            $body[] = [
               $key->create_date,
               $key->name,
               $key->email,
               $detail,
               $price,
               $total,
               $key->total
            ];
         }
      }

      export_excel($filename, $header, $body);
   }
}
