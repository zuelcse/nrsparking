<?php defined('BASEPATH') or exit('No direct script access allowed');

class Mycars extends Backend_Controller {

	public function __construct() {
		parent::__construct();
      if (!$this->ion_auth->logged_in()) {
         redirect('login');
      }

      $this->data['module_title'] = 'My Cars';
      $this->load->model('Mycars_model');
      $this->load->model('Common_model');
   }
   
    public function index($offset = 0) {
      $user_id = $this->session->userdata('user_id');
      // $limit = 1000;

      $this->data['results'] = $this->Mycars_model->mycars($user_id);
      // echo "<pre>";
      // print_r($this->data['results']);exit();
      //pagination
      // $this->data['pagination'] = create_pagination('property/index/', $this->data['total_rows'], $limit, 3, $full_tag_wrap = true);

      // Load View
      $this->data['meta_title'] = 'My Cars';
      $this->data['subview'] = 'all';
      $this->load->view('backend/_layout_main', $this->data);
    }

    public function car_add(){
        $this->form_validation->set_rules('reg_no', 'Registration No.', 'required|trim');
        $this->form_validation->set_rules('brand_model', 'Brand Model', 'trim');

        if ($this->form_validation->run() == true) {
            $form_data = array(
                'user_id' => $this->session->userdata('user_id'),
                'reg_no' => $this->input->post('reg_no'),
                'brand_model' => $this->input->post('brand_model'),
                'created' => date('Y-m-d H:i:s'),
                'updated' => date('Y-m-d H:i:s'),
            );

            if ($this->Common_model->save('cars', $form_data)) {
                $this->session->set_flashdata('success', 'The car has been successfully added.');
                redirect('mycars');
            }
        }

        // $this->data['division'] = $this->Common_model->getWhere('parking_rate', $id, $field);

        // Load page
        $this->data['meta_title'] = 'Add Car';
        $this->data['subview'] = 'add';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function car_edit($id){
        $this->form_validation->set_rules('reg_no', 'Registration No.', 'required|trim');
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
                redirect('mycars');
            }
        }

        $this->data['info'] = $this->Common_model->getWhere('cars', $id, 'id');
        // print_r($this->data['info']);
        // Load page
        $this->data['meta_title'] = 'Car Edit';
        $this->data['subview'] = 'edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function car_delete($id){
        if($this->Common_model->delete('cars','id',$id)){
            $this->session->set_flashdata('success', 'Information delete successfully');
            redirect('mycars');
        }else{
            $this->session->set_flashdata('warning', 'Something is wrong!');
            redirect('mycars');
        }
    }

}
