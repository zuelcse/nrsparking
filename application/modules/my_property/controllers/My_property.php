<?php defined('BASEPATH') or exit('No direct script access allowed');

class My_property extends Backend_Controller {
	public $data = [];

	public function __construct() {
		parent::__construct();
		if (!$this->ion_auth->logged_in()) {
			redirect('login');
		}
		$this->load->model('My_property_model');

		$this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
	}

	public function index() {
		if (!$this->ion_auth->in_group(array('owner'))){redirect('dashboard');}
		$user_id = $this->session->userdata('user_id');
		$this->data['info'] = $this->My_property_model->my_property_list($user_id);
		// echo "<pre>";
		// print_r($this->data['info']);exit();
    // $html= $this->load->view('ownership_report', $this->data,true);
    // $mpdf = new mPDF('', 'A4', 10, 'nikosh', 10, 10, 10, 5);
    // $mpdf->WriteHtml($html);
    // $mpdf->output();
		// Load View
    $this->data['meta_title'] = 'My Property';
		$this->data['subview'] = 'index';
		$this->load->view('backend/_layout_main', $this->data);
	}

}
