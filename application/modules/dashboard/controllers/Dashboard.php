<?php defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends Backend_Controller
{
   public function __construct(){
      parent::__construct();
      if (!$this->ion_auth->logged_in()) {redirect('login');}

      $this->data['module_title'] = 'Dashboard';
      $this->load->model('Dashboard_model');
      // $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
   }

   public function index() {

      // if ($this->ion_auth->in_group('maker')){

      //    // Load View
      //    $this->data['meta_title'] = 'Maker Dashboard';
      //    $this->data['subview'] = 'maker_dashboard';
      //    $this->load->view('backend/_layout_main', $this->data);  

      // }elseif($this->ion_auth->in_group('checker')){
      //    $this->data['dashboard_info'] = $this->Dashboard_model->checker_dashboard();
      //    // Load View
      //    $this->data['meta_title'] = 'Checker Dashboard';
      //    $this->data['subview'] = 'checker_dashboard';
      //    $this->load->view('backend/_layout_main', $this->data);             

      // }elseif($this->ion_auth->in_group('viewer')){

      //    // Load View
      //    $this->data['meta_title'] = 'Viewer Dashboard';
      //    $this->data['subview'] = 'viewer_dashboard';
      //    $this->load->view('backend/_layout_main', $this->data);      

      // }elseif($this->ion_auth->in_group('owner')){

      //    // Load View
      //    $this->data['meta_title'] = 'Owner Dashboard';
      //    $this->data['subview'] = 'owner_dashboard';
      //    $this->load->view('backend/_layout_main', $this->data);   

      // }elseif($this->ion_auth->in_group('members')){

      //    // Load View
      //    $this->data['meta_title'] = 'Member Dashboard';
      //    $this->data['subview'] = 'member_dashboard';
      //    $this->load->view('backend/_layout_main', $this->data);

      // }elseif($this->ion_auth->in_group('admin')){
      //    // $this->data['dashboard_info'] = $this->Dashboard_model->administrator_dashboard();
      //    // Load View
      //    $this->data['meta_title'] = 'Administrator Dashboard';
      //    $this->data['subview'] = 'administrator_dashboard';
      //    $this->load->view('backend/_layout_main', $this->data);      

      // }


      $this->data['info'] = $this->Dashboard_model->administrator_dashboard();
      // Load View
      $this->data['meta_title'] = 'Dashboard';
      $this->data['subview'] = 'administrator_dashboard';
      $this->load->view('backend/_layout_main', $this->data);      
      
   }
}
