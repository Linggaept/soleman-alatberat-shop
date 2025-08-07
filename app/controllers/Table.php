<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

class Table extends UserController
{
    var $id_user = '';
    var $id_role = '';
    public function __construct()
    {
        $this->action = $this->model('M_action');
        $this->id_user = session(WEB_NAME.'_id_user');
        $this->id_role = session(WEB_NAME.'_id_role');
        $this->db = new Database;
    }


    public function user()
    {
        $search = $_POST['search']['value'] ?? '';
        $offset = (int)($_POST['start'] ?? 0);
        $limit = (int)($_POST['length'] ?? 10);
        $orderColumn = $_POST['order'][0]['column'] ?? null;
        $orderDir = $_POST['order'][0]['dir'] ?? 'asc';
        $draw = (int)($_POST['draw'] ?? 1);
        $filter_status = $_POST['filter_status'] ?? '';
        $filter_role = $_POST['filter_role'] ?? '';

        $id_user = $this->id_user;

        $where = [];
        $params = [];
        $columns = [
            null,
            'tb_user.name',
            'tb_user.id_role',
            'tb_user.email',
            'tb_user.status'
        ];

        if ($search) {
            $params['columnsearch'][] = 'tb_user.name';
            $params['columnsearch'][] = 'tb_user.email';
            $params['columnsearch'][] = 'tb_user.phone';
            $params['search'] = $search;
        }

        $where['tb_user.delete'] = 'N';
        if ($this->id_user) {
            $where['tb_user.id_user !='] = $this->id_user;
        }
       

        if ($filter_status !== null && $filter_status !== '') {
            if ($filter_status != 'all') {
                $where['status'] = $filter_status;
            }
        }
         if ($filter_role !== null && $filter_role !== '') {
            if ($filter_role != 'all') {
                $where['id_role'] = $filter_role;
            }
        }

        $totalRecords = $this->action->cnt_where_params('tb_user', $where, $params);

        $params['limit'] = $limit;
        if ($offset) {
            $params['offset'] = $offset;
        }
        $kolom = 'tb_user.create_date';
        $odr = 'DESC';

        if ($orderColumn !== null && isset($columns[$orderColumn])) {
            $kolom = $columns[$orderColumn];
            $odr = $orderDir;
        }

        $params['sort'] = $kolom;
        $params['order'] = $odr;

        // Ambil data
        $result = $this->action->get_where_params('tb_user',$where,'*',$params);

        $html = [];
        if ($result) {
            foreach ($result as $item) {
                $image = image_check($item->image, 'user', 'user');

                $user = '<div class="d-flex align-items-center">';
                $user .= '<a role="button" onclick="preview_image(this,`'.$image.'`)" class="symbol symbol-50px"><span class="symbol-label" style="background-image:url('.$image.');"></span></a>';
                $user .= '<div class="ms-5 d-flex flex-column">';
                $user .= '<a role="button" class="text-gray-800 text-hover-primary fs-5 fw-bold">'.$item->name.'</a>';
                 $user .= '<span class="text-gray-500 fs-7 fw-semibold">'.$item->username.'</span>';
                $user .= '</div></div>';

                $role = get_role($item->id_role);

                $pane_role = '<span class="badge badge-primary">'.$role.'</span>';

                $kontak = '';
                if ($item->email || $item->phone){
                    $kontak .= '<div class="d-flex justify-content-start flex-column">';
                    if ($item->email) {
                        $kontak .= '<span class="text-dark fw-bold text-hover-primary d-block fs-6"><i class="fa-solid fa-envelope" style="margin-right : 10px;"></i>'.$item->email.'</span>';
                    }
                    if ($item->phone){
                        $kontak .= '<span class="text-dark fw-bold text-hover-primary d-block fs-6"><i class="fa-solid fa-phone" style="margin-right : 10px;"></i>'.phone_format('0'.$item->phone).'</span>';
                    }
                    $kontak .= '</div>';
                }else{
                    $kontak .= '<span class="text-dark fw-bold text-hover-primary d-block fs-6"> - </span>';
                }

                $checked = ($item->status == 'Y') ? 'checked' : '';
                $status = '<div class="d-flex justify-content-center align-items-center">';
                $status .= '<div class="form-check form-switch">';
                $status .= '<input onchange="switching(this,event,'.$item->id_user.')" data-url="'.base_url('setting/switch/tb_user/id_user').'" class="form-check-input cursor-pointer focus-info" type="checkbox" role="switch" id="switch-'.$item->id_user.'" '.$checked.'>';
                $status .= '</div></div>';

                $fl = '';
                if ($item->image && file_exists('./data/user/'.$item->image)) {
                    $fl = './data/user/'.$item->image;
                }
                
                $action = '<div class="d-flex justify-content-end flex-shrink-0">
                            <button type="button" class="btn btn-icon btn-warning btn-sm me-1" title="Update" onclick="ubah_data(this,'.$item->id_user.')" data-image="'.$image.'" data-bs-toggle="modal" data-bs-target="#kt_modal_user">
                                <i class="ki-outline ki-pencil fs-2"></i>
                            </button>
                            <button type="button" onclick="hapus_data(this,event,'.$item->id_user.',`tb_user`,`id_user`,`'.$fl.'`)" data-datatable="table_user" class="btn btn-icon btn-danger btn-sm" title="Delete">
                                <i class="ki-outline ki-trash fs-2"></i>
                            </button>
                        </div>';

                $html[] = [
                    $user,
                    $pane_role,
                    $kontak,
                    $status,
                    $action
                ];
            }
        }
       

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $html
        ]);
    }

    public function category()
    {
        $search = $_POST['search']['value'] ?? '';
        $offset = (int)($_POST['start'] ?? 0);
        $limit = (int)($_POST['length'] ?? 10);
        $orderColumn = $_POST['order'][0]['column'] ?? null;
        $orderDir = $_POST['order'][0]['dir'] ?? 'asc';
        $draw = (int)($_POST['draw'] ?? 1);
        $filter_status = $_POST['filter_status'] ?? '';

        $id_user = $this->id_user;

        $where = [];
        $params = [];
        $columns = [
            null,
            'tb_category.name',
            'tb_category.status'
        ];

        if ($search) {
            $params['columnsearch'][] = 'tb_category.name';
            $params['search'] = $search;
        }

        $where['tb_category.delete'] = 'N';

        if ($filter_status !== null && $filter_status !== '') {
            if ($filter_status != 'all') {
                $where['status'] = $filter_status;
            }
        }
        $totalRecords = $this->action->cnt_where_params('tb_category', $where, $params);

        $params['limit'] = $limit;
        if ($offset) {
            $params['offset'] = $offset;
        }
        $kolom = 'tb_category.create_date';
        $odr = 'DESC';

        if ($orderColumn !== null && isset($columns[$orderColumn])) {
            $kolom = $columns[$orderColumn];
            $odr = $orderDir;
        }

        $params['sort'] = $kolom;
        $params['order'] = $odr;

        // Ambil data
        $result = $this->action->get_where_params('tb_category',$where,'*',$params);

        $html = [];
        if ($result) {
            foreach ($result as $item) {

                $checked = ($item->status == 'Y') ? 'checked' : '';
                $status = '<div class="d-flex justify-content-center align-items-center">';
                $status .= '<div class="form-check form-switch">';
                $status .= '<input onchange="switching(this,event,'.$item->id_category.')" data-url="'.base_url('setting/switch/tb_category/id_category').'" class="form-check-input cursor-pointer focus-info" type="checkbox" role="switch" id="switch-'.$item->id_category.'" '.$checked.'>';
                $status .= '</div></div>';
                
                $action = '<div class="d-flex justify-content-end flex-shrink-0">
                            <button type="button" class="btn btn-icon btn-warning btn-sm me-1" title="Update" onclick="ubah_data(this,'.$item->id_category.')" data-bs-toggle="modal" data-bs-target="#kt_modal_category">
                                <i class="ki-outline ki-pencil fs-2"></i>
                            </button>
                            <button type="button" onclick="hapus_data(this,event,'.$item->id_category.',`tb_category`,`id_category`)" data-datatable="table_category" class="btn btn-icon btn-danger btn-sm" title="Delete">
                                <i class="ki-outline ki-trash fs-2"></i>
                            </button>
                        </div>';

                $html[] = [
                    $item->name,
                    $status,
                    $action
                ];
            }
        }
       

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $html
        ]);
    }

    public function product()
    {
        $search = $_POST['search']['value'] ?? '';
        $offset = (int)($_POST['start'] ?? 0);
        $limit = (int)($_POST['length'] ?? 10);
        $orderColumn = $_POST['order'][0]['column'] ?? null;
        $orderDir = $_POST['order'][0]['dir'] ?? 'asc';
        $draw = (int)($_POST['draw'] ?? 1);
        $filter_status = $_POST['filter_status'] ?? '';
        $filter_category = $_POST['filter_category'] ?? '';


        $where = [];
        $params = [];
        $columns = [
            null,
            'tb_product.name',
            'tb_category.name',
            null,
            'tb_product.price',
            'tb_product.status'
        ];

        if ($search) {
            $params['columnsearch'][] = 'tb_product.name';
            $params['columnsearch'][] = 'tb_category.name';
            $params['columnsearch'][] = 'tb_product.price';
            $params['search'] = $search;
        }

        $where['tb_product.delete'] = 'N';

        if ($filter_status !== null && $filter_status !== '') {
            if ($filter_status != 'all') {
                $where['tb_product.status'] = $filter_status;
            }
        }

        if ($filter_category !== null && $filter_category !== '') {
            if ($filter_category != 'all') {
                $where['tb_product.id_category'] = $filter_category;
            }
        }

        $params['arrjoin']['tb_category']['statement'] = 'tb_category.id_category = tb_product.id_category';
        $params['arrjoin']['tb_category']['type'] = 'LEFT';
        $totalRecords = $this->action->cnt_where_params('tb_product', $where, $params);

        $params['limit'] = $limit;
        if ($offset) {
            $params['offset'] = $offset;
        }
        $kolom = 'tb_product.create_date';
        $odr = 'DESC';

        if ($orderColumn !== null && isset($columns[$orderColumn])) {
            $kolom = $columns[$orderColumn];
            $odr = $orderDir;
        }

        $params['sort'] = $kolom;
        $params['order'] = $odr;

        // Ambil data
        $result = $this->action->get_where_params('tb_product',$where,'tb_product.*,tb_category.name AS category',$params);

        $html = [];
        if ($result) {
            foreach ($result as $item) {

                $img = image_check($item->image, 'product');

                $image = '<div class="d-flex align-items-center">';
                $image .= '<a role="button" class="symbol symbol-100px" onclick="preview_image(this,`'.$img.'`)"><span class="symbol-label" style="background-image:url('.$img.');"></span></a>';
                $image .= '</div>';

                $product = '<div class="d-flex align-items-center">';
                $product .= '<div class="d-flex flex-column">';
                $product .= '<a role="button" class="text-gray-800 text-hover-primary fs-5 fw-bold">'.$item->name.'</a>';
                $product .= '<span class="text-gray-500 fs-7 fw-semibold">Bobot : '.number_format($item->weight,0,',','.').' Gram</span>';
                $product .= '</div></div>';

                $checked = ($item->status == 'Y') ? 'checked' : '';
                $status = '<div class="d-flex justify-content-center align-items-center">';
                $status .= '<div class="form-check form-switch">';
                $status .= '<input onchange="switching(this,event,'.$item->id_product.')" data-url="'.base_url('setting/switch/tb_product/id_product').'" class="form-check-input cursor-pointer focus-info" type="checkbox" role="switch" id="switch-'.$item->id_product.'" '.$checked.'>';
                $status .= '</div></div>';

                $fl = '';
                if ($item->image && file_exists('./data/product/'.$item->image)) {
                    $fl = './data/product/'.$item->image;
                }
                $action = '<div class="d-flex justify-content-end flex-shrink-0">
                            <button type="button" class="btn btn-icon btn-warning btn-sm me-1" title="Update" onclick="ubah_data(this,'.$item->id_product.')" data-image="'.$img.'" data-bs-toggle="modal" data-bs-target="#kt_modal_product">
                                <i class="ki-outline ki-pencil fs-2"></i>
                            </button>
                            <button type="button" onclick="hapus_data(this,event,'.$item->id_product.',`tb_product`,`id_product`,`'.$fl.'`)" data-datatable="table_product" class="btn btn-icon btn-danger btn-sm" title="Delete">
                                <i class="ki-outline ki-trash fs-2"></i>
                            </button>
                        </div>';

                $html[] = [
                    $product,
                    $item->category,
                    $image,
                    'Rp. '.number_format($item->price,0,',','.'),
                    $status,
                    $action
                ];
            }
        }
       

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $html
        ]);
    }


    public function cart($kon = 0)
    {
        $search = $_POST['search']['value'] ?? '';
        $offset = (int)($_POST['start'] ?? 0);
        $limit = (int)($_POST['length'] ?? 10);
        $orderColumn = $_POST['order'][0]['column'] ?? null;
        $orderDir = $_POST['order'][0]['dir'] ?? 'asc';
        $draw = (int)($_POST['draw'] ?? 1);
        $filter_status = $_POST['filter_status'] ?? '';

        $id_user = $this->id_user;

        $where = [];
        $params = [];
        $columns = [
            null,
            'tb_product.name',
        ];

        if ($search) {
            $params['columnsearch'][] = 'tb_product.name';
            $params['search'] = $search;
        }

        $where['tb_product.delete'] = 'N';
        $where['tb_product.status'] = 'Y';
        $where['tb_cart.id_user'] = $this->id_user;


        $params['arrjoin']['tb_product']['statement'] = 'tb_product.id_product = tb_cart.id_product';
        $params['arrjoin']['tb_product']['type'] = 'LEFT';

        $totalRecords = $this->action->cnt_where_params('tb_cart', $where, $params);

        $params['limit'] = $limit;
        if ($offset) {
            $params['offset'] = $offset;
        }
        $kolom = 'tb_cart.create_date';
        $odr = 'DESC';

        if ($orderColumn !== null && isset($columns[$orderColumn])) {
            $kolom = $columns[$orderColumn];
            $odr = $orderDir;
        }

        $params['sort'] = $kolom;
        $params['order'] = $odr;

        // Ambil data
        $result = $this->action->get_where_params('tb_cart',$where,'tb_product.*,tb_cart.qty,tb_cart.id_cart',$params);

        $html = [];
        if ($result) {
            foreach ($result as $item) {

                $image = image_check($item->image, 'product');

                $product = '<div class="d-flex align-items-center">';
                $product .= '<a role="button" onclick="preview_image(this,`'.$image.'`)" class="symbol symbol-50px"><span class="symbol-label" style="background-image:url('.$image.');"></span></a>';
                $product .= '<div class="ms-5 d-flex flex-column">';
                $product .= '<a role="button" class="text-gray-800 text-hover-primary fs-5 fw-bold">'.$item->name.'</a>';
                $product .= '<span class="text-gray-500 fs-7 fw-semibold">Rp. '.number_format($item->price,0,',','.').'</span>';
                $product .= '</div></div>';

                $disabled = ($kon == 1) ? 'disabled' : '';
                $qty = '<div class="position-relative d-flex align-items-center justify-content-center">';
                $qty .= '<button type="button" onclick="qty_setup('.$item->id_cart.',`min`,'.$item->price.')" class="btn btn-icon btn-sm btn-light btn-icon-gray-500 normalize-button" '.$disabled.'><i class="ki-duotone ki-minus fs-3x"></i></button>';
				$qty .= '<input type="text" class="form-control border-0 text-center px-0 fs-3 fw-bold text-gray-800 w-30px" id="display-qty-'.$item->id_cart.'" placeholder="Qty" name="qty" readonly="readonly" value="'.$item->qty.'">';
                $qty .= '<button type="button" onclick="qty_setup('.$item->id_cart.',`plus`,'.$item->price.')" class="btn btn-icon btn-sm btn-light btn-icon-gray-500 normalize-button" '.$disabled.'><i class="ki-duotone ki-plus fs-3x"></i></button>';
				$qty .= '</div>';

                $total = ($item->qty * $item->price);
                $pt = '<span class="text-primary fw-bold">Rp. <span id="display-total-'.$item->id_cart.'">'.number_format($total,0,',','.').'</span></span>';

                $action = '<div class="d-flex justify-content-end flex-shrink-0">
                            <button type="button" onclick="hapus_data(this,event,'.$item->id_cart.',`tb_cart`,`id_cart`)" data-base_pane="#base_pane" data-base_load="#reload_pane" data-datatable="table_cart" class="btn btn-icon btn-danger btn-sm normalize-button" '.$disabled.' title="Delete">
                                <i class="ki-outline ki-trash fs-2"></i>
                            </button>
                        </div>';

                $html[] = [
                    $product,
                    $qty,
                    $pt,
                    $action
                ];
            }
        }
       

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $html
        ]);
    }

    public function transaction()
    {
        $search = $_POST['search']['value'] ?? '';
        $offset = (int)($_POST['start'] ?? 0);
        $limit = (int)($_POST['length'] ?? 10);
        $orderColumn = $_POST['order'][0]['column'] ?? null;
        $orderDir = $_POST['order'][0]['dir'] ?? 'asc';
        $draw = (int)($_POST['draw'] ?? 1);
        $firstDate = date('Y-m-01');
        $lastDate = date('Y-m-t');
        $filter_start_date = $_POST['filter_start_date'] ?? $firstDate;
        $filter_end_date = $_POST['filter_end_date'] ?? $lastDate;


        $where = [];
        $params = [];
        $columns = [
            null,
            'tb_transaction.create_date',
            'tb_transaction.order_id',
            'tb_user.name',
            null,
            null,
            null,
            'total'
        ];
        

        if ($search) {
            $params['columnsearch'][] = 'tb_user.name';
            $params['columnsearch'][] = 'tb_transaction.order_id';
            $params['search'] = $search;
        }

        if ($filter_start_date !== null && $filter_start_date !== '') {
            $where['DATE(tb_transaction.create_date) >= '] = $filter_start_date;
        }
        if ($filter_end_date !== null && $filter_end_date !== '') {
            $where['DATE(tb_transaction.create_date) <= '] = $filter_end_date;
        }

        if ($this->id_role != 1) {
            $where['tb_transaction.id_user'] = $this->id_user;
        }
        $params['arrjoin']['tb_user']['statement'] = 'tb_user.id_user = tb_transaction.id_user';
        $params['arrjoin']['tb_user']['type'] = 'LEFT';
        $totalRecords = $this->action->cnt_where_params('tb_transaction', $where, $params);

        $params['limit'] = $limit;
        if ($offset) {
            $params['offset'] = $offset;
        }
        $kolom = 'tb_transaction.create_date';
        $odr = 'DESC';

        if ($orderColumn !== null && isset($columns[$orderColumn])) {
            $kolom = $columns[$orderColumn];
            $odr = $orderDir;
        }

        $params['sort'] = $kolom;
        $params['order'] = $odr;

        // Ambil data
        $result = $this->action->get_where_params('tb_transaction',$where,'tb_transaction.*,tb_user.name,tb_user.email,tb_user.image,(SELECT SUM(total) FROM tb_transaction_detail WHERE tb_transaction.id_transaction = tb_transaction_detail.id_transaction) AS total',$params);

        $params2['sort'] = 'id_transaction';
        $params2['order'] = 'ASC';
        $td = $this->action->get_where_params('tb_transaction_detail',[],'tb_transaction_detail.*',$params2);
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

        $html = [];
        if ($result) {
            foreach ($result as $item) {

                $image = image_check($item->image, 'user','user');

                $user = '<div class="d-flex align-items-center">';
                $user .= '<a role="button" class="symbol symbol-80px cursor-pointer" onclick="preview_image(this,`'.$image.'`)"><span class="symbol-label" style="background-image:url('.$image.');"></span></a>';
                $user .= '<div class="ms-5 d-flex flex-column">';
                $user .= '<a role="button" class="text-gray-800 text-hover-primary fs-5 fw-bold">'.$item->name.'</a>';
                $user .= '<a role="button" class="text-primary fs-6">'.$item->email.'</a>';
                $user .= '</div></div>';


                $product = '';
                if (isset($list[$item->id_transaction])) {
                    $product .= '<div class="d-flex flex-column text-gray-600">';
                    foreach ($list[$item->id_transaction] as $key) {
                        $product .= '<div class="d-flex align-items-center py-2"><span class="bullet bg-primary me-3"></span>' . $key['product'] . ' x '.$key['qty'].'</div>';
                    }
                    $product .= '</div>';
                }
                $price = '';
                if (isset($list[$item->id_transaction])) {
                    $price .= '<div class="d-flex flex-column text-gray-600">';
                    foreach ($list[$item->id_transaction] as $key) {
                        $price .= '<div class="d-flex align-items-center py-2"><span class="bullet bg-primary me-3"></span>Rp. ' . number_format($key['price'],0,',','.') . '</div>';
                    }
                    $price .= '</div>';
                }

                $total = '';
                if (isset($list[$item->id_transaction])) {
                    $total .= '<div class="d-flex flex-column text-gray-600">';
                    foreach ($list[$item->id_transaction] as $key) {
                        $total .= '<div class="d-flex align-items-center py-2"><span class="bullet bg-primary me-3"></span>Rp. ' . number_format($key['total'],0,',','.') . '</div>';
                    }
                    $total .= '</div>';
                }

                if ($this->id_role == 1) {
                    $html[] = [
                        $item->shipping_id,
                        $item->shipping_number,
                        date('d M Y H:i',strtotime($item->create_date)),
                        '<span class="text-primary">'.$item->order_id.'</span>',
                        $user,
                        $product,
                        $price,
                        $total,
                        'Rp. '.number_format($item->total,0,',','.')
                    ];
                }else{
                    $html[] = [
                        $item->shipping_id,
                        $item->shipping_number,
                        date('d M Y H:i',strtotime($item->create_date)),
                        '<span class="text-primary">'.$item->order_id.'</span>',
                        $product,
                        $price,
                        $total,
                        'Rp. '.number_format($item->total,0,',','.')
                    ];
                }
                
            }
        }
       

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $html
        ]);
    }
}

