<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Class Auth
 * @property Ion_auth|Ion_auth_model $ion_auth        The ION Auth spark
 * @property CI_Form_validation      $form_validation The form validation library
 */
class Manage_user extends Backend_Controller {
	public $data = [];

	public function __construct() {
		parent::__construct();
		$this->load->model('Manage_model');
		$this->load->model('../Common_model');

		$this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
	}

	/**
	 * Redirect if needed, otherwise display the user list
	 */
	public function index() {
		if (!$this->ion_auth->logged_in()) {
			// redirect them to the login page
			redirect('login', 'refresh');
		}
		// else if (!$this->ion_auth->is_admin()) // remove this elseif if you want to enable this for non-admins
		// {
		//     // redirect them to the home page because they must be an administrator to view this
		//     show_error('You must be an administrator to view this page.');
		// }
		else {
			redirect('dashboard');
			// $this->data['title'] = $this->lang->line('index_heading');

			// // set the flash data error message if there is one
			// $this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

			// //list the users
			// $this->data['users'] = $this->ion_auth->users()->result();

			// //USAGE NOTE - you can do more complicated queries like this
			// //$this->data['users'] = $this->ion_auth->where('field', 'value')->users()->result();

			// foreach ($this->data['users'] as $k => $user)
			// {
			//     $this->data['users'][$k]->groups = $this->ion_auth->get_users_groups($user->id)->result();
			// }

			// $this->_render_page('auth' . DIRECTORY_SEPARATOR . 'index', $this->data);
		}
	}

	/**
	 * Log the user in
	 */
	public function login() {
		// validate form input
		$this->form_validation->set_rules('identity', str_replace(':', '', $this->lang->line('login_identity_label')), 'required');
		$this->form_validation->set_rules('password', str_replace(':', '', $this->lang->line('login_password_label')), 'required');

		if ($this->form_validation->run() === true) {
			// check to see if the user is logging in
			// check for "remember me"
			$remember = (bool) $this->input->post('remember');

			if ($this->ion_auth->login($this->input->post('identity'), $this->input->post('password'), $remember)) {
				//if the login is successful
				//redirect them back to the home page
				$this->session->set_flashdata('message', $this->ion_auth->messages());
				redirect('/', 'refresh');
			} else {
				// if the login was un-successful
				// redirect them back to the login page
				$this->session->set_flashdata('message', $this->ion_auth->errors());
				redirect('login', 'refresh'); // use redirects instead of loading views for compatibility with MY_Controller libraries
			}
		} else {
			// the user is not logging in so display the login page
			// set the flash data error message if there is one
			// $this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

			// $this->data['identity'] = [
			//     'name' => 'identity',
			//     'id' => 'identity',
			//     'type' => 'text',
			//     'value' => $this->form_validation->set_value('identity'),
			// ];

			// $this->data['password'] = [
			//     'name' => 'password',
			//     'id' => 'password',
			//     'type' => 'password',
			// ];
			$this->data['meta_title'] = $this->lang->line('login_heading');
			$this->data['domain_title'] = $this->lang->line('domain_title');
			$this->data['subview'] = 'auth/auth/login';
			$this->load->view('login/_layout_main', $this->data);
			// $this->_render_page('auth' . DIRECTORY_SEPARATOR . 'login/_layout_main', $this->data);
		}
	}

	/**
	 * Log the user out
	 */
	// public function logout()
	// {
	//     $this->data['title'] = "Logout";

	//     // log the user out
	//     $this->ion_auth->logout();

	//     // redirect them to the login page
	//     redirect('login', 'refresh');
	// }

	/**
	 * Change password
	 */
	public function change_password() {
		$this->form_validation->set_rules('old', $this->lang->line('change_password_validation_old_password_label'), 'required');
		$this->form_validation->set_rules('new', $this->lang->line('change_password_validation_new_password_label'), 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|matches[new_confirm]');
		$this->form_validation->set_rules('new_confirm', $this->lang->line('change_password_validation_new_password_confirm_label'), 'required');

		if (!$this->ion_auth->logged_in()) {
			redirect('auth/login', 'refresh');
		}

		$user = $this->ion_auth->user()->row();

		if ($this->form_validation->run() === false) {
			// display the form
			// set the flash data error message if there is one
			$this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

			$this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
			// $this->data['old_password'] = [
			//     'name' => 'old',
			//     'id' => 'old',
			//     'type' => 'password',
			// ];
			// $this->data['new_password'] = [
			//     'name' => 'new',
			//     'id' => 'new',
			//     'type' => 'password',
			//     'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
			// ];
			// $this->data['new_password_confirm'] = [
			//     'name' => 'new_confirm',
			//     'id' => 'new_confirm',
			//     'type' => 'password',
			//     'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
			// ];
			// $this->data['user_id'] = [
			//     'name' => 'user_id',
			//     'id' => 'user_id',
			//     'type' => 'hidden',
			//     'value' => $user->id,
			// ];
			$this->data['meta_title'] = $this->lang->line('edit_user_password');
			$this->data['domain_title'] = $this->lang->line('domain_title');

			$this->data['subview'] = 'auth/auth/change_password';
			$this->load->view('backend/_layout_main', $this->data);
			// render
			// $this->_render_page('auth' . DIRECTORY_SEPARATOR . 'change_password', $this->data);
		} else {
			$identity = $this->session->userdata('identity');

			$change = $this->ion_auth->change_password($identity, $this->input->post('old'), $this->input->post('new'));

			if ($change) {
				//if the password was successfully changed
				$this->session->set_flashdata('message', $this->ion_auth->messages());
				$this->logout();
			} else {
				$this->session->set_flashdata('message', $this->ion_auth->errors());
				exit('X');
				redirect(base_url() . '/auth/change_password', 'refresh');
			}
		}
	}

	/**
	 * Forgot password
	 */
	public function forgot_password() {
		$this->data['title'] = $this->lang->line('forgot_password_heading');

		// setting validation rules by checking whether identity is username or email
		if ($this->config->item('identity', 'ion_auth') != 'email') {
			$this->form_validation->set_rules('identity', $this->lang->line('forgot_password_identity_label'), 'required');
		} else {
			$this->form_validation->set_rules('identity', $this->lang->line('forgot_password_validation_email_label'), 'required|valid_email');
		}

		if ($this->form_validation->run() === false) {
			$this->data['type'] = $this->config->item('identity', 'ion_auth');
			// setup the input
			$this->data['identity'] = [
				'name' => 'identity',
				'id' => 'identity',
			];

			if ($this->config->item('identity', 'ion_auth') != 'email') {
				$this->data['identity_label'] = $this->lang->line('forgot_password_identity_label');
			} else {
				$this->data['identity_label'] = $this->lang->line('forgot_password_email_identity_label');
			}

			// set any errors and display the form
			$this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
			// $this->_render_page('auth' . DIRECTORY_SEPARATOR . 'forgot_password', $this->data);

			$this->data['meta_title'] = $this->lang->line('forgot_password_heading');
			$this->data['domain_title'] = $this->lang->line('domain_title');
			$this->data['subview'] = 'auth/auth/forgot_password';
			$this->load->view('login/_layout_main', $this->data);
		} else {
			$identity_column = $this->config->item('identity', 'ion_auth');
			$identity = $this->ion_auth->where($identity_column, $this->input->post('identity'))->users()->row();

			if (empty($identity)) {

				if ($this->config->item('identity', 'ion_auth') != 'email') {
					$this->ion_auth->set_error('forgot_password_identity_not_found');
				} else {
					$this->ion_auth->set_error('forgot_password_email_not_found');
				}

				$this->session->set_flashdata('message', $this->ion_auth->errors());
				redirect("auth/forgot_password", 'refresh');
			}

			// run the forgotten password method to email an activation code to the user
			$forgotten = $this->ion_auth->forgotten_password($identity->{$this->config->item('identity', 'ion_auth')});

			if ($forgotten) {
				// if there were no errors
				$this->session->set_flashdata('message', $this->ion_auth->messages());
				redirect("auth/login", 'refresh'); //we should display a confirmation page here instead of the login page
			} else {
				$this->session->set_flashdata('message', $this->ion_auth->errors());
				redirect("auth/forgot_password", 'refresh');
			}
		}
	}

	/**
	 * Reset password - final step for forgotten password
	 *
	 * @param string|null $code The reset code
	 */
	public function reset_password($code = null) {
		if (!$code) {
			show_404();
		}

		$this->data['title'] = $this->lang->line('reset_password_heading');

		$user = $this->ion_auth->forgotten_password_check($code);

		if ($user) {
			// if the code is valid then display the password reset form

			$this->form_validation->set_rules('new', $this->lang->line('reset_password_validation_new_password_label'), 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|matches[new_confirm]');
			$this->form_validation->set_rules('new_confirm', $this->lang->line('reset_password_validation_new_password_confirm_label'), 'required');

			if ($this->form_validation->run() === false) {
				// display the form

				// set the flash data error message if there is one
				$this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

				$this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
				$this->data['new_password'] = [
					'name' => 'new',
					'id' => 'new',
					'type' => 'password',
					'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
				];
				$this->data['new_password_confirm'] = [
					'name' => 'new_confirm',
					'id' => 'new_confirm',
					'type' => 'password',
					'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
				];
				$this->data['user_id'] = [
					'name' => 'user_id',
					'id' => 'user_id',
					'type' => 'hidden',
					'value' => $user->id,
				];
				$this->data['csrf'] = $this->_get_csrf_nonce();
				$this->data['code'] = $code;

				// render
				$this->_render_page('auth' . DIRECTORY_SEPARATOR . 'reset_password', $this->data);
			} else {
				$identity = $user->{$this->config->item('identity', 'ion_auth')};

				// do we have a valid request?
				if ($this->_valid_csrf_nonce() === false || $user->id != $this->input->post('user_id')) {

					// something fishy might be up
					$this->ion_auth->clear_forgotten_password_code($identity);

					show_error($this->lang->line('error_csrf'));

				} else {
					// finally change the password
					$change = $this->ion_auth->reset_password($identity, $this->input->post('new'));

					if ($change) {
						// if the password was successfully changed
						$this->session->set_flashdata('message', $this->ion_auth->messages());
						redirect("auth/login", 'refresh');
					} else {
						$this->session->set_flashdata('message', $this->ion_auth->errors());
						redirect('auth/reset_password/' . $code, 'refresh');
					}
				}
			}
		} else {
			// if the code is invalid then send them back to the forgot password page
			$this->session->set_flashdata('message', $this->ion_auth->errors());
			redirect("auth/forgot_password", 'refresh');
		}
	}

	/**
	 * Activate the user
	 *
	 * @param int         $id   The user ID
	 * @param string|bool $code The activation code
	 */
	public function activate($id, $code = false) {
		$activation = false;

		if ($code !== false) {
			$activation = $this->ion_auth->activate($id, $code);
		} else if ($this->ion_auth->is_admin()) {
			$activation = $this->ion_auth->activate($id);
		}

		if ($activation) {
			// redirect them to the auth page
			$this->session->set_flashdata('message', $this->ion_auth->messages());
			redirect("auth", 'refresh');
		} else {
			// redirect them to the forgot password page
			$this->session->set_flashdata('message', $this->ion_auth->errors());
			redirect("auth/forgot_password", 'refresh');
		}
	}

	/**
	 * Deactivate the user
	 *
	 * @param int|string|null $id The user ID
	 */
	public function deactivate($id = null) {
		if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin()) {
			// redirect them to the home page because they must be an administrator to view this
			show_error('You must be an administrator to view this page.');
		}

		$id = (int) $id;

		$this->load->library('form_validation');
		$this->form_validation->set_rules('confirm', $this->lang->line('deactivate_validation_confirm_label'), 'required');
		$this->form_validation->set_rules('id', $this->lang->line('deactivate_validation_user_id_label'), 'required|alpha_numeric');

		if ($this->form_validation->run() === false) {
			// insert csrf check
			$this->data['csrf'] = $this->_get_csrf_nonce();
			$this->data['user'] = $this->ion_auth->user($id)->row();

			$this->_render_page('auth' . DIRECTORY_SEPARATOR . 'deactivate_user', $this->data);
		} else {
			// do we really want to deactivate?
			if ($this->input->post('confirm') == 'yes') {
				// do we have a valid request?
				if ($this->_valid_csrf_nonce() === false || $id != $this->input->post('id')) {
					show_error($this->lang->line('error_csrf'));
				}

				// do we have the right userlevel?
				if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
					$this->ion_auth->deactivate($id);
				}
			}

			// redirect them back to the auth page
			redirect('auth', 'refresh');
		}
	}

	/**
	 * Create a new user
	 */
	public function create_user() {
		// if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin())
		// {
		//     redirect('auth', 'refresh');
		// }
		$tables = $this->config->item('tables', 'ion_auth');
		$identity_column = $this->config->item('identity', 'ion_auth');
		$this->data['identity_column'] = $identity_column;

		// validate form input
		$this->form_validation->set_rules('first_name', $this->lang->line('create_user_validation_fname_label'), 'trim|required');
		if ($identity_column !== 'email') {
			$this->form_validation->set_rules('identity', $this->lang->line('create_user_validation_identity_label'), 'trim|required|is_unique[' . $tables['users'] . '.' . $identity_column . ']');
			$this->form_validation->set_rules('email', $this->lang->line('create_user_validation_email_label'), 'trim|required|valid_email|is_unique[' . $tables['users'] . '.email]');
		} else {
			$this->form_validation->set_rules('email', $this->lang->line('create_user_validation_email_label'), 'trim|required|valid_email|is_unique[' . $tables['users'] . '.email]');
		}
		$this->form_validation->set_rules('brand_model', 'Car Make and Model', 'trim');
		$this->form_validation->set_rules('state', 'State', 'required');
		$this->form_validation->set_rules('phone', $this->lang->line('create_user_validation_phone_label'), 'trim');
		$this->form_validation->set_rules('company', $this->lang->line('create_user_validation_company_label'), 'trim');
		$this->form_validation->set_rules('password', $this->lang->line('create_user_validation_password_label'), 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|matches[password_confirm]');
		$this->form_validation->set_rules('password_confirm', $this->lang->line('create_user_validation_password_confirm_label'), 'required');
		$this->form_validation->set_rules('note', 'Note', 'trim');

		if ($this->form_validation->run() === true) {
			$email = strtolower($this->input->post('email'));
			$identity = ($identity_column === 'email') ? $email : $this->input->post('identity');
			$password = $this->input->post('password');

			$additional_data = [
				'first_name' => $this->input->post('first_name'),
				'company' => $this->input->post('company'),
				'state_id' => $this->input->post('state'),
				'address' => $this->input->post('address'),
				'phone' => $this->input->post('phone'),
				'email' => $this->input->post('email'),
				'gender' => $this->input->post('gender'),
				'note' => $this->input->post('note'),
			];

			// $groups = array('2');
			$groups = $this->input->post('role');
		}
		if ($this->form_validation->run() === true && $this->ion_auth->register($identity, $password, $email, $additional_data, $groups)) {
			$user_id = $this->db->where('username',$identity)
								->where('email',$email)
								->get('users')->row()->id;
			$car_data = [
				'user_id' 		=> $user_id,
				'reg_no' 		=> $identity,
				'brand_model' 	=> $this->input->post('brand_model'),
			];
			$this->db->insert('cars',$car_data);
			// check to see if we are creating the user
			// redirect them back to the admin page
			$this->session->set_flashdata('message', $this->ion_auth->messages());
			redirect("manage_user/create_user", 'refresh');
		} else {
			// display the create user form
			// set the flash data error message if there is one
			$this->data['message'] = (validation_errors() ? validation_errors() : ($this->ion_auth->errors() ? $this->ion_auth->errors() : $this->session->flashdata('message')));
			$rFor = array(1,2,3,4);
			$this->data['roles'] = $this->db->where_in('id',$rFor)->get('groups')->result_array();

			// $this->_render_page('auth' . DIRECTORY_SEPARATOR . 'create_user', $this->data);
			$this->data['state'] = $this->Common_model->state();
			$this->data['meta_title'] = $this->lang->line('create_user_heading');
			$this->data['domain_title'] = $this->lang->line('domain_title');
			$this->data['subview'] = 'create_user';
			$this->load->view('backend/_layout_main', $this->data);
		}
	}
	// Users
	public function user_list() {

		$this->data['users'] = $this->Manage_model->users();
		$this->data['meta_title'] = $this->lang->line('edit_group_title');
		$this->data['domain_title'] = $this->lang->line('domain_title');
		$this->data['subview'] = 'users';
		$this->load->view('backend/_layout_main', $this->data);
	}
	/**
	 * Redirect a user checking if is admin
	 */
	public function redirectUser() {
		if ($this->ion_auth->is_admin()) {
			redirect('auth', 'refresh');
		}
		redirect('/', 'refresh');
	}

	/**
	 * Edit a user
	 *
	 * @param int|string $id
	 */
	public function edit_user($id) {
		// if (!$this->ion_auth->logged_in() || (!$this->ion_auth->is_admin() && !($this->ion_auth->user()->row()->id == $id)))
		// {
		//     redirect('auth', 'refresh');
		// }
        //$tables = $this->config->item('tables', 'ion_auth');
		$user = $this->ion_auth->user($id)->row();
		$cars = $this->Manage_model->cars($id);
		// echo "<pre>";
		// print_r($cars);
		// exit;
		// echo "<pre>";print_r($user);exit();
		// Validate field
        $is_unique =  '';
        $is_unique_id =  '';
        if($this->input->post('email') != $user->email) {
            $is_unique =  '|is_unique[users.email]';
        }
        if($this->input->post('identity') != $user->username) {
            $is_unique_id =  '|is_unique[users.username]';
        }
        // if($this->input->post('identity') != $user->username) {
        //     // $is_unique =  '|is_unique[users.email]';
        //     $is_unique_id =  '|is_unique[users.username]';
        // } else {
        //     // $is_unique =  '';
        //     $is_unique_id =  '';
        // }

		//echo $user->email;
		//print_r($user);exit();
		$groups = $this->ion_auth->groups()->result_array();
		$currentGroups = $this->ion_auth->get_users_groups($id)->result();

		//USAGE NOTE - you can do more complicated queries like this
		//$groups = $this->ion_auth->where(['field' => 'value'])->groups()->result_array();

		// validate form input
		$this->form_validation->set_rules('email', $this->lang->line('create_user_validation_email_label'), 'trim|required|valid_email'.$is_unique);
		$this->form_validation->set_rules('identity', 'Car Registration Number', 'trim|required'.$is_unique_id);
		$this->form_validation->set_rules('phone', $this->lang->line('edit_user_validation_phone_label'), 'trim');
		$this->form_validation->set_rules('title_name', 'Title Name', 'trim');
		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
		$this->form_validation->set_rules('middle_name', 'Middle Name', 'trim');
		$this->form_validation->set_rules('surname', 'Suername', 'trim');
		$this->form_validation->set_rules('brand_model', 'Car Brand and Model', 'trim');
		$this->form_validation->set_rules('company', 'Company', 'trim');
		$this->form_validation->set_rules('address', 'Address', 'trim');
		$this->form_validation->set_rules('note', 'Note', 'trim');
		$this->form_validation->set_rules('area_code', 'Work Number (Area code space)', 'trim');
		// $this->form_validation->set_rules('state', 'State', 'trim');

		if (isset($_POST) && !empty($_POST)) {
			// do we have a valid request?
			if ($this->_valid_csrf_nonce() === false || $id != $this->input->post('id')) {
				show_error($this->lang->line('error_csrf'));
			}

			// update the password if it was posted
			if ($this->input->post('password')) {
				$this->form_validation->set_rules('password', $this->lang->line('edit_user_validation_password_label'), 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|matches[password_confirm]');
				$this->form_validation->set_rules('password_confirm', $this->lang->line('edit_user_validation_password_confirm_label'), 'required');
			}

			if ($this->form_validation->run() === true) {
				$data = [
					'username'      => $this->input->post('identity'),
					'phone'      	=> $this->input->post('phone'),
					'title_name' 	=> $this->input->post('title_name'),
					'first_name' 	=> $this->input->post('first_name'),
					'last_name' 	=> $this->input->post('middle_name'),
					'gender' 		=> $this->input->post('gender'),
					'email'      	=> $this->input->post('email'),
					'surname'      	=> $this->input->post('surname'),
					'brand_model' 	=> $this->input->post('brand_model'),
					'company' 		=> $this->input->post('company'),
					'address'      	=> $this->input->post('address'),
					'state_id'     	=> $this->input->post('state'),
					'area_code'     => $this->input->post('area_code'),
					'note'     		=> $this->input->post('note'),
				];
				// print_r($data);exit;
				// update the password if it was posted
				if ($this->input->post('password')) {
					$data['password'] = $this->input->post('password');
				}

				// Only allow updating groups if user is admin
				if ($this->ion_auth->is_admin()) {
					// Update the groups user belongs to
					$this->ion_auth->remove_from_group('', $id);

					$groupData = $this->input->post('role');
					if (isset($groupData) && !empty($groupData)) {
						foreach ($groupData as $grp) {
							$this->ion_auth->add_to_group($grp, $id);
						}

					}
				}

				// Cars info update
				foreach ($this->input->post('cars') as $key => $value) {
					// Check duplicate registration number
				    $this->db->where('reg_no', $value['reg_no']);
				    $this->db->where('id !=', $value['id']);

				    $exists = $this->db->get('cars')->num_rows();

				    if ($exists > 0) {
				        $this->session->set_flashdata(
				            'message',
				            'Car Registration Number "' . $value['reg_no'] . '" already exists.'
				        );

				        redirect($_SERVER['HTTP_REFERER']);
				        return;
				    }
					// echo "<pre>";
					// print_r($value);
					// exit;
					// code...
					$form_data = array(
		                'reg_no' => $value['reg_no'],
		                'brand_model' => $value['brand_model'],
		                'status' => $value['status'],
		                'updated' => date('Y-m-d H:i:s'),
		            );

	            	if ($this->Common_model->edit('cars', $value['id'], 'id', $form_data)) {
	            		// print_r($value);
	            	}
				}
				// exit;
				// check to see if we are updating the user
				if ($this->ion_auth->update($user->id, $data)) {
					// redirect them back to the admin page if admin, or to the base url if non admin
					$this->session->set_flashdata('message', $this->ion_auth->messages());
					redirect('manage_user/user_list', 'refresh');
					// redirect('auth', 'refresh');
					// $this->redirectUser();user_list

				} else {
					// redirect them back to the admin page if admin, or to the base url if non admin
					$this->session->set_flashdata('message', $this->ion_auth->errors());
					$this->redirectUser();

				}

			}
		}

		// display the edit user form
		$this->data['csrf'] = $this->_get_csrf_nonce();

		// set the flash data error message if there is one
		$this->data['message'] = (validation_errors() ? validation_errors() : ($this->ion_auth->errors() ? $this->ion_auth->errors() : $this->session->flashdata('message')));

		// pass the user to the view
		$this->data['user'] = $user;
		$this->data['cars'] = $cars;
		$this->data['groups'] = $groups;
		$this->data['currentGroups'] = $currentGroups;
		$this->data['state'] = $this->Common_model->state();

		$this->data['meta_title'] = $this->lang->line('edit_user_heading');
		$this->data['domain_title'] = $this->lang->line('domain_title');
		$this->data['subview'] = 'edit_user';
		$this->load->view('backend/_layout_main', $this->data);

		// $this->_render_page('edit_user', $this->data);
	}

	public function cars($user_id = 0) {
      $this->data['results'] = $this->Manage_model->cars($user_id);
      // Load View
      $this->data['meta_title'] = 'Cars';
      $this->data['subview'] = 'cars';
      $this->load->view('backend/_layout_main', $this->data);
    }

	public function car_edit($id){
		$cData = $this->Manage_model->cars(null,$id);
		$is_unique='';
		if($this->input->post('reg_no') != $cData[0]->reg_no) {
            $is_unique =  '|is_unique[cars.reg_no]';
            // $is_unique_id =  '|is_unique[users.username]';
        }
        $this->form_validation->set_rules('reg_no', 'Registration No.', 'required|trim'.$is_unique);
        $this->form_validation->set_rules('brand_model', 'Brand Model', 'trim');

        if ($this->form_validation->run() == true) {
            $form_data = array(
                'reg_no' => $this->input->post('reg_no'),
                'brand_model' => $this->input->post('brand_model'),
                'status' => $this->input->post('status'),
                'updated' => date('Y-m-d H:i:s'),
            );

            if ($this->Common_model->edit('cars', $id, 'id', $form_data)) {
                $this->session->set_flashdata('success', 'Car information has been successfully updated.');
                $cData = $this->Manage_model->cars(null,$id);
                // print_r($cData);
                // exit;
                redirect('manage_user/cars/'.$cData[0]->user_id);
            }
        }

        $this->data['info'] = $this->Common_model->getWhere('cars', $id, 'id');
        // print_r($this->data['info']);
        // Load page
        $this->data['meta_title'] = 'Car Edit';
        $this->data['subview'] = 'car_edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

	/**
	 * Create a new group
	 */
	public function create_group() {
		$this->data['title'] = $this->lang->line('create_group_title');

		// if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin())
		// {
		//     redirect('auth', 'refresh');
		// }

		// validate form input
		$this->form_validation->set_rules('group_name', $this->lang->line('create_group_validation_name_label'), 'trim|required|alpha_dash');

		if ($this->form_validation->run() === true) {
			$new_group_id = $this->ion_auth->create_group($this->input->post('group_name'), $this->input->post('description'));
			if ($new_group_id) {
				// check to see if we are creating the group
				// redirect them back to the admin page
				$this->session->set_flashdata('message', $this->ion_auth->messages());
				redirect("manage_user/groups", 'refresh');
			} else {
				$this->session->set_flashdata('message', $this->ion_auth->errors());
			}
		}

		// display the create group form
		// set the flash data error message if there is one
		$this->data['message'] = (validation_errors() ? validation_errors() : ($this->ion_auth->errors() ? $this->ion_auth->errors() : $this->session->flashdata('message')));

		$this->data['group_name'] = [
			'name' => 'group_name',
			'id' => 'group_name',
			'type' => 'text',
			'value' => $this->form_validation->set_value('group_name'),
		];
		$this->data['description'] = [
			'name' => 'description',
			'id' => 'description',
			'type' => 'text',
			'value' => $this->form_validation->set_value('description'),
		];

		$this->data['meta_title'] = $this->lang->line('create_group_title');
		$this->data['domain_title'] = $this->lang->line('domain_title');
		$this->data['subview'] = 'create_group';
		$this->load->view('backend/_layout_main', $this->data);
		// $this->_render_page('auth' . DIRECTORY_SEPARATOR . 'create_group', $this->data);
		// $this->_render_page('auth/create_group', $this->data);
	}
	// Groups
	public function groups() {
		$this->data['groups'] = $this->db->get('groups')->result_array();
		$this->data['meta_title'] = $this->lang->line('edit_group_title');
		$this->data['domain_title'] = $this->lang->line('domain_title');
		$this->data['subview'] = 'groups';
		$this->load->view('backend/_layout_main', $this->data);
	}

	/**
	 * Edit a group
	 *
	 * @param int|string $id
	 */
	public function edit_group($id) {
		// bail if no group id given
		if (!$id || empty($id)) {
			redirect('auth', 'refresh');
		}

		// $this->data['title'] = $this->lang->line('edit_group_title');

		if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin()) {
			redirect('auth', 'refresh');
		}

		$group = $this->ion_auth->group($id)->row();

		// validate form input
		$this->form_validation->set_rules('group_name', $this->lang->line('edit_group_validation_name_label'), 'trim|required|alpha_dash');

		if (isset($_POST) && !empty($_POST)) {
			if ($this->form_validation->run() === true) {
				$group_update = $this->ion_auth->update_group($id, $_POST['group_name'], array(
					'description' => $_POST['group_description'],
				));

				if ($group_update) {
					$this->session->set_flashdata('message', $this->lang->line('edit_group_saved'));
					redirect("manage_user/groups", 'refresh');
				} else {
					$this->session->set_flashdata('message', $this->ion_auth->errors());
				}
			}
		}

		// set the flash data error message if there is one
		$this->data['message'] = (validation_errors() ? validation_errors() : ($this->ion_auth->errors() ? $this->ion_auth->errors() : $this->session->flashdata('message')));

		// pass the user to the view
		$this->data['group'] = $group;

		$this->data['group_name'] = [
			'name' => 'group_name',
			'id' => 'group_name',
			'type' => 'text',
			'value' => $this->form_validation->set_value('group_name', $group->name),
		];
		$this->data['group_status'] = '';
		if ($this->config->item('admin_group', 'ion_auth') === $group->name) {
			// $this->data['group_name']['readonly'] = 'readonly';
			$this->data['group_status'] = 'readonly';
		}

		$this->data['group_description'] = [
			'name' => 'group_description',
			'id' => 'group_description',
			'type' => 'text',
			'value' => $this->form_validation->set_value('group_description', $group->description),
		];
		$this->data['meta_title'] = $this->lang->line('edit_group_title');
		$this->data['domain_title'] = $this->lang->line('domain_title');
		$this->data['subview'] = 'edit_group';
		$this->load->view('backend/_layout_main', $this->data);

		// $this->_render_page('auth' . DIRECTORY_SEPARATOR . 'edit_group', $this->data);
	}

	/**
	 * @return array A CSRF key-value pair
	 */
	public function _get_csrf_nonce() {
		$this->load->helper('string');
		$key = random_string('alnum', 8);
		$value = random_string('alnum', 20);
		$this->session->set_flashdata('csrfkey', $key);
		$this->session->set_flashdata('csrfvalue', $value);

		return [$key => $value];
	}

	/**
	 * @return bool Whether the posted CSRF token matches
	 */
	public function _valid_csrf_nonce() {
		$csrfkey = $this->input->post($this->session->flashdata('csrfkey'));
		if ($csrfkey && $csrfkey === $this->session->flashdata('csrfvalue')) {
			return true;
		}
		return false;
	}

	/**
	 * @param string     $view
	 * @param array|null $data
	 * @param bool       $returnhtml
	 *
	 * @return mixed
	 */
	public function _render_page($view, $data = null, $returnhtml = false) //I think this makes more sense

	{

		$viewdata = (empty($data)) ? $this->data : $data;

		$view_html = $this->load->view($view, $viewdata, $returnhtml);

		// This will return html on 3rd argument being true
		if ($returnhtml) {
			return $view_html;
		}
	}

	public function activationresend($id){
	   // Library ion_auth
		$this->ion_auth->activationresend($id);
        redirect("manage_user/user_list");
	}

	public function manual_activated($id){
		$activeData = array(
		    'active' => 1,
		    'note' => 'Manully Activated'
		    );
	    $this->db->where('id', $id);
        $this->db->update('users', $activeData);
        
        redirect("manage_user/user_list");
	}

	public function user_enable_disable($id){
		$this->db->set('active', '1 - active', FALSE);
		$this->db->set('note', 'Manully changed at '.date('Y-m-d H:i:s'));
		$this->db->where('id', $id);
		$this->db->update('users');
        
        redirect("manage_user/user_list");
	}

	public function delete($id) {
		$this->Common_model->delete("users","id",$id);
		$this->Common_model->delete("users_groups","user_id",$id);
		$this->Common_model->delete("booking","user_id",$id);
		$this->Common_model->delete("cars","user_id",$id);
        redirect("manage_user/user_list", 'refresh');
    }

}
