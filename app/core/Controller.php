<?php

class Controller
{
   public function view($view, $data = [], $template = 'base', $return = false)
   {
      extract($data);

      // 1. Tangkap isi view sebagai string
      ob_start();
      if (file_exists('./app/views/' . $view . '.php')) {
         include './app/views/' . $view . '.php';
      } else {
         include './app/config/error/notfound.php';
      }
      $content = ob_get_clean(); // isi view-nya

      // 2. Render layout jika pakai template
      if ($template !== false) {
         if ($return) ob_start();

         include "./app/themes/{$template}/base.php";

         if ($return) return ob_get_clean();
      } else {
         // Jika tanpa template
         if ($return) {
               return $content;
         } else {
               echo $content;
         }
      }
   }





   public function model($model)
   {
      require_once "./app/models/$model.php";
      return new $model;
   }
}

class UserController extends Controller
{

   public function display($view, $data = [])
   {
      $id_user = session(WEB_NAME.'_id_user');
      $id_role = session(WEB_NAME.'_id_role');
      
      // PROFILE
      $profile = [];
      if ($this->id_user) {
         $pro = $this->action->get_single('tb_user',['id_user' => $this->id_user,'status' => 'Y','delete' => 'N']);
         if (!$pro) {
            redirect('logout');
         }
         $profile = $pro;
      }

      $where['id_setting'] = 1;
      // SETTING
      $setting = $this->action->get_single('tb_setting',$where);
      $web_phone = $this->action->get_all('tb_web_phone',$where);
      $web_email = $this->action->get_all('tb_web_email',$where);

      // SOSMED
      $params['arrjoin']['tb_sosmed']['statement'] = 'tb_sosmed.id_sosmed = tb_sosmed_setting.id_sosmed';
      $params['arrjoin']['tb_sosmed']['type'] = 'LEFT';
      $sosmed = $this->action->get_where_params('tb_sosmed_setting',$where,'tb_sosmed.*,tb_sosmed_setting.url,tb_sosmed_setting.name_sosmed',$params);
      
      // SET DATA
      $data['setting'] = $setting;
      $data['sosmed'] = $sosmed;
      $data['web_phone'] = $web_phone;
      $data['web_email'] = $web_email;
      $data['profile'] = $profile;
      
      $themes = 'frontend';
      $this->view($view, $data,$themes);

   }
    
}