<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common extends Backend_Controller {

   public function __construct(){
      parent::__construct();
      if (!$this->ion_auth->logged_in()):
         redirect('login');
      endif;
   }
   
   

   public function ajax_get_packageCondition($id){
      header('Content-Type: application/x-json; charset=utf-8');
      echo (json_encode($this->Common_model->get_packageCondition($id)));
   }



   public function ajax_get_district_by_div($div_id){
      header('Content-Type: application/x-json; charset=utf-8');
      echo (json_encode($this->Common_model->get_district_by_div_id($div_id)));
   }


   public function ajax_get_upa_tha_by_dis($dis_id){
      header('Content-Type: application/x-json; charset=utf-8');
      echo (json_encode($this->Common_model->get_upa_tha_by_dis_id($dis_id)));
   }

   public function ajax_get_sub_reg_by_upa_id($upa_id){
      header('Content-Type: application/x-json; charset=utf-8');
      echo (json_encode($this->Common_model->get_sub_register_by_upa_id($upa_id)));
   }

   public function ajax_get_mouza_by_upa_id($upa_id){
      header('Content-Type: application/x-json; charset=utf-8');
      echo (json_encode($this->Common_model->get_mouza_by_upa_id($upa_id)));
   }

   public function ajax_get_rack_by_archive($archive_id){
      header('Content-Type: application/x-json; charset=utf-8');
      echo (json_encode($this->Common_model->get_rack_by_archive_id($archive_id)));
   }

   public function ajax_get_property_by_upi($upi){
      header('Content-Type: application/x-json; charset=utf-8');
      echo (json_encode($this->Common_model->get_property_by_upi($upi)));
   }
   
   public function info(){
       echo CI_VERSION;
       phpinfo();
       exit('End--ZuelAli');
   }

}