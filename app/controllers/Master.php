<?php
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Master extends UserController
{
    var $id_user = '';
    var $id_role = '';
    public function __construct()
    {
        $this->action = $this->model('M_action');
        $this->id_user = session(WEB_NAME.'_id_user');
        $this->id_role = session(WEB_NAME.'_id_role');
        $this->db = new Database;

        if (!isset($this->id_user) || !in_array($this->id_role,[1])) {
            redirect('dashboard');
        }
    }

    public function index()
    {
        redirect('user');
    }


    public function user(){
        $data = [];
        // GLBL
        $data['title'] = 'Master User';

        // LOAD JS
        $data['js_add'][] = '<script>var page = "master/user"</script>';
        $data['js_add'][] = '<script src="'.assets_url('admin/js/modul/master/user.js').'"></script>';

        // DISPLAY
        $this->display('master/user',$data);
    }

    public function product(){
        $data = [];
        // GLBL
        $data['title'] = 'Master Produk';

        // LOAD JS
        $data['js_add'][] = '<script>var page = "master/product"</script>';
        $data['js_add'][] = '<script src="'.assets_url('admin/js/modul/master/product.js').'"></script>';

        // GET DATA
        $category = $this->action->get_all('tb_category',['status' => 'Y','delete' => 'N']);

        // SET DATA
        $data['category'] = $category;

        // DISPLAY
        $this->display('master/product',$data);
    }

    public function category(){
        $data = [];
        // GLBL
        $data['title'] = 'Master Kategori';

        // LOAD JS
        $data['js_add'][] = '<script>var page = "master/category"</script>';
        $data['js_add'][] = '<script src="'.assets_url('admin/js/modul/master/category.js').'"></script>';

        // DISPLAY
        $this->display('master/category',$data);
    }




    // FUNCTION USER
    public function insert_user()
    {
        // VARIABEL
        $arrVar['name']             = 'Nama user';
        $arrVar['phone']           = 'Nomor telepon';
        $arrVar['email']           = 'Alamat email';
        $arrVar['username']           = 'Alamat username';
        $arrVar['id_role']         = 'Peran';
        $arrVar['password']         = 'Kata sandi';
        $arrVar['repassword']       = 'Konfirmasi kata sandi ';

        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_' . $var, $value . ' tidak boleh kosong !'];
                $arrAccess[] = false;
            } else {
                if (!in_array($var, ['password', 'repassword'])) {
                    $post[$var] = trim($$var);
                    $arrAccess[] = true;
                }
            }
        }
        if (!in_array(false, $arrAccess)) {
            if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
                $data['status'] = 700;
                $data['alert']['message'] = 'Username tidak valid. Hanya boleh huruf dan angka tanpa spasi!';
                echo json_encode($data);
                exit;
            }

            if (!validasi_email($email)) {
                $data['status'] = 700;
                $data['alert']['message'] = 'Email tidak valid! Silahkan cek dan coba lagi.';
                echo json_encode($data);
                exit;
            }

            if (!preg_match('/^(?!0)(?!62)(?!\+62)[0-9]{9,15}$/', $phone)) {
                $data['status'] = 700;
                $data['alert']['message'] = 'Nomor tidak valid. Jangan pakai awalan 0 atau +62, dan hanya angka.';
                echo json_encode($data);
                exit;
            }
            if (!empty($_FILES['image']['tmp_name'])) {
                if (!extension_loaded('gd')) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Extension GD pada sistem anda belum di nyalakan!';
                    echo json_encode($data);
                    exit;
                }
                if (!extension_loaded('zip')) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Extension ZIP pada sistem anda belum di nyalakan!';
                    echo json_encode($data);
                    exit;
                }
                $tujuan = './data/user/';
                if (!file_exists('./data/')) {
                    mkdir('./data');
                }
                if (!file_exists('./data/user/')) {
                    mkdir('./data/user');
                }
                $config['upload_path'] = $tujuan;
                $config['allowed_types'] = array('png','jpg','jpeg','PNG','JPEG','JPG');
                $config['file'] = $_FILES['image'];

                $upload = upload_file($config);
                if ($upload['status'] == true) {
                    $post['image'] = $upload['data']['nama'];

                } else {
                
                    $data['status'] = false;
                    $data['alert']['message'] = $upload['message'];
                    echo json_encode($data);
                    exit;
                }
            }

            $user_mail = $this->action->get_single('tb_user', ['email' => $email]);
            if ($user_mail) {
                $data['status'] = false;
                $data['alert']['message'] = 'Email sudah terdaftar sebagai user!';
                echo json_encode($data);
                exit;
            }

            $user_telp = $this->action->get_single('tb_user', ['phone' => $phone]);
            if ($user_telp) {
                $data['status'] = false;
                $data['alert']['message'] = 'Nomor telepon sudah terdaftar!';
                echo json_encode($data);
                exit;
            }

            $user_username = $this->action->get_single('tb_user', ['username' => $username]);
            if ($user_username) {
                $data['status'] = false;
                $data['alert']['message'] = 'Nomor telepon sudah terdaftar!';
                echo json_encode($data);
                exit;
            }

            if ($password != $repassword) {
                $data['status'] = false;
                $data['alert']['message'] = 'Konfirmasi password tidak sesuai!';
                echo json_encode($data);
                exit;
            } else {
                $post['password'] = hash_my_password($email . $password);
            }
            if ($this->id_user) {
                $post['create_by'] = $this->id_user;
            }
            
            $insert = $this->action->insert('tb_user', $post);
            if ($insert) {
                $data['status'] = true;
                $data['alert']['message'] = 'Data user berhasil di tambahkan!';
                $data['datatable'] = 'table_user';
                $data['modal']['id'] = '#kt_modal_user';
                $data['modal']['action'] = 'hide';
                $data['input']['all'] = true;
            } else {
                $data['status'] = false;
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }

    public function update_user()
    {
        // VARIABEL
        $arrVar['id_user']          = 'Id user';
        $arrVar['id_role'] = 'Peran';
        $arrVar['name']             = 'Nama user';
        $arrVar['phone']           = 'Nomor telepon';
        $arrVar['email']            = 'Alamat email';
        $arrVar['username']           = 'Alamat username';
        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var];
            if (!$$var) {
                $data['required'][] = ['req_' . $var, $value . ' tidak boleh kosong !'];
                $arrAccess[] = false;
            } else {
                $post[$var] = trim($$var);
                $arrAccess[] = true;
            }
        }
        $result = $this->action->get_single('tb_user', ['id_user' => $id_user]);
        $password = $_POST['password'] ?? '';
        $repassword = $_POST['repassword'] ?? '';
        $name_image = $_POST['name_image'] ?? '';
        $tujuan = './data/user/';

        if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
            $data['status'] = 700;
            $data['alert']['message'] = 'Username tidak valid. Hanya boleh huruf dan angka tanpa spasi!';
            echo json_encode($data);
            exit;
        }

        if (!validasi_email($email)) {
            $data['status'] = 700;
            $data['alert']['message'] = 'Email tidak valid! Silahkan cek dan coba lagi.';
            echo json_encode($data);
            exit;
        }

        if (!preg_match('/^(?!0)(?!62)(?!\+62)[0-9]{9,15}$/', $phone)) {
            $data['status'] = 700;
            $data['alert']['message'] = 'Nomor tidak valid. Jangan pakai awalan 0 atau +62, dan hanya angka.';
            echo json_encode($data);
            exit;
        }

        if ($result->email != $email || $result->username != $username) {
            $user_mail = $this->action->get_single('tb_user', ['email' => $email,'id_user !=' => $id_user]);
            if ($user_mail) {
                $data['status'] = false;
                $data['alert']['message'] = 'Email sudah terdaftar sebagai user!';
                echo json_encode($data);
                exit;
            }

            $user_username = $this->action->get_single('tb_user', ['username' => $username,'id_user !=' => $id_user]);
            if ($user_username) {
                $data['status'] = false;
                $data['alert']['message'] = 'Username sudah terdaftar sebagai user!';
                echo json_encode($data);
                exit;
            }
            if (!$password) {
                $data['required'][] = ['req_password', 'Kata sandi tidak boleh kosong ! Karena email berubah'];
                $arrAccess[] = false;
            } 
            if (!$repassword) {
                $data['required'][] = ['req_repassword', 'Konfirmasi kata sandi tidak boleh kosong ! Karena email berubah'];
                $arrAccess[] = false;
            }   
             
        }
        
        if (!in_array(false, $arrAccess)) {
            if ($result->phone != $phone) {
                $cek_phone = $this->action->get_single('tb_user', ['phone' => $phone,'id_user !=' => $id_user]);
                if ($cek_phone) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Nomor telepon sudah terdaftar!';
                    echo json_encode($data);
                    exit;
                }      
            }

            if ($password) {
                if ($password != $repassword) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Konfirmasi password tidak sesuai!';
                    echo json_encode($data);
                    exit;
                } else {
                    $post['password'] = hash_my_password($email . $password);
                }
            } 

            if (!empty($_FILES['image']['tmp_name'])) {
                if (!file_exists('./data/')) {
                    mkdir('./data');
                }
                if (!file_exists('./data/user/')) {
                    mkdir('./data/user');
                }

                if (!extension_loaded('gd')) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Extension GD pada sistem anda belum di nyalakan!';
                    echo json_encode($data);
                    exit;
                }
                if (!extension_loaded('zip')) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Extension ZIP pada sistem anda belum di nyalakan!';
                    echo json_encode($data);
                    exit;
                }
                $config['upload_path'] = $tujuan;
                $config['allowed_types'] = array('png','jpg','jpeg','PNG','JPEG','JPG');
                $config['file'] = $_FILES['image'];

                $upload = upload_file($config);
                if ($upload['status'] == true) {
                    $post['image'] = $upload['data']['nama'];
                    if ($name_image) {
                        if (file_exists($tujuan.$name_image)) {
                            unlink($tujuan.$name_image);
                        }
                    }
                } else {
                
                    $data['status'] = false;
                    $data['alert']['message'] = $upload['message'];
                    echo json_encode($data);
                    exit;
                }
            }else{
                 if (!$name_image) {
                    if ($result->image != '' && file_exists($tujuan.$result->image)) {
                        unlink($tujuan.$result->image);
                    }
                    $post['image'] = '';
                }
            }
            
            $update = $this->action->update('tb_user', $post, ['id_user' => $id_user]);
            if ($update) {
                $data['status'] = true;
                $data['alert']['message'] = 'Data user berhasil di rubah!';
                $data['datatable'] = 'table_user';
                $data['modal']['id'] = '#kt_modal_user';
                $data['modal']['action'] = 'hide';
                $data['input']['all'] = true;
            } else {
                $data['status'] = false;
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }


    // FUNCTION PRODUCT
    public function insert_product()
    {
        // VARIABEL
        $arrVar['name']             = 'Nama produk';
        $arrVar['price']           = 'Harga';
        $arrVar['weight']           = 'Bobot / berat';
        $arrVar['id_category']           = 'Kategori';
        $arrVar['description']           = 'Deskripsi';

        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_' . $var, $value . ' tidak boleh kosong !'];
                $arrAccess[] = false;
            } else {
                if (in_array($var,['description'])) {
                    $cc = ckeditor_check($$var);
                    if (empty($cc)) {
                        $data['required'][] = ['req_' . $var, $value." tidak boleh kosong!"];
                        $arrAccess[] = false;
                    } else {
                        $post[$var] = $$var;
                        $arrAccess[] = true;
                    }
                } else {
                    if ($$var === '') {
                        $data['required'][] = ['req_' . $var, $value." tidak boleh kosong!"];
                        $arrAccess[] = false;
                    } else {
                        $post[$var] = $$var;
                        $arrAccess[] = true;
                    }
                }
            }
        }
        if (!in_array(false, $arrAccess)) {
            if ($weight <= 0) {
                $data['status'] = false;
                $data['alert']['message'] = 'Berat / bobot tidak boleh lebih kecil sampai 0';
                echo json_encode($data);
                exit;
            }
            if (!empty($_FILES['image']['tmp_name'])) {
                if (!extension_loaded('gd')) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Extension GD pada sistem anda belum di nyalakan!';
                    echo json_encode($data);
                    exit;
                }
                if (!extension_loaded('zip')) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Extension ZIP pada sistem anda belum di nyalakan!';
                    echo json_encode($data);
                    exit;
                }
                $tujuan = './data/product/';
                if (!file_exists('./data/')) {
                    mkdir('./data');
                }
                if (!file_exists('./data/product/')) {
                    mkdir('./data/product');
                }
                $config['upload_path'] = $tujuan;
                $config['allowed_types'] = array('png','jpg','jfif','jpeg','PNG','JPEG','JPG','JFIF');
                $config['file'] = $_FILES['image'];

                $upload = upload_file($config);
                if ($upload['status'] == true) {
                    $post['image'] = $upload['data']['nama'];

                } else {
                
                    $data['status'] = false;
                    $data['alert']['message'] = $upload['message'];
                    echo json_encode($data);
                    exit;
                }
            }else{
                $data['status'] = false;
                $data['alert']['message'] = 'Gambar tidak boleh kosong!';
                echo json_encode($data);
                exit;
            }
            if ($this->id_user) {
                $post['create_by'] = $this->id_user;
            }
            
            $insert = $this->action->insert('tb_product', $post);
            if ($insert) {
                $data['status'] = true;
                $data['alert']['message'] = 'Data produk berhasil di tambahkan!';
                $data['datatable'] = 'table_product';
                $data['modal']['id'] = '#kt_modal_product';
                $data['modal']['action'] = 'hide';
                $data['input']['all'] = true;
            } else {
                $data['status'] = false;
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }

    public function update_product()
    {
        // VARIABEL
        $arrVar['id_product']          = 'Id product';
        $arrVar['name']             = 'Nama produk';
        $arrVar['price']           = 'Harga';
        $arrVar['weight']           = 'Bobot / berat';
        $arrVar['id_category']           = 'Kategori';
        $arrVar['description']           = 'Deskripsi';

        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_' . $var, $value . ' tidak boleh kosong !'];
                $arrAccess[] = false;
            } else {
                if (in_array($var,['description'])) {
                    $cc = ckeditor_check($$var);
                    if (empty($cc)) {
                        $data['required'][] = ['req_' . $var, $value." tidak boleh kosong!"];
                        $arrAccess[] = false;
                    } else {
                        $post[$var] = $$var;
                        $arrAccess[] = true;
                    }
                } else {
                    if ($$var === '') {
                        $data['required'][] = ['req_' . $var, $value." tidak boleh kosong!"];
                        $arrAccess[] = false;
                    } else {
                        $post[$var] = $$var;
                        $arrAccess[] = true;
                    }
                }
            }
        }

        $result = $this->action->get_single('tb_product', ['id_product' => $id_product]);
        $name_image = $_POST['name_image'] ?? '';
        $tujuan = './data/product/';
        if (!in_array(false, $arrAccess)) {
            if ($weight <= 0) {
                $data['status'] = false;
                $data['alert']['message'] = 'Berat / bobot tidak boleh lebih kecil sampai 0';
                echo json_encode($data);
                exit;
            }
            if (!empty($_FILES['image']['tmp_name'])) {
                if (!file_exists('./data/')) {
                    mkdir('./data');
                }
                if (!file_exists('./data/product/')) {
                    mkdir('./data/product');
                }

                if (!extension_loaded('gd')) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Extension GD pada sistem anda belum di nyalakan!';
                    echo json_encode($data);
                    exit;
                }
                if (!extension_loaded('zip')) {
                    $data['status'] = false;
                    $data['alert']['message'] = 'Extension ZIP pada sistem anda belum di nyalakan!';
                    echo json_encode($data);
                    exit;
                }
                $config['upload_path'] = $tujuan;
                $config['allowed_types'] = array('png','jpg','jfif','jpeg','PNG','JPEG','JPG','JFIF');
                $config['file'] = $_FILES['image'];

                $upload = upload_file($config);
                if ($upload['status'] == true) {
                    $post['image'] = $upload['data']['nama'];
                    if ($result->image != '' && file_exists($tujuan.$result->image)) {
                        if (file_exists($tujuan.$result->image)) {
                            unlink($tujuan.$result->image);
                        }
                    }
                } else {
                
                    $data['status'] = false;
                    $data['alert']['message'] = $upload['message'];
                    echo json_encode($data);
                    exit;
                }
            }else{
                if (!$name_image) {
                    $data['status'] = false;
                    $data['alert']['message'] ='Gambar tidak boleh kosong!';
                    echo json_encode($data);
                    exit;
                    
                }else{
                    if ($result->image == '' || !file_exists($tujuan.$result->image)) {
                        $data['status'] = false;
                        $data['alert']['message'] ='Gambar tidak boleh kosong!';
                        echo json_encode($data);
                        exit;
                    }
                }
            }
            $update = $this->action->update('tb_product', $post, ['id_product' => $id_product]);
            if ($update) {
                $data['status'] = true;
                $data['alert']['message'] = 'Data produk berhasil di rubah!';
                $data['datatable'] = 'table_product';
                $data['modal']['id'] = '#kt_modal_product';
                $data['modal']['action'] = 'hide';
                $data['input']['all'] = true;
            } else {
                $data['status'] = false;
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }



    // FUNCTION CATEGORY
    public function insert_category()
    {
        // VARIABEL
        $arrVar['name']             = 'Nama kategori';

        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var] ?? '';
            if (!$$var) {
                $data['required'][] = ['req_' . $var, $value . ' tidak boleh kosong !'];
                $arrAccess[] = false;
            } else {
                $post[$var] = trim($$var);
                $arrAccess[] = true;
            }
        }
        if (!in_array(false, $arrAccess)) {
            if ($this->id_user) {
                $post['create_by'] = $this->id_user;
            }
            $cek = $this->action->get_single('tb_category',['name' => $name]);
            if ($cek) {
                $data['status'] = false;
                $data['alert']['message'] = 'Nama kategori sudah terdaftar';
                echo json_encode($data);
                exit;
            }
            
            $insert = $this->action->insert('tb_category', $post);
            if ($insert) {
                $data['status'] = true;
                $data['alert']['message'] = 'Data berhasil di tambahkan!';
                $data['datatable'] = 'table_category';
                $data['modal']['id'] = '#kt_modal_category';
                $data['modal']['action'] = 'hide';
                $data['input']['all'] = true;
            } else {
                $data['status'] = false;
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }

    public function update_category()
    {
        // VARIABEL
        $arrVar['id_category']          = 'Id category';
        $arrVar['name']             = 'Nama kategori';
        // INFORMASI UMUM
        foreach ($arrVar as $var => $value) {
            $$var = $_POST[$var];
            if (!$$var) {
                $data['required'][] = ['req_' . $var, $value . ' tidak boleh kosong !'];
                $arrAccess[] = false;
            } else {
                $post[$var] = trim($$var);
                $arrAccess[] = true;
            }
        }
        $result = $this->action->get_single('tb_category', ['id_category' => $id_category]);
        
        if (!in_array(false, $arrAccess)) {
            $cek = $this->action->get_single('tb_category',['name' => $name,'id_category !=' => $id_category]);
            if ($cek) {
                $data['status'] = false;
                $data['alert']['message'] = 'Nama kategori sudah terdaftar';
                echo json_encode($data);
                exit;
            }
            $update = $this->action->update('tb_category', $post, ['id_category' => $id_category]);
            if ($update) {
                $data['status'] = true;
                $data['alert']['message'] = 'Data berhasil di rubah!';
                $data['datatable'] = 'table_category';
                $data['modal']['id'] = '#kt_modal_category';
                $data['modal']['action'] = 'hide';
                $data['input']['all'] = true;
            } else {
                $data['status'] = false;
            }
        } else {
            $data['status'] = false;
        }
        sleep(1.5);
        echo json_encode($data);
        exit;
    }

}

