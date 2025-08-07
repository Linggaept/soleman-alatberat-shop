<?php

class Setting extends UserController
{
    var $id_user = '';
    var $id_role = '';
    public function __construct()
    {
        $this->action = $this->model('M_action');
        $this->id_user = session(WEB_NAME.'_id_user');
        $this->id_role = session(WEB_NAME.'_id_role');
        $this->db = new Database;
        if (!isset($this->id_user)) {
            redirect('dashboard');
        }
    }

    public function index(){
        if (!in_array($this->id_role,[1])) {
            redirect('dashboard');
        }
        $page = '';
        if (isset($_GET['page']) && $_GET['page'] != '') {
            $page = $_GET['page'];
        }
        $data = [];
        // GLBL
        $data['title'] = 'setting';
        $data['subtitle'] = 'setting lanjutan website';

        // LOAD JS
        $data['js_add'][] = '<script>var page = "dashboard"</script>';
        $data['js_add'][] = '<script src="'.assets_url('admin/js/modul/setting/logo.js').'"></script>';
        $data['js_add'][] = '<script src="'.assets_url('admin/js/modul/setting/umum.js').'"></script>';

        // GET DATA
        $setting = $this->action->get_single('tb_setting',['id_setting' => 1]);
        $result = $setting;
        $phone = $this->action->get_all('tb_web_phone',['id_setting' =>1]);
        $email = $this->action->get_all('tb_web_email',['id_setting' =>1]);
        $sosmed = $this->action->get_where_params('tb_sosmed',[],'tb_sosmed.*,(SELECT url FROM tb_sosmed_setting WHERE tb_sosmed_setting.id_sosmed = tb_sosmed.id_sosmed AND tb_sosmed_setting.id_setting = 1) AS url,(SELECT name_sosmed FROM tb_sosmed_setting WHERE tb_sosmed_setting.id_sosmed = tb_sosmed.id_sosmed AND tb_sosmed_setting.id_setting = 1) AS name_sosmed',[]);


        // SET DATA
        $data['result'] = $result;
        $data['phone'] = $phone;
        $data['email'] = $email;
        $data['sosmed'] = $sosmed;
        $data['page'] = $page;
        
        // DISPLAY
        $this->display('setting/index',$data);
    }

    public function profile(){
        $data = [];
        // GLBL
        $data['title'] = 'Profil';
        $data['subtitle'] = 'Pengaturan data pribadi';

        // LOAD JS
        $data['js'][] = '<script>var page = "profile"</script>';
        $data['js'][] = '<script src="' . assets_url('admin/') . 'js/modul/setting/profile.js"></script>';

        $result = $this->action->get_single('tb_user',['id_user' => $this->id_user]);

        $data['result'] = $result;

        $this->display('setting/profile',$data);
    }

    public function get_form_shipping()
    {
        // GET PROVINCE
        $province = rajaongkir_request('destination/province', 'GET');
        $setting = $this->action->get_single('tb_setting',['id_setting' => 1]);

        // PROSES
        $city = [];
        $district = [];
        $subdistrict = [];
        $sp = json_decode($setting->shipping_code);
        // SET DATA
        $data['province'] = $province;
        $data['ship'] = $sp;
        

        sleep(1);
        $return['html'] = $this->view('setting/modal/form_alamat',$data,FALSE,TRUE);
        $return['id_province'] = (isset($sp->id_province)) ? $sp->id_province : 0;
        

        echo json_encode($return);
        exit;
        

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
        $city = rajaongkir_request('destination/city/'.$id_province, 'GET');
        $option = '';
        if ($city['data']['meta']['code'] == 200) {
            $option .= '<option value="">Pilih Kota</option>';
            foreach ($city['data']['data'] as $key) {
                $option .= '<option data-name="'.$key['name'].'" value="'.$key['id'].'">'.$key['name'].'</option>';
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
        $district = rajaongkir_request('destination/district/'.$id_city, 'GET');
        $option = '';
        if ($district['data']['meta']['code'] == 200) {
            $option .= '<option value="">Pilih Kecamatan</option>';
            foreach ($district['data']['data'] as $key) {
                $option .= '<option data-name="'.$key['name'].'" value="'.$key['id'].'">'.$key['name'].'</option>';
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
        $subdistrict = rajaongkir_request('destination/sub-district/'.$id_district, 'GET');
        $option = '';
        if ($subdistrict['data']['meta']['code'] == 200) {
            $option .= '<option value="">Pilih Kelurahan / Desa</option>';
            foreach ($subdistrict['data']['data'] as $key) {
                $option .= '<option data-name="'.$key['name'].'" value="'.$key['id'].'">'.$key['name'].'</option>';
            }
        }

        $data['status'] = true;
        $data['option'] = $option;
        echo json_encode($data);
        exit;

    }


    public function update_shipping()
    {
        $arr_code = [];
        $arr_detail = [];
        // VARIABEL
        $arrVar['id_province']         = 'Provinsi';
        $arrVar['id_city']             = 'Kota';
        $arrVar['id_district']         = 'Kecamatan';
        $arrVar['id_subdistrict']      = 'Kelurahan / desa';

        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_shipping_' . $var, $value.' tidak boleh kosong!'];
                $arrAccess[] = false;
            } else {
                $arrAccess[] = true;
                $arr_code[$var] = $$var;
            }
        }

        
        if (!in_array(false, $arrAccess)) {
            // VARIABEL
            $arrVar2['province']         = 'Provinsi';
            $arrVar2['city']             = 'Kota';
            $arrVar2['district']         = 'Kecamatan';
            $arrVar2['subdistrict']      = 'Kelurahan / desa';

            // INFORMASI UMUM
            foreach ($arrVar2 as $var => $value) {
                $$var = $_POST[$var] ?? '';
                if (!$$var) {
                    $data['status'] = false;
                    $data['alert']['message'] = $value.' tidak valid! Silahkan isi ulang';
                    echo json_encode($data);
                    exit;
                }
                $arr_detail[$var] = $$var;
            }

            $post['shipping_code'] = json_encode($arr_code);
            $post['shipping_detail'] = json_encode($arr_detail);

            $update = $this->action->update('tb_setting',$post,['id_setting' => 1]);
            if ($update) {
                $data['reload'] = true;
                $data['status'] = true;
                $data['alert']['message'] = 'Berhasil memperbarui koordinat toko!';
                echo json_encode($data);
                exit;
            }else{
                $data['status'] = false;
                $data['alert']['message'] = 'Gagal memperbarui koordinat gudang! Coba lagi nanti atau hubungi admin';
                echo json_encode($data);
                exit;
            }


        }else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }

    // FUNCTION SOSMED
    public function tambah_sosmed()
    {
        // VARIABEL
        $arrVar['icon']             = 'Icon';
        $arrVar['name']             = 'Nama';

        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_sosmed_' . $var, $value.' tidak boleh kosong!'];
                $arrAccess[] = false;
            } else {
                $post[$var] = trim($$var);
                $arrAccess[] = true;
            }
        }

        $url = $_POST['url'] ?? null;
        if (!in_array(false, $arrAccess)) {
            $insert = $this->action->insert('tb_sosmed', $post);
            if ($insert) {
                if ($url) {
                    $cek = $this->action->get_single('tb_sosmed_setting',['id_setting' => 1,'id_sosmed' => $insert]);
                    if ($cek) {
                        $this->action->delete('tb_sosmed_setting',['id_sosmed_setting' => $cek->id_sosmed_setting]);
                    }
                    $in['id_sosmed'] = $insert;
                    $in['url'] = $url;
                    $in['id_setting'] = 1;
                    $this->action->insert('tb_sosmed_setting',$in);
                    
                }
                $data['status'] = true;
                $data['alert']['message'] = 'Berhasil ditambahkan!';
                $data['reload'] = true;
            } else {
                $data['status'] = false;
                $data['alert']['message'] = 'Gagal ditambahkan!';
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }

    public function ubah_sosmed()
    {
        // VARIABEL
        $arrVar['id_sosmed']             = 'ID';
        $arrVar['icon']             = 'Icon';
        $arrVar['name']             = 'Nama';

        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_sosmed_' . $var, $value.' tidak boleh kosong!'];
                $arrAccess[] = false;
            } else {
                $post[$var] = trim($$var);
                $arrAccess[] = true;
            }
        }

        $url = $_POST['url'] ?? null;
        $result = $this->action->get_single('tb_sosmed', ['id_sosmed' => $id_sosmed]);

        if (!in_array(false, $arrAccess)) {
            $update = $this->action->update('tb_sosmed', $post, ['id_sosmed' => $id_sosmed]);
            if ($update) {
                if ($url) {
                    $cek = $this->action->get_single('tb_sosmed_setting',['id_setting' => 1,'id_sosmed' => $result->id_sosmed]);
                    if ($cek) {
                        $this->action->delete('tb_sosmed_setting',['id_sosmed_setting' => $cek->id_sosmed_setting]);
                    }
                    $in['id_sosmed'] = $result->id_sosmed;
                    $in['url'] = $url;
                    $in['id_setting'] = 1;
                    $this->action->insert('tb_sosmed_setting',$in);
                    
                }
                $data['status'] = true;
                $data['alert']['message'] = 'Data berhasil dirubah!';
                $data['reload'] = true;
            } else {
                $data['status'] = false;
                $data['alert']['message'] = 'Data gagal dirubah!';
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }

    public function hapus_sosmed()
    {
        $id = $_POST['id'] ?? 0;
        $res = $this->action->get_single('tb_sosmed',['id_sosmed' => $id]);
        if ($res) {
            $hapus = $this->action->delete('tb_sosmed',['id_sosmed' => $id]);
            if ($hapus) {
                $data['status'] = 200;
                $data['alert']['icon'] = 'success';
                $data['alert']['message'] = 'Data berhasil dihapus!';
                $data['reload'] = true;
            } else {
                $data['status'] = 500;
                $data['alert']['icon'] = 'warning';
                $data['alert']['message'] = 'Data gagal ditambahkan!';
            }
        }else{
            $data['status'] = 500;
            $data['alert']['icon'] = 'warning';
            $data['alert']['message'] = 'Data tidak ditemukan!';
        }
        

        echo json_encode($data);
        exit;
    }

    public function setup_sosmed()
    {
        $sosmed = $_POST['sosmed'] ?? '';
        $name_sosmed = $_POST['name_sosmed'] ?? '';
        // var_dump($sosmed);die;
        if ($sosmed) {
            $this->action->delete('tb_sosmed_setting', ['id_setting' => 1]);
            $set = [];
            $no = 0;
            foreach ($sosmed as $id => $value) {
                $num = $no++;
                $set[$num]['id_sosmed'] = $id;
                $set[$num]['id_setting'] = 1;
                $set[$num]['name_sosmed'] = (isset($name_sosmed[$id])) ? $name_sosmed[$id] : null;
                $set[$num]['url'] = $value ?? null;
            }

            $batch = $this->action->insert_batch('tb_sosmed_setting', $set);
        }
        $data['status'] = true;
        $data['alert']['message'] = 'Data berhasil dirubah';
        $data['reload'] = true;
        echo json_encode($data);
        exit;
    }



    // FUNCTION SEO
    public function ubah_seo()
    {
        // VARIABEL
        $arrVar['meta_title']            = 'Judul website';
        $arrVar['meta_author']            = 'Nama author';
        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_'.$var,$value.' tidak boleh kosong!'];
                $arrAccess[] = false;
            } else {
                $post[$var] = trim($$var);
                $arrAccess[] = true;
            }
        }
        $meta_keyword = $_POST['meta_keyword'] ?? '';
        $meta_description = $_POST['meta_description'] ??'';
        $meta_address = $_POST['meta_address'] ??'';
        $setting = $this->action->get_single('tb_setting',['id_setting' => 1]);
        if ($meta_keyword) {
            $meta_keyword = json_decode($meta_keyword, true);
            $aru = [];
            foreach ($meta_keyword as $key) {
                $val = str_replace(["'",'"',"`"], "", $key['value']);
                $aru[] = $val;
            }
            $post['meta_keyword'] = implode(',',$aru);
        }else{
             $post['meta_keyword'] = '';
        }
        $post['meta_description'] = $meta_description;
        $post['meta_address'] = $meta_address;

        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ??'';
        $name_phone = $_POST['name_phone'] ?? '';

        $p = [];
        $e = [];
        if ($phone) {
            $no = 0;
            foreach ($phone as $id => $ph) {
                if ($ph !='') {
                    $num = $no++;
                    $p[$num]['id_setting'] = 1;
                    $p[$num]['phone'] = $ph;
                    $p[$num]['name'] =  (isset($name_phone[$id])) ? $name_phone[$id] : NULL;
                }
            }
        }
        if ($email) {
            $no = 0;
            foreach ($email as $id => $em) {
                if ($em !='') {
                    if (!validasi_email($em)) {
                        $data['status'] = false;
                        $data['alert']['message'] = '<b>'.$em.'</b> tidak valid! ';
                        echo json_encode($data);
                        exit;
                    }
                    $num = $no++;
                    $e[$num]['id_setting'] = 1;
                    $e[$num]['email'] = $em;
                }
            }
        }
        if (!in_array(false, $arrAccess)) {
            
            $update = $this->action->update('tb_setting', $post, ['id_setting' => 1]);
            
            if ($update) {
                if ($p) {
                    $this->action->delete('tb_web_phone',['id_setting' => 1]);
                    $this->action->insert_batch('tb_web_phone',$p);
                }
                if ($e) {
                    $this->action->delete('tb_web_email',['id_setting' => 1]);
                    $this->action->insert_batch('tb_web_email',$e);
                }
                $data['status'] = true;
                $data['alert']['message'] = 'Data berhasil dirubah';
                $data['reload'] = true;
            } else {
                $data['status'] = false;
                 $data['alert']['message'] = 'Data gagal dirubah';
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }


    // FUNCTION LOGO
    public function update_logo()
    {
        $setting = $this->action->get_single('tb_setting', ['id_setting' => 1]);
        $tujuan = './data/setting/';

        if (!file_exists($tujuan)) {
            mkdir($tujuan, 0777, true);
        }

        $arrAccess = [];

        $names = [
            'logo' => $_POST['name_logo'] ?? '',
            'logo_white' => $_POST['name_logo_white'] ?? '',
            'icon' => $_POST['name_icon'] ?? '',
            'icon_white' => $_POST['name_icon_white'] ?? ''
        ];

        foreach ($names as $key => $nameVal) {
            if (!empty($_FILES[$key]['tmp_name']) || !empty($nameVal) || !empty($setting->{$key})) {
                $arrAccess[] = true;
            } else {
                $arrAccess[] = false;
            }
        }

        if (!in_array(true, $arrAccess)) {
            echo json_encode([
                'status' => false,
                'alert' => ['message' => 'Tidak ada data di rubah']
            ]);
            exit;
        }

        $post = [];

        foreach ($names as $field => $nameVal) {
            $file = $_FILES[$field] ?? null;
            $oldFile = $setting->{$field} ?? '';
            $filePath = $tujuan . $oldFile;

            if (!empty($file['tmp_name'])) {
                $config = [
                    'upload_path' => $tujuan,
                    'allowed_types' => ['png', 'jpg', 'jpeg', 'PNG', 'JPEG', 'JPG'],
                    'file' => $file
                ];

                $upload = upload_file($config);

                if ($upload['status'] === true) {
                    $post[$field] = $upload['data']['nama'];

                    // Hapus file lama (wajib, dengan delay + fallback)
                    if (!empty($oldFile) && file_exists($filePath)) {
                        @chmod($filePath, 0777);
                        usleep(200000); // 200ms delay untuk lepas lock Windows
                        if (!@unlink($filePath)) {
                            // Fallback: rename dulu, hapus setelah script selesai
                            $backupName = $filePath . '_delete_' . time();
                            if (@rename($filePath, $backupName)) {
                                register_shutdown_function(function () use ($backupName) {
                                    @unlink($backupName);
                                });
                            }
                        }
                    }
                } else {
                    echo json_encode([
                        'status' => false,
                        'alert' => ['message' => $upload['message']]
                    ]);
                    exit;
                }
            } else {
                // Jika user ingin menghapus file lama (kosongin value)
                if (empty($nameVal)) {
                    if (!empty($oldFile) && file_exists($filePath)) {
                        @chmod($filePath, 0777);
                        usleep(200000);
                        if (!@unlink($filePath)) {
                            $backupName = $filePath . '_delete_' . time();
                            if (@rename($filePath, $backupName)) {
                                register_shutdown_function(function () use ($backupName) {
                                    @unlink($backupName);
                                });
                            }
                        }
                    }
                    $post[$field] = '';
                }
            }
        }

        if (!empty($post)) {
            $update = $this->action->update('tb_setting', $post, ['id_setting' => 1]);
            $data = [
                'status' => $update ? true : false,
                'alert' => ['message' => $update ? 'Data berhasil dirubah' : 'Data gagal dirubah'],
                'reload' => $update ? true : false
            ];
        } else {
            $data = [
                'status' => false,
                'alert' => ['message' => 'Tidak ada data di rubah']
            ];
        }

        sleep(1.5);
        echo json_encode($data);
        exit;
    }






    // FUNCTION UPDATE PROFILE

    public function update()
    {
        // VARIABEL
        $arrVar['name']             = 'Nama lengkap';
        $arrVar['email']            = 'Alamat email';
        $arrVar['username']            = 'Username';
        $arrVar['phone']           = 'Nomor telepon';

        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_'.$var,$value.' tidak boleh kosong!'];
                $arrAccess[] = false;
            } else {
                $post[$var] = trim($$var);
                $arrAccess[] = true;
            }
        }
        $id_user = $this->id_user;

        $result = $this->action->get_single('tb_user', ['id_user' => $id_user]);
        $password = $_POST['password'] ?? '';
        $new_password = $_POST['new_password'] ??'';
        $repassword = $_POST['repassword'] ??'';
        $name_image = $_POST['name_image'] ??'';

        if ($result->email != $email || $result->username != $username) {
            $cek_email = $this->action->get_single('tb_user', ['email' => $email,'id_user != ' => $id_user]);
            if ($cek_email) {
                $data['status'] = false;
                $data['alert']['message'] = 'Alamat email sudah terdaftar!';
                echo json_encode($data);
                exit;
            } 
            $cek_username = $this->action->get_single('tb_user', ['username' => $username,'id_user != ' => $id_user]);
            if ($cek_username) {
                $data['status'] = false;
                $data['alert']['message'] = 'Username sudah terdaftar!';
                echo json_encode($data);
                exit;
            }   
            if (!$password) {
                $data['required'][] = ['req_password', 'Kata sandi tidak boleh kosong! Karena alamat email / username berubah'];
                $arrAccess[] = false;
            } 

            if (!$new_password) {
                $data['required'][] = ['req_new_password', 'Kata sandi baru tidak boleh kosong! Karena alamat email / username berubah'];
                $arrAccess[] = false;
            } 
            if (!$repassword) {
                $data['required'][] = ['req_repassword', 'Konfirmasi kata sandi tidak boleh kosong! Karena alamat email / username berubah'];
                $arrAccess[] = false;
            }     
        }
        if (!in_array(false, $arrAccess)) {
            if (!preg_match('/^(?!0)(?!62)(?!\+62)[0-9]{9,15}$/', $phone)) {
                $data['status'] = 700;
                $data['alert']['message'] = 'Nomor tidak valid. Jangan pakai awalan 0 atau +62, dan hanya angka.';
                echo json_encode($data);
                exit;
            }
            if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
                $data['status'] = 700;
                $data['alert']['message'] = 'Username tidak valid. Hanya boleh huruf dan angka tanpa spasi!';
                echo json_encode($data);
                exit;
            }
            $tujuan = './data/user/';
            if (!empty($_FILES['image']['tmp_name'])) {
                if (!file_exists('./data/')) {
                    mkdir('./data/');
                }
                if (!file_exists('./data/user/')) {
                    mkdir('./data/user/');
                }
                $config['upload_path'] = $tujuan;
                $config['allowed_types'] = array('png','jpg','jpeg');
                $config['file'] = $_FILES['image'];

                $upload = upload_file($config);
                if ($upload['status'] == true) {
                    $post['image'] = $upload['data']['nama'];
                    $_SESSION[WEB_NAME.'_image'] = $upload['data']['nama'];
                    if ($result->image && file_exists($tujuan . $result->image)) {
                        unlink($tujuan . $result->image);
                    }
                    

                } else {
                
                    $data['status'] = false;
                    $data['alert']['message'] = $upload['message'];
                    echo json_encode($data);
                    exit;
                }
            }
            if (!validasi_email($email)) {
                $data['status'] = false;
                $data['alert']['message'] = 'Alamat email tidak valid! ';
                echo json_encode($data);
                exit;
            }

            if ($result->phone != $phone) {
                $cek_phone = $this->action->get_single('tb_user', ['phone' => $phone]);
                if ($cek_phone) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Nomor telepon telah terdaftar!';
                    echo json_encode($data);
                    exit;
                }
            }

            if ($password) {
                if (hash_my_password($password) == $result->password) {
                    if ($new_password != $repassword) {
                        $data['status'] = false;
                        $data['alert']['message'] = 'Konfirmasi kata sandi tidak valid!';
                        echo json_encode($data);
                        exit;
                    } else {
                        $post['password'] = hash_my_password($new_password);
                    }
                }else{
                    $data['status'] = false;
                    $data['alert']['message'] = 'Kata sandi tidak valid!';
                    echo json_encode($data);
                    exit;
                }
                
            }
            $update = $this->action->update('tb_user', $post, ['id_user' => $id_user]);
            if ($update) {
                $_SESSION[WEB_NAME.'_name'] = $name;
                $_SESSION[WEB_NAME.'_email'] = $email;
                $_SESSION[WEB_NAME.'_phone'] = $phone;
                $data['status'] = true;
                $data['alert']['message'] = 'Data berhasil dirubah';
                $data['reload'] = true;
            } else {
                $data['status'] = false;
                 $data['alert']['message'] = 'Data gagal dirubah';
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }




    // FUNCTION UMUM
    public function switch($db = 'user',$idfield = 'id_user')
    {
        $id = $_POST['id'];
        $action = $_POST['action'];
        $reason = $_POST['reason'] ?? '';
        $res = $this->action->get_single($db,[$idfield => $id]);
        if (!$res) {
             $data['status'] = 500;
            $data['alert']['icon'] = 'warning';
            $data['alert']['message'] = 'Data tidak ditemukan';
            echo json_encode($data);
            exit;
        }
        $set['status'] = $action;
        if ($action == 'N') {
            $set['reason'] = $reason;
        } else {
            $set['reason'] = '';
        }
        // var_dump($db);var_dump($id);die;
        $update = $this->action->update($db, $set, [$idfield => $id]);
        
        $alasan = '';
        if ($update) {
            $data['status'] = 200;
            $data['alert']['icon'] = 'success';
            if ($action == 'Y') {
                $data['alert']['message'] = 'Akses telah di aktifkan!';
            } else {
                if ($reason != '') {
                    $alasan .= ' Dengan alasan '.$reason;
                }
                $data['alert']['message'] = 'Akses telah di matikan!'.$alasan;
            }
        } else {
            $data['status'] = 500;
            $data['alert']['icon'] = 'warning';
            $data['alert']['message'] = 'Gagal di update! Coba lagi setelah beberapa saat atau laporkan';
        }
        echo json_encode($data);
        exit;
    }

    public function drag($action = 'deleted',$db = 'user',$path = 'master|user')
    {
        $path = base64url_decode($path);
        $id = $_POST['id_batch'];
        $cek = $this->action->get_all($db,['id_'.$db => $id]);
        if (!$cek) {
            $data['status'] = 500;
            $data['alert']['message'] = 'Data '.$db.' tidak ditemukan';
            echo json_encode($data);
            exit;
        }
        if (!$id) {
            $data['status'] = 500;
            $data['alert']['message'] = 'Data '.$db.' belum terkait';
            echo json_encode($data);
            exit;
        }
        if ($action == 'block') {
            $no = 0;
            $set = [];
            foreach ($id as $value) {
                $num = $no++;
                $set[$num]['id_'.$db] = $value;
                $set[$num]['status'] = 'N';
                $set[$num]['block_by'] = $this->id_user;
                $set[$num]['block_date'] = date('Y-m-d H:i:s');
            }
            $block = $this->action->update_batch($db, $set, 'id_'.$db);
            if ($block) {
                $data['status'] = 200;
                $data['alert']['message'] = 'Berhasil mematikan akses pada sejumlah '.$db;
                $data['load'][0]['parent'] = '#base_table';
                $data['load'][0]['reload'] = base_url($path.' #reload_table',true);
            } else {
                $data['status'] = 500;
                $data['alert']['message'] = 'Gagal mematikan akses pada sejumlah '.$db;
            }
        } elseif ($action == 'unblock') {
            $no = 0;
            $set = [];
            foreach ($id as $value) {
                $num = $no++;
                $set[$num]['id_'.$db] = $value;
                $set[$num]['status'] = 'Y';
                $set[$num]['block_by'] = NULL;
                $set[$num]['block_date'] = NULL;
            }
            $block = $this->action->update_batch($db, $set, 'id_'.$db);
            if ($block) {

                $data['status'] = 200;
                $data['alert']['message'] = 'Berhasil membuka akses sejumlah '.$db;
                $data['load'][0]['parent'] = '#base_table';
                $data['load'][0]['reload'] = base_url($path.' #reload_table',true);
            } else {
                $data['status'] = 500;
                $data['alert']['message'] = 'Gagal membuka akses sejumlah '.$db;
            }
        } elseif ($action == 'deleted') {
            $ed = [];
            $no = 0;
            foreach ($id as $value) {
                $num = $no++;
                $ed[] = $value;
            }
            
            // var_dump($id);die;
            $delete = $this->action->delete($db,['id_'.$db => $ed]);
            if ($delete) {

                $data['status'] = 200;
                $data['alert']['message'] = 'Berhasil menghapus sejumlah '.$db;
                $data['load'][0]['parent'] = '#base_table';
                $data['load'][0]['reload'] = base_url($path.' #reload_table',true);
            } else {
                $data['status'] = 500;
                $data['alert']['message'] = 'Gagal menghapus sejumlah '.$db;
            }
        } else {
            $data['status'] = 500;
            $data['alert']['message'] = 'Data aksi belum terkait';
        }
        echo json_encode($data);
        exit;
    }

    public function get_single($db = 'user',$idfield = 'id_user')
    {
        $id = $_POST['id'];

        $result = $this->action->get_single($db, [$idfield => $id]);
        echo json_encode($result);
        exit;
    }
    
    public function hapus_data()
    {
        $id = $_POST['id'] ?? '';
        $db = $_POST['db'] ?? '';
         $file = $_POST['file'] ?? '';
        $primary = $_POST['primary'] ?? "id_{$db}";
        $permanent = $_POST['permanent'];
        $reload = $_POST['reload'] ?? '';

        // Check if the table exists
        $cek = $this->db->tableExists($db);
        if (!$cek) {
            $data['status'] = 500;
            $data['alert']['message'] = 'Database tidak ditemukan!';
            echo json_encode($data);
            exit;
        }

        if (!$id || !$db) {
            $data['status'] = 500;
            $data['alert']['message'] = 'permintaan tidak valid!';
            echo json_encode($data);
            exit;
        }

        // Check if the data exists
        $res = $this->action->get_single($db,[$primary => $id]);

        if (!$res) {
            $data['status'] = 500;
            $data['alert']['message'] = 'Data tidak ditemukan!';
            echo json_encode($data);
            exit;
        }

        if ($permanent != 'none') {
            $aksi = $this->action->delete($db,[$primary => $id]);
        } else {
            $prefix = WEB_NAME;
            $idhps = $_SESSION[$prefix.'_id_user'];
            $set['delete'] = 'Y';
            $set['delete_date'] = date('Y-m-d H:i:s');
            $set['delete_by']  =$idhps;

            $aksi = $this->action->update($db,$set,[$primary => $id]);
        }

        if ($aksi) {
            if (isset($file) && $file != '') {
                unlink($file);
            }
            $data['status'] = 200;
            $data['alert']['message'] = 'Data berhasil dihapus!';
            if ($reload) {
                $data['reload'] = $reload;
            }
            echo json_encode($data);
            exit;
        } else {
            $data['status'] = 500;
            $data['alert']['message'] = 'Data gagal dihapus!';
            echo json_encode($data);
            exit;
        }
    }

}

