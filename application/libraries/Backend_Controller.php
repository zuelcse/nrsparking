<?php defined('BASEPATH') or exit('No direct script access allowed');

class Backend_Controller extends CI_Controller
{   
    public function __construct()
    {
        parent::__construct();

        // Login Check
        // if (!$this->ion_auth->logged_in()):
        //     redirect('login');
        // endif;

        // Error Delimiters
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));

        // Logged In User Infomation
        if ($this->ion_auth->logged_in()) {
            // Get User Data
            $this->data['userDetails'] = $this->Common_model->get_user_details();

            // Get User Group Name
            $user_groups = $this->ion_auth->get_users_groups($this->session->userdata('user_id'))->result();
            $this->data['userDetails']->user_group_description = $user_groups[0]->description;            

            // Count properyt pending 
            // $this->data['count_pending'] =  $this->Common_model->get_pending_property();
        }else{
            redirect('login');
        }


        $this->data['domain_title'] = 'NRS CPMS';
        $this->data['meta_title'] = 'Car Parking';
    }

}
