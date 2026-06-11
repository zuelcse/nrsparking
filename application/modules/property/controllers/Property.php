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
      // $this->form_validation->set_error_delimiters('', '');
   }

   function ajax_exists_upi(){
      // echo 'true';
      $item = $_POST['inputData'];
      $result = $this->Property_model->exists('property', 'upi', $item);

      if ($result == 0) {
         echo 'true';
      }else{
         echo 'false';
      }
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
      if (!$this->ion_auth->in_group(array('admin', 'maker', 'checker'))){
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

   public function ldt_pending_list($offset = 0) {
      if (!$this->ion_auth->in_group(array('admin'))){redirect('dashboard');}

      $limit = 25;

      $pdid = $this->ldt_due();
      $results = $this->Property_model->get_property($limit, $offset, 1, $div_id = NULL, $dis_id = NULL, $upa_id = NULL , $pdid);

      // echo $this->db->last_query();  exit;

      $this->data['results'] = $results['rows'];
      $this->data['total_rows'] = $results['num_rows'];

      //pagination
      $this->data['pagination'] = create_pagination('property/reject_list/', $this->data['total_rows'], $limit, 3, $full_tag_wrap = true);

      // Load View
      $this->data['meta_title'] = 'Property LD Tax Pending List';
      $this->data['subview'] = 'ldt_pending_list';
      $this->load->view('backend/_layout_main', $this->data);
   }
   public function ldt_due(){
      $year = date('Y');
      $subqueryLDT= $this->db->select('property_id')->where('khajna_year',$year)->group_by('property_id')->get('property_khajna')->result();

      $pid= array();
      foreach($subqueryLDT as $row){$pid[] = $row->property_id;}
      $this->db->select('P.id');
      $this->db->from('property P');
      if(!empty($subqueryLDT)){
         $this->db->where_not_in("P.id", $pid);
      }
      $query = $this->db->get();

      $pdid= array();
      if ($query->num_rows() > 0) {
         foreach($query->result() as $row2){$pdid[] = $row2->id;}
      }
      return $pdid;
   }



   public function property_details($id){
      if (!$this->ion_auth->in_group(array('admin', 'members', 'viewer', 'checker', 'maker', 'owner'))){
         redirect('dashboard');
      }

      $results = $this->Property_model->get_info($id);
      // echo "<pre>";
      // print_r($results);exit();
      $this->data['info'] =  $results['info'];
      $this->data['owner'] = $results['owner'];
      
      $this->data['property_khatian'] = $results['property_khatian'];
      $this->data['property_khajna'] = $results['property_khajna'];
      // echo "<pre>"; print_r($results['property_khajna']);exit();
      $this->data['meta_title'] = 'Property Details';
      $this->data['subview'] = 'property_details';
      $this->load->view('backend/_layout_main', $this->data);
   }

   public function property_verify($id){
      if (!$this->ion_auth->in_group(array('admin', 'checker'))){
         redirect('dashboard');
      }
      //CI Validation
      $this->form_validation->set_rules('upi', 'UPI number', 'required|trim');
      // $this->form_validation->set_rules('upi', 'UPI number', 'required|trim|is_unique[property.upi]');

      // Validate and insert data
      if ($this->form_validation->run() == true){
         $form_data = array(
          'upi' => $this->input->post('upi'),  
          'status' => $this->input->post('status')
          );            

            //print_r($form_data); exit;
            //$this->Property_model->save('property_khajna', $owner_data);
         if ($this->Common_model->edit('property', $id, 'id', $form_data)) {
            if($this->input->post('status') == 1){
                  // URI Generate QR Code
               $this->qrcode_generator($id);
            }
            $this->session->set_flashdata('success', 'Property Verify update successfully.');
            redirect('property');
         }
      }
      $results = $this->Property_model->get_info($id);
      $this->data['info'] =  $results['info'];
         // echo "<pre>"; print_r($this->data['info']);exit();
      $this->data['owner'] = $results['owner'];

      $this->data['property_khatian'] = $results['property_khatian'];
      $this->data['property_khajna'] = $results['property_khajna'];

      $this->data['meta_title'] = 'Property Verification';
      $this->data['subview'] = 'property_verify';
      $this->load->view('backend/_layout_main', $this->data);
   }

   public function property_edit($id) {
      if (!$this->ion_auth->in_group(array('admin', 'checker', 'maker'))){
         redirect('dashboard');
      }    

      // Result
      $results = $this->Property_model->get_info($id);
      // echo "<pre>";
      // print_r($results);exit();
      $this->data['info'] =  $results['info'];
      $this->data['owner'] = $results['owner'];      
      $this->data['property_khatian'] = $results['property_khatian'];
      $this->data['property_khajna'] = $results['property_khajna'];  

      // Validate Input
      if($this->input->post('upi') != $this->data['info']->upi) {
         $is_unique =  '|is_unique[property.upi]';
      } else {
         $is_unique =  '';
      }
      $this->form_validation->set_rules('upi', 'UPI number', 'required|callback_username_valid|trim'.$is_unique);
      $this->form_validation->set_rules('project_id', 'project name', 'required|trim');
      $this->form_validation->set_rules('property_type_id', 'property type', 'required|trim');
      $this->form_validation->set_rules('property_status_id', 'property status', 'required|trim');
      $this->form_validation->set_rules('deed_no', 'deed no', 'required|trim');
      $this->form_validation->set_rules('deed_date', 'deed date', 'required|trim');
      $this->form_validation->set_rules('division_id', 'divition', 'required|trim');
      $this->form_validation->set_rules('district_id', 'district', 'required|trim');
      $this->form_validation->set_rules('upazila_id', 'police station', 'required|trim');
      $this->form_validation->set_rules('sub_reg_id', 'sub registry office', 'required|trim');
      $this->form_validation->set_rules('mouja_id', 'mouza', 'required|trim');

      // Insert Data
      if ($this->form_validation->run() === true) {
         $square_size = $this->input->post('square_size');

         $property_type_id = $this->input->post('property_type_id');
         if ($property_type_id == '' || $property_type_id == 6) {
            $square_size = NULL;
         }

         $original_document_type = $this->input->post('original_document_type');
         if($original_document_type == 1){
            $original_bank_id          = $this->input->post('original_bank_id');
            $original_bank_branch_id   = $this->input->post('original_bank_branch_id');
            $original_archive_name     = NULL;
            $original_archive_rack_id  = NULL;
            $original_archive_shelf_id = NULL;
            $original_archive_box_id   = NULL;
         }else{
            $original_bank_id          = NULL;
            $original_bank_branch_id   = NULL;
            $original_archive_name     = $this->input->post('original_archive_name');
            $original_archive_rack_id  = $this->input->post('original_archive_rack_id');
            $original_archive_shelf_id = $this->input->post('original_archive_shelf_id');
            $original_archive_box_id   = $this->input->post('original_archive_box_id');
         }
         $copy_document_type = $this->input->post('copy_document_type');
         if($copy_document_type == 1){
            $copy_bank_id           = $this->input->post('copy_bank_id');
            $copy_bank_branch_id    = $this->input->post('copy_bank_branch_id');
            $copy_archive_name      = NULL;
            $copy_archive_rack_id   = NULL;
            $copy_archive_shelf_id  = NULL;
            $copy_archive_box_id    = NULL;
         }else{
            $copy_bank_id           = NULL;
            $copy_bank_branch_id    = NULL;
            $copy_archive_name      = $this->input->post('copy_archive_name');
            $copy_archive_rack_id   = $this->input->post('copy_archive_rack_id');
            $copy_archive_shelf_id  = $this->input->post('copy_archive_shelf_id');
            $copy_archive_box_id    = $this->input->post('copy_archive_box_id');
         }

         $form_data = array(
            'upi' => $this->input->post('upi'),          
            'project_id' => $this->input->post('project_id'),
            'property_type_id' => $this->input->post('property_type_id'),
            'property_status_id' => $this->input->post('property_status_id'),
            'square_size' => $square_size,
            'deed_no' => $this->input->post('deed_no'),
            'deed_date' => $this->input->post('deed_date'),
            'division_id' => $this->input->post('division_id'),
            'district_id' => $this->input->post('district_id'),
            'upazila_id' => $this->input->post('upazila_id'),
            'sub_reg_id' => $this->input->post('sub_reg_id'),
            'mouja_id' => $this->input->post('mouja_id'),

            'original_document_type' => $original_document_type,
            'original_bank_id' => $original_bank_id,
            'original_bank_branch_id' => $original_bank_branch_id,
            'original_archive_name' => $original_archive_name,
            'original_archive_rack_id' => $original_archive_rack_id,
            'original_archive_shelf_id' => $original_archive_shelf_id,
            'original_archive_box_id' => $original_archive_box_id,

            'copy_document_type' => $copy_document_type,
            'copy_bank_id' => $copy_bank_id,
            'copy_bank_branch_id' => $copy_bank_branch_id,
            'copy_archive_name' => $copy_archive_name,
            'copy_archive_rack_id' => $copy_archive_rack_id,
            'copy_archive_shelf_id' => $copy_archive_shelf_id,
            'copy_archive_box_id' => $copy_archive_box_id,
         );

         // echo "<pre>"; print_r($form_data);exit();

         if($this->Common_model->edit('property',  $id, 'id', $form_data)){

            //last personal data id
            //$lastID = $this->db->insert_id();

            // Ownership
            if(isset($_POST['owner_id'])){
               for ($i = 0; $i < sizeof($_POST['owner_id']); $i++) {
                  //check exists data
                  @$exists = $this->Property_model->exists('property_owner', 'id', $_POST['hide_owner_id'][$i]);
                  if($exists){
                     $owner_data = array(
                        'owner_id' => $_POST['owner_id'][$i],
                        'ownership' => $_POST['ownership'][$i],
                        'note' => $_POST['note'][$i],
                        ); 
                     $this->Property_model->edit('property_owner', $_POST['hide_owner_id'][$i], 'id', $owner_data);
                  }else{
                     $owner_data = array(
                        'property_id' => $id,
                        'owner_id' => $_POST['owner_id'][$i],
                        'ownership' => $_POST['ownership'][$i],
                        'note' => $_POST['note'][$i],
                        );
                     $this->Property_model->save('property_owner', $owner_data);
                  }
               }
            }

            // Khajna and Dag No
            if(isset($_POST['khatian_cs'])){
               for ($i = 0; $i < sizeof($_POST['khatian_cs']); $i++) {
                  //check exists data
                  @$exists = $this->Property_model->exists('property_khatian_dag', 'id', $_POST['hide_khatian_id'][$i]);
                  if($exists){
                     $khatian_data = array(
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
                     $this->Property_model->edit('property_khatian_dag', $_POST['hide_khatian_id'][$i], 'id', $khatian_data);
                  }else{
                     $khatian_data = array(
                        'property_id' => $id,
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
                     $this->Property_model->save('property_khatian_dag', $khatian_data);
                  }
               }
            }

            // Khajna
            if(isset($_POST['receipt_no'])){
               for ($i = 0; $i < sizeof($_POST['receipt_no']); $i++) {
                  //check exists data
                  @$exists = $this->Property_model->exists('property_khajna', 'id', $_POST['hide_khajna_id'][$i]);
                  if($exists){
                     $khajna_data = array(
                        'receipt_no' => $_POST['receipt_no'][$i],
                        'payment_date' => $_POST['payment_date'][$i],
                        'amount' => $_POST['amount'][$i],
                        'khajna_year' => $_POST['khajna_year'][$i],
                        'note' => $_POST['note'][$i],
                        ); 
                     $this->Property_model->edit('property_khajna', $_POST['hide_khajna_id'][$i], 'id', $khajna_data);
                  }else{

                     $khajna_data = array(
                        'property_id' => $id,
                        'receipt_no' => $_POST['receipt_no'][$i],
                        'payment_date' => $_POST['payment_date'][$i],
                        'amount' => $_POST['amount'][$i],
                        'khajna_year' => $_POST['khajna_year'][$i],
                        'note' => $_POST['note'][$i],
                        );
                     $this->Property_model->save('property_khajna', $khajna_data);
                  }
               }
            }

            $this->session->set_flashdata('success', 'Property data update successfully.');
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
      
      $this->data['archive_center'] = $this->Common_model->get_archive_center();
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

      // Validate Input
      // $this->form_validation->set_rules('upi', 'upi', 'required|trim');
      // $this->form_validation->set_rules('upi', 'UPI number', 'trim|required|is_unique[property.upi]');
      $this->form_validation->set_rules('project_id', 'project name', 'required|trim');
      $this->form_validation->set_rules('property_type_id', 'property type', 'required|trim');
      $this->form_validation->set_rules('property_status_id', 'property status', 'required|trim');
      $this->form_validation->set_rules('deed_no', 'deed no', 'required|trim');
      $this->form_validation->set_rules('deed_date', 'deed date', 'required|trim');
      $this->form_validation->set_rules('division_id', 'divition', 'required|trim');
      $this->form_validation->set_rules('district_id', 'district', 'required|trim');
      $this->form_validation->set_rules('upazila_id', 'police station', 'required|trim');
      $this->form_validation->set_rules('sub_reg_id', 'sub registry office', 'required|trim');
      $this->form_validation->set_rules('mouja_id', 'mouza', 'required|trim');

      // Insert Data
      if ($this->form_validation->run() === true) {
         //  UPI Generate --------
         $upiCheck = $this->db->select('upi')->order_by('id','DESC')->limit(1)->get('property');
         $newUpi = 'BXP0001';
         if ($upiCheck->num_rows() > 0) {
            $lastUpi = $upiCheck->row()->upi;
            $mXDgt = substr($lastUpi,3,20);
            $dgtPlus = sprintf("%04d",$mXDgt+1);
            $newUpi = 'BXP'.$dgtPlus;
         }
         //------------ 

         $form_data = array(
            'upi' => $newUpi,          
            'project_id' => $this->input->post('project_id'),
            'property_type_id' => $this->input->post('property_type_id'),
            'property_status_id' => $this->input->post('property_status_id'),
            'deed_no' => $this->input->post('deed_no'),
            'deed_date' => $this->input->post('deed_date'),
            'division_id' => $this->input->post('division_id'),
            'district_id' => $this->input->post('district_id'),
            'upazila_id' => $this->input->post('upazila_id'),
            'sub_reg_id' => $this->input->post('sub_reg_id'),
            'mouja_id' => $this->input->post('mouja_id')
            );
         if ($this->input->post('square_size')) {
            $form_data['square_size'] = $this->input->post('square_size');
         }
         // echo "<pre>"; print_r($form_data);exit();
         if($this->Property_model->save('property', $form_data)){

            //last personal data id
            $lastID = $this->db->insert_id();

            // Create a dircroty when save a proprety, property ID is dirctrory name.
            // $dir_name = 1;
            if (!is_dir('uploads/docs/'.$lastID)) {
               mkdir('./uploads/docs/'.$lastID, 0777, TRUE);
            }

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

            echo $lastID;
         }else{
           echo 'Something is wrong'; 
        }
     }else{
         //echo 'All field is required.';
      echo validation_errors();
   }
}

public function edit_ajax($id) {
   $this->form_validation->set_rules('original_document_type', 'Origin Document Type', 'trim');
   $this->form_validation->set_rules('copy_document_type', 'Copy Document Type', 'trim');
      // Insert Data
   if ($this->form_validation->run() === true) {

      $form_data = array(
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
      if($this->Property_model->edit('property',$id, 'id', $form_data)){

            //last personal data id
         $lastID = $id;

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

         echo $lastID;
      }else{
        echo 'Something is wrong'; 
     }
  }else{
   echo 'All field is required.';
}
}

public function property_add() {
   if (!$this->ion_auth->in_group(array('admin', 'maker'))){
      redirect('dashboard');
   }
      // mkdir("test");
      // $result = mkdir ("/path/to/directory", "0777");


      // Dropdown
   $this->data['project_name'] = $this->Common_model->get_project_name();
   $this->data['property_type'] = $this->Common_model->get_property_type();
   $this->data['property_status'] = $this->Common_model->get_property_status();
   $this->data['sub_reg_office'] = $this->Common_model->get_sub_reg_office();
   $this->data['mouza'] = $this->Common_model->get_mouza();
   $this->data['bank_name'] = $this->Common_model->get_bank_name();
   $this->data['branch_name'] = $this->Common_model->get_branch_name();
   $this->data['copy_branch_name'] = $this->Common_model->get_branch_name();
   $this->data['archive_center'] = $this->Common_model->get_archive_center();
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


public function file_upload($file_id, $dir_name) {
      // echo $file_id; exit;
   $path = $this->img_path.'/'.$dir_name.'/'; 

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
            if (file_exists($path. '/' . $_FILES['file_title']['name'])) {
               $data = '<sapn class="text-danger">File already exists : </span>' . $_FILES['file_title']['name'] . '<span>';
               $response = array('status' => false, 'data' => $data);
            } else {
               $this->load->library('upload', $config);
               if (!$this->upload->do_upload('file_title')) {
                  $data = '<sapn class="text-danger">'. $this->upload->display_errors() .'</span>';
                  $response = array('status' => false, 'data' => $data);
               } else {                  
                  // Success 
                  if($file_id == 1){ // Tile Deed
                     $this->Property_model->edit('property', $dir_name, 'id', array('title_deed_file' => $_FILES['file_title']['name']));                     
                  }elseif($file_id == 2){ // Baya Deed
                   $this->Property_model->edit('property', $dir_name, 'id', array('baya_deed_file' => $_FILES['file_title']['name']));   
                  }elseif($file_id == 3){ // CS File
                     $this->Property_model->edit('property', $dir_name, 'id', array('cs_file' => $_FILES['file_title']['name'])); 
                  }elseif($file_id == 4){ // SA File
                     $this->Property_model->edit('property', $dir_name, 'id', array('sa_file' => $_FILES['file_title']['name'])); 
                  }elseif($file_id == 5){ // RS File
                     $this->Property_model->edit('property', $dir_name, 'id', array('rs_file' => $_FILES['file_title']['name'])); 
                  }elseif($file_id == 6){ // BS File
                     $this->Property_model->edit('property', $dir_name, 'id', array('bs_file' => $_FILES['file_title']['name'])); 
                  }elseif($file_id == 7){ // Mutation File
                     $this->Property_model->edit('property', $dir_name, 'id', array('mutation_file' => $_FILES['file_title']['name'])); 
                  }elseif($file_id == 8){ // Duplicate Carbon Receipt(DCR) File
                     $this->Property_model->edit('property', $dir_name, 'id', array('dcr_file' => $_FILES['file_title']['name'])); 
                  }elseif($file_id == 9){ // Halafnama File
                     $this->Property_model->edit('property', $dir_name, 'id', array('halafnama_file' => $_FILES['file_title']['name'])); 
                  }elseif($file_id == 10){ // Aam Muktarnama File
                     $this->Property_model->edit('property', $dir_name, 'id', array('aam_muktarnama_file' => $_FILES['file_title']['name'])); 
                  }elseif($file_id == 11){ // Other's File
                  $this->Property_model->edit('property', $dir_name, 'id', array('others_file' => $_FILES['file_title']['name'])); 
               }

               $data = '<span class="text-success">File successfully uploaded : </span> <span class="text-primary">' . $_FILES['file_title']['name']. '</span><button type="button" id="path_'.$file_id.'" onclick="fileRemoveAjax('.$file_id.')" class="btn btn-danger btn-sm" value="'.$path.$_FILES["file_title"]["name"].'">Remove</button>';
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

public function ajax_owner_del($id){
   $this->Common_model->delete('property_owner', 'id', $id);
   echo 'This information remove from database.';
}

public function ajax_khatian_del($id){
   $this->Common_model->delete('property_khatian_dag', 'id', $id);
   echo 'This information remove from database.';
}

public function ajax_khajna_del($id){
   $this->Common_model->delete('property_khajna', 'id', $id);
   echo 'This information remove from database.';
}

public function username_valid($str){
        // alpha_dash_space
        // return (!preg_match("/^([-a-z0-9_ ])+$/i", $str)) ? FALSE : TRUE;
   if (! preg_match('/^\S*$/', $str)) {
      $this->form_validation->set_message('username_valid', 'The %s field may only contain alpha characters & no white spaces.');
      return FALSE;
   } else {
      return TRUE;
   }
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


   /*************************** AJAX File Upload *****************************/
   /**************************************************************************/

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

   function delete($id) {
        $this->data['info'] = $this->Property_model->delete($id);
        $this->session->set_flashdata('success', 'Information delete successfully.');
        redirect('property');
   }

   /************* Property Document Download **************/
   public function property_download($id){
      if (!is_dir('uploads/docs/'.$id)) {
         mkdir('./uploads/docs/'.$id, 0777, TRUE);
      }

      $uPLocation = realpath('uploads/docs/'.$id);
      $upiInfo = $this->db->where('id',$id)->get('property');
      if(!$upiInfo->num_rows() > 0){
         exit('Property Not Exists');
      }

      $this->data = $this->Property_model->get_info($id);
      $this->data['report_title'] =  "Property Details";
      $upi = $this->data['info']->upi;

      $html = $this->load->view('report/property_details_upi', $this->data,true);
      $mpdf = new mPDF('', 'A4', 10, 'nikosh', 10, 10, 10, 5);
      $pdf_name = $upi.".pdf";

      $mpdf->WriteHTML($html);
      $mpdf->Output($uPLocation.'/'.$pdf_name, 'F');

      $pdf_file = FCPATH.'uploads/docs/'.$id.'/'.$pdf_name;
      $this->zip->read_file($pdf_file);

      $fileFLDs = array('title_deed_file','baya_deed_file','cs_file','sa_file','rs_file','bs_file','mutation_file','dcr_file','halafnama_file','aam_muktarnama_file','others_file');

      foreach ($fileFLDs as $name => $file){
         $file_info = $upiInfo->row()->$file;
         if(!empty($file_info)){
            $exist_file = FCPATH.'uploads/docs/'.$id.'/'.$file_info;
            $this->zip->read_file($exist_file);
         }
      }

      $filename = $upi.".zip";
      $this->zip->download($filename);
   }

   public function property_sale(){
      if (!$this->ion_auth->in_group(array('admin', 'maker'))){redirect('dashboard');}
      // Sale Function
      $this->form_validation->set_rules('upi_info', 'UPI', 'trim|required');
      // $this->form_validation->set_rules('pkd_id', 'UPI', 'required|trim');
      // $this->form_validation->set_rules('sale_size', 'Slae Lsnd Size', 'required|trim');
         // Insert Data
      if ($this->form_validation->run() === true) {
         $updCheck = 0;
         $upi     = $this->input->post('upi_info');
         // $sale_date     = $this->input->post('sale_date');
         $sale_date     = date('Y-m-d');
         $sale_sq_size     = $this->input->post('sale_sq_size');
         if (!empty($sale_sq_size)) {
            $sale_data = array(
                     'property_id'  => $upi,
                     'sale_square_size' => $sale_sq_size,
                     'sale_date'    => $sale_date,
                     'created'      => date('Y-m-d H:i:s'),
                  );
            if($this->db->insert('property_sale',$sale_data)){
               $this->db->where('id',$upi);
               $this->db->set('square_size',"square_size - $sale_sq_size",false);
               $this->db->update('property');
               
               ++$updCheck;
            }
         }

         foreach ($this->input->post('pkd_id') as $key => $value) {
            $sale_land_size = $this->input->post('sale_size')[$key];

            if (!empty($sale_land_size)) {
               $pkd_id = $this->input->post('pkd_id')[$key];
               $sale_data = array(
                        'property_id'  => $upi,
                        'pkd_id'       => $pkd_id,
                        'sale_land_size' => $sale_land_size,
                        'sale_date'    => $sale_date,
                        'created'      => date('Y-m-d H:i:s'),
                     );
               if($this->db->insert('property_sale',$sale_data)){
                  $this->db->where('id',$pkd_id);
                  $this->db->where('property_id',$upi);
                  $this->db->set('land_area',"land_area - $sale_land_size",false);
                  $this->db->update('property_khatian_dag');
                  
                  ++$updCheck;
               }
            }
         }
         if($updCheck>0){
            $this->session->set_flashdata('success', 'Property Sales successfully.');
         }else{
            $this->session->set_flashdata('success', 'Property Sales Error.');
         }
         // $pkd_id  = $this->input->post('pkd_id');
         // $sale_size = $this->input->post('sale_size');
      }
      // Dropdown
      $this->data['property_info'] = $this->db->select('id,upi')->where('status',1)->get('property')->result_array();
      // Load View
      $this->data['meta_title'] = 'Property Sale';
      $this->data['subview'] = 'property_sale';
      $this->load->view('backend/_layout_main', $this->data); 
   }

   /*public function delete_directory($dirname) {
      //echo $dirname; exit;
      if (is_dir($dirname)){$dir_handle = opendir($dirname);}
      if (!$dir_handle){return false;}
      while($file = readdir($dir_handle)) {
         if ($file != "." && $file != "..") {
            if (!is_dir($dirname."/".$file))
               unlink($dirname."/".$file);
            else
               delete_directory($dirname.'/'.$file);
         }
      }
      closedir($dir_handle);
      rmdir($dirname);
      return true;
   }*/

}
