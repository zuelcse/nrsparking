<?php defined('BASEPATH') or exit('No direct script access allowed');

class My_profile extends Backend_Controller {
	public $data = [];

	public function __construct() {
		parent::__construct();
		if (!$this->ion_auth->logged_in()) {
			redirect('login');
		}
		$this->load->model('My_profile_model');

		$this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
	}

	public function index() {
		$id = $this->ion_auth->user()->row()->id;
		$this->data['user_info'] = $this->userDetails($id);
		$this->data['cars'] = $this->cars($id);
		// Load View
     	$this->data['meta_title'] = 'My Profile';
		//$this->data['meta_title'] = $this->lang->line('edit_user_password');
		$this->data['subview'] = 'my_profile/index';
		$this->load->view('backend/_layout_main', $this->data);
	}

	public function change_password() {
		$this->form_validation->set_rules('old', $this->lang->line('change_password_validation_old_password_label'), 'required');
		$this->form_validation->set_rules('new', $this->lang->line('change_password_validation_new_password_label'), 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|matches[new_confirm]');
		$this->form_validation->set_rules('new_confirm', $this->lang->line('change_password_validation_new_password_confirm_label'), 'required');

		// if (!$this->ion_auth->logged_in()) {
		// 	redirect('auth/login', 'refresh');
		// }

		$user = $this->ion_auth->user()->row();

		if ($this->form_validation->run() === false) {
			// display the form
			// set the flash data error message if there is one
			$this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

			$this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
			$this->data['old_password'] = [
				'name' => 'old',
				'id' => 'old',
				'type' => 'password',
				'class' => 'form-control',
			];
			$this->data['new_password'] = [
				'name' => 'new',
				'id' => 'new',
				'type' => 'password',
				'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
				'class' => 'form-control',
			];
			$this->data['new_password_confirm'] = [
				'name' => 'new_confirm',
				'id' => 'new_confirm',
				'type' => 'password',
				'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
				'class' => 'form-control',
			];
			$this->data['user_id'] = [
				'name' => 'user_id',
				'id' => 'user_id',
				'type' => 'hidden',
				'value' => $user->id,
			];
			$this->data['meta_title'] = $this->lang->line('edit_user_password');
			$this->data['subview'] = 'my_profile/change_password';
			$this->load->view('backend/_layout_main', $this->data);
			// render
			// $this->_render_page('auth' . DIRECTORY_SEPARATOR . 'change_password', $this->data);
		} else {
			$identity = $this->session->userdata('identity');

			$change = $this->ion_auth->change_password($identity, $this->input->post('old'), $this->input->post('new'));

			if ($change) {
				//if the password was successfully changed
				$this->session->set_flashdata('message', $this->ion_auth->messages());
				// $this->logout();
			} else {
				$this->session->set_flashdata('message', $this->ion_auth->errors());
				// exit('X');
				// redirect(base_url() . '/auth/change_password', 'refresh');
			}
			redirect('my_profile/change_password', 'refresh');
		}
	}

	function userDetails($id){
		$query =  $this->db->select('U.*, S.state_name')
						->from('users U')
						->join('state S','S.id = U.state_id','LEFT')
						->where('U.id',$id)
						->get()->result_array();
		foreach ($query as $key => $value) {$data = $value;}
		return $data;
	}
	function cars($id){
		return  $this->db->where('user_id',$id)
						->get('cars')
						->result_array();
	}

}
