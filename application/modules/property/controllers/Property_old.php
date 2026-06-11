<?php defined('BASEPATH') or exit('No direct script access allowed');

class Property extends Backend_Controller {

   // var $userSessID;
   // var $img_path;

	public function __construct() {
		parent::__construct();
      if (!$this->ion_auth->logged_in()) {
         redirect('login');
      }

      $this->userSessID = $this->session->userdata('user_id');
      $this->img_path = realpath(APPPATH . '../uploads/docs/');
      $this->qr_path = realpath(APPPATH . '../uploads/qrcode');


      $this->data['module_title'] = 'Property';
      $this->load->model('Property_model');
		// $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
   }

   public function index($offset = 0) {
      if (!$this->ion_auth->in_group(array('admin', 'members', 'viewer', 'checker', 'maker'))){
         redirect('dashboard');
      }

      $limit = 25;

      $results = $this->Property_model->get_property($limit, $offset, 1);
      // echo $this->db->last_query();  exit;

      $this->data['results'] = $results['rows'];
      // echo "<pre>"; print_r($results['rows']);exit();

      $this->data['total_rows'] = $results['num_rows'];

      //pagination
      $this->data['pagination'] = create_pagination('property/index/', $this->data['total_rows'], $limit, 3, $full_tag_wrap = true);

      // Load View
      $this->data['meta_title'] = 'Property List';
      $this->data['subview'] = 'property_list';
      $this->load->view('backend/_layout_main', $this->data);
   }   

   public function pending_list($offset = 0) {
      if (!$this->ion_auth->in_group(array('admin', 'checker'))){
         redirect('dashboard');
      }

      $limit = 25;

      $results = $this->Property_model->get_property($limit, $offset, "0");
      // echo $this->db->last_query();  exit;

      $this->data['results'] = $results['rows'];
      $this->data['total_rows'] = $results['num_rows'];

      //pagination
      $this->data['pagination'] = create_pagination('property/pending_list/', $this->data['total_rows'], $limit, 3, $full_tag_wrap = true);

      // Load View
      $this->data['meta_title'] = 'Property Pending List';
      $this->data['subview'] = 'pending_list';
      $this->load->view('backend/_layout_main', $this->data);
   }

   public function archive_list($offset = 0) {
      if (!$this->ion_auth->in_group(array('admin', 'members', 'viewer', 'checker'))){
         redirect('dashboard');
      }

      $limit = 25;

      $results = $this->Property_model->get_property($limit, $offset, 2);
      // echo $this->db->last_query();  exit;

      $this->data['results'] = $results['rows'];
      $this->data['total_rows'] = $results['num_rows'];

      //pagination
      $this->data['pagination'] = create_pagination('property/archive_list/', $this->data['total_rows'], $limit, 3, $full_tag_wrap = true);

      // Load View
      $this->data['meta_title'] = 'Property Archive List';
      $this->data['subview'] = 'archive_list';
      $this->load->view('backend/_layout_main', $this->data);
   }

   public function reject_list($offset = 0) {
      if (!$this->ion_auth->in_group(array('admin', 'checker', 'maker'))){
         redirect('dashboard');
      }

      $limit = 25;

      $results = $this->Property_model->get_property($limit, $offset, 3);
      // echo $this->db->last_query();  exit;

      $this->data['results'] = $results['rows'];
      $this->data['total_rows'] = $results['num_rows'];

      //pagination
      $this->data['pagination'] = create_pagination('property/reject_list/', $this->data['total_rows'], $limit, 3, $full_tag_wrap = true);

      // Load View
      $this->data['meta_title'] = 'Property Reject List';
      $this->data['subview'] = 'reject_list';
      $this->load->view('backend/_layout_main', $this->data);
   }

   public function property_details($id){
      if (!$this->ion_auth->in_group(array('admin', 'members', 'viewer', 'checker', 'maker'))){
         redirect('dashboard');
      }

      $results = $this->Property_model->get_info($id);
      $this->data['info'] =  $results['info'];
      $this->data['owner'] = $results['owner'];
      
      $this->data['property_khatian'] = $results['property_khatian'];
      $this->data['property_khajna'] = $results['property_khajna'];
      // echo "<pre>"; print_r($results['property_khajna']);exit();
      $this->data['meta_title'] = 'Property Details';
      $this->data['subview'] = 'property_details';
      $this->load->view('backend/_layout_main', $this->data);
   }

   public function property_edit($id) {
      if (!$this->ion_auth->in_group(array('admin', 'checker', 'maker'))){
         redirect('dashboard');
      }

      

      // Validate Input
      $this->form_validation->set_rules('upi', 'upi', 'required|trim');
      $this->form_validation->set_rules('project_id', 'project', 'required|trim');

      // Update Data
      if ($this->form_validation->run() === true) {
         $form_data = array(
            'upi' => $this->input->post('upi'),          
            'project_id' => $this->input->post('project_id'),
            'property_type_id' => $this->input->post('property_type_id'),
            'property_status_id' => $this->input->post('property_status_id'),
            'deed_no' => $this->input->post('deed_no'),
            'deed_date' => $this->input->post('deed_date'),
            'division_id' => $this->input->post('division_id'),
            'district_id' => $this->input->post('district_id'),
            'upazila_id' => $this->input->post('upazila_id'),
            'ps_id' => $this->input->post('ps_id'),
            'sub_reg_id' => $this->input->post('sub_reg_id'),
            'mouja_id' => $this->input->post('mouja_id'),

            'original_document_type' => $this->input->post('original_document_type'),
            'original_bank_id' => $this->input->post('original_bank_id'),
            'original_bank_branch_id' => $this->input->post('original_bank_branch_id'),
            'original_archive_name' => $this->input->post('original_archive_name'),
            'original_archive_rack_id' => $this->input->post('original_archive_rack_id'),
            'original_archive_shelf_id' => $this->input->post('original_archive_shelf_id'),
            'original_archive_box_id' => $this->input->post('original_archive_box_id'),

            'copy_document_type' => $this->input->post('copy_document_type'),
            'copy_bank_id' => $this->input->post('copy_bank_id'),
            'copy_bank_branch_id' => $this->input->post('copy_bank_branch_id'),
            'copy_archive_name' => $this->input->post('copy_archive_name'),
            'copy_archive_rack_id' => $this->input->post('copy_archive_rack_id'),
            'copy_archive_shelf_id' => $this->input->post('copy_archive_shelf_id'),
            'copy_archive_box_id' => $this->input->post('copy_archive_box_id'),            
            );
      }
      // Get Property Info
      $results = $this->Property_model->get_info($id);
      $this->data['info'] = $results['info'];
      $this->data['owner'] = $results['owner'];
      $this->data['property_khatian'] = $results['property_khatian'];
      $this->data['property_khajna'] = $results['property_khajna'];
      // echo "<pre>"; print_r($this->data['property_khajna']);exit();

      // Dropdown
      $this->data['project_name'] = $this->Common_model->get_project_name();
      $this->data['property_type'] = $this->Common_model->get_property_type();
      $this->data['property_status'] = $this->Common_model->get_property_status();
      $this->data['sub_reg_office'] = $this->Common_model->get_sub_reg_office();
      $this->data['mouza'] = $this->Common_model->get_mouza();
      $this->data['bank_name'] = $this->Common_model->get_bank_name();
      $this->data['branch_name'] = $this->Common_model->get_branch_name();
      $this->data['copy_branch_name'] = $this->Common_model->get_branch_name();
      $this->data['rack_name'] = $this->Common_model->get_rack();
      $this->data['shelf_name'] = $this->Common_model->get_shelf();
      $this->data['box_name'] = $this->Common_model->get_box();
      $this->data['divisions'] = $this->Common_model->get_division();
      $this->data['districts'] = $this->Common_model->get_district();  
      $this->data['upazilas'] = $this->Common_model->get_upazila(); 
      $this->data['owners'] = $this->Common_model->get_owner();

      // Load View
      $this->data['meta_title'] = 'Edit Property';
      $this->data['subview'] = 'property_edit';
      $this->load->view('backend/_layout_main', $this->data);      
   }

   public function save_ajax() {
      // Save basic info data to 'property' table
      // Return last insert row id

      $response = array('status' => false, 'data' => 'successs data');

      // Return JSON Encode
      header('Content-Type: application/json');
      echo json_encode($response);
   }

   public function property_add() {
      if (!$this->ion_auth->in_group(array('admin', 'maker'))){
         redirect('dashboard');
      }
      // mkdir("test");
      // $result = mkdir ("/path/to/directory", "0777");

      // Create a dircroty when save a proprety
      // $dir_name = 1;
      // if (!is_dir('uploads/docs/'.$dir_name)) {
      //    mkdir('./uploads/docs/' . $dir_name, 0777, TRUE);
      // }

		// Validate Input
      $this->form_validation->set_rules('upi', 'upi', 'required|trim');
      $this->form_validation->set_rules('project_id', 'project', 'required|trim');

      // Insert Data
      if ($this->form_validation->run() === true) {
         // $email = strtolower($this->input->post('email'));
         // $password = $this->input->post('password');

         $form_data = array(
            'upi' => $this->input->post('upi'),				
            'project_id' => $this->input->post('project_id'),
            'property_type_id' => $this->input->post('property_type_id'),
            'property_status_id' => $this->input->post('property_status_id'),
            'deed_no' => $this->input->post('deed_no'),
            'deed_date' => $this->input->post('deed_date'),
            'division_id' => $this->input->post('division_id'),
            'district_id' => $this->input->post('district_id'),
            'upazila_id' => $this->input->post('upazila_id'),
            'ps_id' => $this->input->post('ps_id'),
            'sub_reg_id' => $this->input->post('sub_reg_id'),
            'mouja_id' => $this->input->post('mouja_id'),

            'original_document_type' => $this->input->post('original_document_type'),
            'original_bank_id' => $this->input->post('original_bank_id'),
            'original_bank_branch_id' => $this->input->post('original_bank_branch_id'),
            'original_archive_name' => $this->input->post('original_archive_name'),
            'original_archive_rack_id' => $this->input->post('original_archive_rack_id'),
            'original_archive_shelf_id' => $this->input->post('original_archive_shelf_id'),
            'original_archive_box_id' => $this->input->post('original_archive_box_id'),

            'copy_document_type' => $this->input->post('copy_document_type'),
            'copy_bank_id' => $this->input->post('copy_bank_id'),
            'copy_bank_branch_id' => $this->input->post('copy_bank_branch_id'),
            'copy_archive_name' => $this->input->post('copy_archive_name'),
            'copy_archive_rack_id' => $this->input->post('copy_archive_rack_id'),
            'copy_archive_shelf_id' => $this->input->post('copy_archive_shelf_id'),
            'copy_archive_box_id' => $this->input->post('copy_archive_box_id'),            
            );
         // echo "<pre>"; print_r($form_data);exit();
         if($this->Property_model->save('property', $form_data)){

            //last personal data id
            $lastID = $this->db->insert_id();

            // Ownership
            if(isset($_POST['owner_id'])){
               for ($i = 0; $i < sizeof($_POST['owner_id']); $i++) {
                  $owner_data = array(
                     'property_id' => $lastID,
                     'owner_id' => $_POST['owner_id'][$i],
                     'ownership' => $_POST['ownership'][$i],
                     'note' => $_POST['note'][$i],
                     );
                  $this->Property_model->save('property_owner', $owner_data);
               }
            }

            // Khajna and Dag No
            if(isset($_POST['khatian_cs'])){
               for ($i = 0; $i < sizeof($_POST['khatian_cs']); $i++) {
                  $owner_data = array(
                     'property_id' => $lastID,
                     'khatian_cs' => $_POST['khatian_cs'][$i],
                     'khatian_sa' => $_POST['khatian_sa'][$i],
                     'khatian_rs' => $_POST['khatian_rs'][$i],
                     'khatian_bs' => $_POST['khatian_bs'][$i],
                     'dag_cs' => $_POST['dag_cs'][$i],
                     'dag_sa' => $_POST['dag_sa'][$i],
                     'dag_rs' => $_POST['dag_rs'][$i],
                     'dag_bs' => $_POST['dag_bs'][$i],
                     'mutation_no' => $_POST['mutation_no'][$i],
                     'land_area' => $_POST['land_area'][$i],
                     );
                  $this->Property_model->save('property_khatian_dag', $owner_data);
               }
            }

            // Khajna
            if(isset($_POST['receipt_no'])){
               for ($i = 0; $i < sizeof($_POST['receipt_no']); $i++) {
                  $owner_data = array(
                     'property_id' => $lastID,
                     'receipt_no' => $_POST['receipt_no'][$i],
                     'payment_date' => $_POST['payment_date'][$i],
                     'amount' => $_POST['amount'][$i],
                     'khajna_year' => $_POST['khajna_year'][$i],
                     'khajna_file' => NULL,
                     'note' => $_POST['note'][$i],
                     );
                  $this->Property_model->save('property_khajna', $owner_data);
               }
            }


            $this->session->set_flashdata('success', 'Property data insert successfully.');
            redirect("property"); 
         }
      }

      // Dropdown
      $this->data['project_name'] = $this->Common_model->get_project_name();
      $this->data['property_type'] = $this->Common_model->get_property_type();
      $this->data['property_status'] = $this->Common_model->get_property_status();
      $this->data['sub_reg_office'] = $this->Common_model->get_sub_reg_office();
      $this->data['mouza'] = $this->Common_model->get_mouza();
      $this->data['bank_name'] = $this->Common_model->get_bank_name();
      $this->data['branch_name'] = $this->Common_model->get_branch_name();
      $this->data['copy_branch_name'] = $this->Common_model->get_branch_name();
      $this->data['rack_name'] = $this->Common_model->get_rack();
      $this->data['shelf_name'] = $this->Common_model->get_shelf();
      $this->data['box_name'] = $this->Common_model->get_box();
      $this->data['divisions'] = $this->Common_model->get_division();
      // $this->data['districts'] = $this->Common_model->get_district();  
      // $this->data['upazilas'] = $this->Common_model->get_upazila(); 
      $this->data['owners'] = $this->Common_model->get_owner();

      // Load View
      $this->data['meta_title'] = 'Adding a Property';
      $this->data['subview'] = 'property_add';
      $this->load->view('backend/_layout_main', $this->data);      
   }



   public function file_upload() {

      // print_r($_FILES); exit;

      // Create a dircroty when save a proprety
      // $dir_name = 1;
      // if (!is_dir('uploads/docs/'.$dir_name)) {
      //    mkdir('./uploads/docs/' . $dir_name, 0777, TRUE);
      // }
      $path = $this->img_path.'/5/'; 

      //upload file
      $config['upload_path'] = $path;
      // $config['allowed_types'] = '*';
      $config['allowed_types']= 'jpg|png|jpeg|pdf|doc|docx';
      $config['max_filename'] = '255';
      $config['encrypt_name'] = FALSE;
      // $config['file_name'] = $this->userSessID.'-'.$_FILES['file_title_deed']['name'];
      $config['max_size']     = '20480'; //20 MB

      if (isset($_FILES['file_title']['name'])) {

         if (0 < $_FILES['file_title']['error']) {
            $data = '<sapn class="text-danger"> Error during file upload' . $_FILES['file_title']['error'] . '</span>';
            $response = array('status' => false, 'data' => $data);
            print($_FILES['file_title']['error']); exit;
         } else {
            if (file_exists($this->path. '/' . $_FILES['file_title']['name'])) {
               $data = '<sapn class="text-danger">File already exists : </span>' . $_FILES['file_title']['name'] . '<span>';
               $response = array('status' => false, 'data' => $data);
            } else {
               $this->load->library('upload', $config);
               if (!$this->upload->do_upload('file_title')) {
                  $data = '<sapn class="text-danger">'. $this->upload->display_errors() .'</span>';
                  $response = array('status' => false, 'data' => $data);
               } else {
                  $data = '<span class="text-success">File successfully uploaded : </span> <span class="text-primary">' . $_FILES['file_title']['name']. '</span>';
                  $response = array('status' => true, 'data' => $data);
               }
            }
         }
      } else {
         $data = '<sapn class="text-danger">Please choose a file</span>';
         $response = array('status' => false, 'data' => $data);
      }

      // Return JSON Encode
      header('Content-Type: application/json');
      echo json_encode($response);
   }

   /************************** Generate QR Code ******************************
   ***************************************************************************/

   public function qrcode_generator($id){

      // echo FCPATH;
      $info = $this->Property_model->get_basic_info($id);
      // echo '<pre>';
      // print_r($info); exit;
      $upi   = $info->upi;

      $codeContents = 'UPI: '.$upi."\n";  //exit;

      $data['img_url']="";
      $this->load->library('ciqrcode');
      $qr_image=$id.'.png';
      // print_r($codeContents); exit();

      $params['data'] = $codeContents;
      $params['level'] = 'H';
      $params['size'] = 8;
      $params['savename'] = $this->qr_path."/".$qr_image;
      // print_r($params); exit();      

      if($this->ciqrcode->generate($params)){
         //$this->Scouts_member_model->set_scout_qrcode($id, $qr_image);
         //$data['img_url']=$qr_image;
         return true;
      }

      // $this->load->view('qrcode', $data);
      // return true;
   }


   /*************************** AJAX File Upload Testing *****************************/
   /**********************************************************************************/

   public function AjaxFileUpload() {
      // Load View
      $this->data['meta_title'] = 'Ajax File Upload';
      $this->data['subview'] = 'file_upload_ajax';
      $this->load->view('backend/_layout_main', $this->data);    
   }

   public function upload_file() {
      //upload file
      $config['upload_path'] = 'uploads/';
      $config['allowed_types'] = '*';
      $config['max_filename'] = '255';
      $config['encrypt_name'] = FALSE;
      $config['max_size'] = '20480'; //20 MB

      if (isset($_FILES['file']['name'])) {
         if (0 < $_FILES['file']['error']) {
            echo '<sapn class="text-danger"> Error during file upload' . $_FILES['file']['error'] . '</span>';
         } else {
            if (file_exists('uploads/' . $_FILES['file']['name'])) {
               echo '<sapn class="text-danger">File already exists : </span>' . $_FILES['file']['name'] . '<span>';
            } else {
               $this->load->library('upload', $config);
               if (!$this->upload->do_upload('file')) {
                  echo '<sapn class="text-danger">'. $this->upload->display_errors() .'</span>';
               } else {
                  echo '<span class="text-success">File successfully uploaded : </span> <span class="text-primary">' . $_FILES['file']['name']. '</span>';
               }
            }
         }
      } else {
         echo '<sapn class="text-danger">Please choose a file</span>';
      }
   }


}
