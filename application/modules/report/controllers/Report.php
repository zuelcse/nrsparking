<?php defined('BASEPATH') or exit('No direct script access allowed');

class Report extends Backend_Controller {

	public function __construct() {
		parent::__construct();
      if (!$this->ion_auth->logged_in()) {
         redirect('login');
      }

      $this->data['module_title'] = 'Report';
      $this->load->model('Report_model');
      $this->load->model('property/Property_model');
      $this->load->model('Common_model');
      // Token Update Script, Booking Done but not parking then the token to be free and Booking status is 3
      $this->Common_model->booking_token_AutoUpdate();
		// $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
   }

   public function testpdf(){
      // Filter data
      $this->data['date_from'] = $this->input->post('date_from');
      $this->data['date_to'] = $this->input->post('date_to');


      // Results


      // Generate PDF
      $this->data['headding'] = 'Property List';
      $html = $this->load->view('pdf_testpage', $this->data, true);

      $mpdf = new mPDF('', 'A4', 10, '', 10, 10, 10, 5);
      $mpdf->WriteHtml($html);
      $mpdf->output();
      // $mpdf->output('report.pdf', "D");
   }
   
  public function index() {
    // if (!$this->ion_auth->is_admin()){ redirect('auth'); }
    if (!$this->ion_auth->in_group(array('admin','manager'))){ redirect('auth'); }

    $pkgInfo = $this->Common_model->get_data('parking_rate','title','ASC');
    $pkgs[''] = '--select--';
    foreach ($pkgInfo AS $row) {
      $pkgs[$row->id] = $row->title.' ('.$row->rate.')';
    }
    // print_r($pkgs);exit();

    $this->data['pkgs'] = $pkgs; 
    $this->data['users'] = $this->Common_model->get_users();
    $this->data['cars'] = $this->Common_model->get_cars();
    $this->data['tokens'] = $this->Common_model->get_tokens();

    // Load View
    $this->data['meta_title'] = 'Report';
    $this->data['subview'] = 'report_grid';
    $this->load->view('backend/_layout_main', $this->data);      
  }
   
   public function filtering_report_result(){
      $this->form_validation->set_rules('pkgs_id', 'Users', 'trim');
      $this->form_validation->set_rules('user_id', 'Users', 'trim');
      $this->form_validation->set_rules('token_id', 'Tokens', 'trim');
      $this->form_validation->set_rules('from_date', 'From Date', 'trim');
      $this->form_validation->set_rules('to_date', 'To Date', 'trim');
      
    if($this->form_validation->run() == true){
      $this->data['from_date'] = $from_date = $this->input->post('from_date');
      $this->data['to_date'] = $to_date = $this->input->post('to_date');
      $pkgs_id  = $this->input->post('pkgs_id');
      $user_id  = $this->input->post('user_id');
      $car_number = $this->input->post('car_number');
      $token_id   = $this->input->post('token_id');
      // $from_date=!empty($this->input->post('from_date'))?date_db_format($this->input->post('from_date')):NULL;
      // $to_date=!empty($this->input->post('to_date'))?date_db_format($this->input->post('to_date')):NULL;


      if($this->input->post('reportview') == 'booking_status') {
        $this->data['info'] = $this->Report_model->today_booking_status($from_date,$to_date,$pkgs_id,$user_id,$car_number,$token_id);
        // $this->load->view('today_booking_status', $this->data);
        // echo "<pre>";
        // print_r($this->data['info']);exit();
        $this->load->view('today_booking_status', $this->data);
        /*$html= $this->load->view('today_booking_status', $this->data, true);
        $mpdf = new mPDF('', 'A4', 10, 'nikosh', 10, 10, 10, 5);
        $mpdf->WriteHtml($html);
        $mpdf->output();*/
      }elseif($this->input->post('reportview') == 'booking_list') {
        $this->data['info'] = $this->Report_model->booking_list($from_date,$to_date,$pkgs_id,$user_id,$car_number,$token_id);
        // echo "<pre>";
        // print_r($this->data['info']);exit();
        $this->load->view('booking_list', $this->data);
        /*$html= $this->load->view('booking_list', $this->data,true);
        $mpdf = new mPDF('', 'A4-L', 10, 'nikosh', 10, 10, 10, 5);
        $mpdf->WriteHtml($html);
        $mpdf->output();*/
      }elseif($this->input->post('reportview') == 'filled_now') {
        $this->data['info'] = $this->Report_model->filled_now($from_date,$to_date,$pkgs_id,$user_id,$car_number,$token_id);
        // echo "<pre>";
        // print_r($this->data['info']);exit();
        $this->load->view('filled_now', $this->data);
        /*$html= $this->load->view('filled_now', $this->data,true);
        $mpdf = new mPDF('', 'A4-L', 10, 'nikosh', 10, 10, 10, 5);
        $mpdf->WriteHtml($html);
        $mpdf->output();*/
      }elseif($this->input->post('reportview') == 'booking_list_excel') {
        $this->data['info'] = $this->Report_model->booking_list($from_date,$to_date,$pkgs_id,$user_id,$car_number,$token_id);
        $this->load->view('booking_list_excel', $this->data);
        /*$html= $this->load->view('booking_list_excel', $this->data,true);
        // $html= $this->load->view('booking_list_excel', $this->data, true);
        $mpdf = new mPDF('', 'A4', 10, 'nikosh', 10, 10, 10, 5);
        $mpdf->WriteHtml($html);
        $mpdf->output();*/
      }elseif($this->input->post('reportview') == 'user_vehicles') {
        $this->data['info'] = $this->Report_model->user_vehicles($user_id,$car_number);
        // echo "<pre>";
        // print_r($this->data['info']);exit();
        $this->load->view('user_vehicles', $this->data);
        /*$html= $this->load->view('user_vehicles', $this->data,true);
        $mpdf = new mPDF('', 'A4-P', 10, 'nikosh', 10, 10, 10, 5);
        $mpdf->WriteHtml($html);
        $mpdf->output();*/
      }else{
        exit('This report is not done yet!');
      }
    }else{
      echo "<script>window.close();</script>";
    }
 }

   public function property_list($offset = 0) {
      if (!$this->ion_auth->is_admin()){
         redirect('login');
      }
      $limit = 25;

      $results = $this->Property_model->get_property($limit, $offset);
      // echo $this->db->last_query();  exit;

      $this->data['results'] = $results['rows'];
      $this->data['total_rows'] = $results['num_rows'];

      //pagination
      $this->data['pagination'] = create_pagination('property/property_list/', $this->data['total_rows'], $limit, 3, $full_tag_wrap = true);

      // Load View
      $this->data['meta_title'] = 'Property List';
      $this->data['subview'] = 'property_list';
      $this->load->view('backend/_layout_main', $this->data);      
   }

   public function property_add() {
      if (!$this->ion_auth->is_admin()){
         redirect('auth');
      }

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
            redirect("property/property_list"); 
         }
      }

      // Dropdown
      $this->data['project_name'] = $this->Common_model->get_project_name();
      $this->data['property_type'] = $this->Common_model->get_property_type();
      $this->data['property_status'] = $this->Common_model->get_property_status();
      $this->data['bank_name'] = $this->Common_model->get_bank_name();
      $this->data['rack_name'] = $this->Common_model->get_rack();
      $this->data['shelf_name'] = $this->Common_model->get_shelf();
      $this->data['divisions'] = $this->Common_model->get_division();
      // $this->data['districts'] = $this->Common_model->get_district();  
      // $this->data['upazilas'] = $this->Common_model->get_upazila(); 
      $this->data['owners'] = $this->Common_model->get_owner();

      // Load View
      $this->data['meta_title'] = 'Adding a Property';
      $this->data['subview'] = 'property_add';
      $this->load->view('backend/_layout_main', $this->data);      
   }


}
