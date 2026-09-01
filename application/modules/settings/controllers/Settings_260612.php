<?php defined('BASEPATH') or exit('No direct script access allowed');

class Settings extends Backend_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Settings_model');
        $this->load->model('Common_model');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->form_validation->set_error_delimiters('<div class="alert alert-warning"> <i class="fa fa-warning"></i> ', '</div>');

        // Token Update Script, Booking Done but not parking then the token to be free and Booking status is 3
        $this->Common_model->booking_token_AutoUpdate();
    }

    /****************************** Car Parking Quantity ********************************/
    /************************************************************************/  
    public function car_parking_qty(){
        $this->data['results'] = $this->Common_model->get_data('car_parking_qty'); 

        // $this->data['users'] = $this->manage_model->users();
   		$this->data['meta_title'] = 'Car Parking Quantity';
   		$this->data['domain_title'] = $this->lang->line('domain_title');
   		$this->data['subview'] = 'car_parking_qty/all';
   		$this->load->view('backend/_layout_main', $this->data);
    }
    public function car_parking_qty_edit($id){
        $this->form_validation->set_rules('qty', 'Quantity', 'required|trim');
        $this->form_validation->set_rules('note', 'Note', 'trim');

        if ($this->form_validation->run() == true) {
            $form_data = array(
                'qty' => $this->input->post('qty'),
                'note' => $this->input->post('note'),
            );

            if ($this->Common_model->edit('car_parking_qty', $id, 'id', $form_data)) {
                $this->session->set_flashdata('success', 'Information delete successfully');
                redirect('settings/car_parking_qty');
            }
        }

        $this->data['info'] = $this->Common_model->getWhere('car_parking_qty', $id, 'id');

        // Load page
        $this->data['meta_title'] = 'Edit Parking Space Quantity';
        $this->data['subview'] = 'car_parking_qty/edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

    /****************************** Parking Rate********************************/
    /************************************************************************/  
    public function parking_rate(){
        $this->data['results'] = $this->Common_model->get_data('parking_rate'); 

        // $this->data['users'] = $this->manage_model->users();
        $this->data['meta_title'] = 'Parking Rate';
        $this->data['domain_title'] = $this->lang->line('domain_title');
        $this->data['subview'] = 'parking_rate/all';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function parking_rate_add(){
        $this->form_validation->set_rules('title', 'Parking Title', 'required|trim');
        $this->form_validation->set_rules('rate', 'Parking Rate', 'required|trim');
        $this->form_validation->set_rules('note', 'Note', 'trim');

        if ($this->form_validation->run() == true) {
            $form_data = array(
                'title' => $this->input->post('title'),
                'rate' => $this->input->post('rate'),
                'note' => $this->input->post('note'),
            );

            if ($this->Common_model->save('parking_rate', $form_data)) {
                $this->session->set_flashdata('success', 'Parking Rate create successfully.');
                redirect('settings/parking_rate');
            }
        }

        // $this->data['division'] = $this->Common_model->getWhere('parking_rate', $id, $field);

        // Load page
        $this->data['meta_title'] = 'Create Parking Rate';
        $this->data['subview'] = 'parking_rate/add';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function parking_rate_edit($id){
        $this->form_validation->set_rules('title', 'Parking Title', 'required|trim');
        $this->form_validation->set_rules('rate', 'Parking Rate', 'required|trim');
        $this->form_validation->set_rules('note', 'Note', 'trim');

        if ($this->form_validation->run() == true) {
            $form_data = array(
                'title' => $this->input->post('title'),
                'rate' => $this->input->post('rate'),
                'note' => $this->input->post('note'),
            );

            if ($this->Common_model->edit('parking_rate', $id, 'id', $form_data)) {
                $this->session->set_flashdata('success', 'Information delete successfully');
                redirect('settings/parking_rate');
            }
        }

        $this->data['info'] = $this->Common_model->getWhere('parking_rate', $id, 'id');

        // Load page
        $this->data['meta_title'] = 'Edit Parking Rate';
        $this->data['subview'] = 'parking_rate/edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function parking_rate_delete($id){
        if($this->Common_model->delete('parking_rate','id',$id)){
            $this->session->set_flashdata('success', 'Information delete successfully');
            redirect('settings/parking_rate');
        }else{
            $this->session->set_flashdata('warning', 'Something is wrong!');
            redirect('settings/parking_rate');
        }
    }
    /****************************** Token ********************************/
    /************************************************************************/  
    public function token(){
        $this->data['results'] = $this->Common_model->get_data('token'); 
        // echo "<pre>";
        // print_r($this->data['results']);exit();
        // $this->data['users'] = $this->manage_model->users();
        $this->data['meta_title'] = 'Token';
        $this->data['domain_title'] = $this->lang->line('domain_title');
        $this->data['subview'] = 'token/all';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function token_add(){
        $this->form_validation->set_rules('token_no', 'Token No.', 'trim');
        $this->form_validation->set_rules('csv_file', 'CSV File', 'trim');

        if ($this->form_validation->run() == true) {
            // $endNumber = $this->input->post('quantity');
            // //  Token Generate Start--------
            // $lastToken = $this->db->select('token_no')->order_by('id','DESC')->limit(1)->get('token');
            // $startNumber = 1;
            // if ($lastToken->num_rows() > 0) {
            //     $lastUpi = $lastToken->row()->token_no;
            //     $mXDgt = substr($lastUpi,1,20);
            //     $startNumber = $mXDgt+1;
            //     $endNumber += $startNumber;
            // }

            // $posted = 0;
            // for($i=$startNumber; $i < $endNumber; $i++){
            //     $dgtPlus = sprintf("%06d",$i);
            //     $newToken = 'A'.$dgtPlus;
            //     $form_data = array(
            //         'token_no' => $newToken,
            //         'status' => 0,
            //         'created' => date('Y-m-d H:i:s'),
            //     );
            //     if($this->Common_model->save('token', $form_data)){++$posted;}
            // }
            // // Token Generate End------------ 

            // if ($posted != 0) {
            //     $this->session->set_flashdata('success', $posted.' Token Generate successfully.');
            // }
            if($this->input->post('token_save')){
                $tokenNo = $this->input->post('token_no');
                $check = $this->db->where('token_no',$tokenNo)->get('token');
                if($check->num_rows() > 0){
                    $this->session->set_flashdata('warning', 'This token already exists.');
                }else{
                    $data = array(
                        'token_no' => $tokenNo,
                        'status' => 0,
                        'created' => date('Y-m-d H:i:s'),
                    );
                    if($this->Common_model->save('token', $data)){
                        $this->session->set_flashdata('success', 'Token Entered Successfully.');
                    }
                }
                
            }elseif($this->input->post('file_upload')){
                if($_FILES['csv_file']['name'] != ''){
                    $csv = $_FILES['csv_file']['tmp_name'];
                    $handle = fopen($csv,"r");
                    $posted = 0;
                    $exists = 0;
                    $sl = 0;
                    while (($row = fgetcsv($handle, 10000, ",")) != FALSE){
                        if($sl != 0){
                            $tokenNo = $row[1-1];
                            // echo $tokenNo.',';
                            $check = $this->db->where('token_no',$tokenNo)->get('token');
                            if($check->num_rows() == 0){
                                $data = array(
                                    'token_no' => $tokenNo,
                                    'status' => 0,
                                    'created' => date('Y-m-d H:i:s'),
                                );
                                if($this->Common_model->save('token', $data)){++$posted;}
                            }else{
                                ++$exists;
                            }
                        }
                        ++$sl;
                    }
                    // exit();
                    if($posted != 0) {
                        $this->session->set_flashdata('success', $posted.' Token Entered Successfully.');
                    }
                    if($exists != 0) {
                        $this->session->set_flashdata('warning', $exists.' Token already exists.');
                    }
                }
            }
            redirect('settings/token');
        }

        // $this->data['division'] = $this->Common_model->getWhere('parking_rate', $id, $field);

        // Load page
        $this->data['meta_title'] = 'Token Entry';
        $this->data['subview'] = 'token/add';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function token_edit_range(){
        $this->form_validation->set_rules('start_token_no', 'Start Token No.', 'trim|required');
        $this->form_validation->set_rules('end_token_no', 'End Token No.', 'trim');
        $this->form_validation->set_rules('status', 'Status', 'trim');

        if ($this->form_validation->run() == true) {
            $start_token_no = $this->input->post('start_token_no');
            $end_token_no = $this->input->post('end_token_no');
            if(empty($end_token_no)){$end_token_no = $start_token_no;}
            $count = 0;
            for ($i=$start_token_no; $i <= $end_token_no; $i++) {
                $form_data = array(
                    'token_no' => $i,
                    'status' => $this->input->post('status'),
                    'updated' => date('Y-m-d H:i:s')
                );

                if ($this->Common_model->edit('token', $i, 'token_no', $form_data)) {
                    $count++;
                }
            }
            if($count > 0){$this->session->set_flashdata('success', $count.' Token Edited Successfully.');}
            redirect('settings/token');
        }

        // $this->data['division'] = $this->Common_model->getWhere('parking_rate', $id, $field);

        // Load page
        $this->data['meta_title'] = 'Token Edit with Range';
        $this->data['subview'] = 'token/token_edit_range';
        $this->load->view('backend/_layout_main', $this->data);
    }


    public function token_edit_csv(){
        $this->form_validation->set_rules('csv_file', 'CSV File', 'trim');

        if ($this->form_validation->run() == true) {
            if($_FILES['csv_file']['name'] != ''){
                $csv = $_FILES['csv_file']['tmp_name'];
                $handle = fopen($csv,"r");
                $posted = $exists = $sl = $count = 0;
                while (($row = fgetcsv($handle, 10000, ",")) != FALSE){
                    // print_r($row);
                    // exit();
                    if($sl != 0){
                        $tokenNo = $row[1-1];
                        $statusV = $row[2-1];
                        if($statusV == 'Active'){$status=0;}
                        else{$status=1;}
                        $form_data = array(
                            'token_no' => $tokenNo,
                            'status' => $status,
                            'updated' => date('Y-m-d H:i:s'),
                        );
                        if ($this->Common_model->edit('token', $tokenNo, 'token_no', $form_data)) {
                            $count++;
                        }
                        

                    }
                    ++$sl;
                }
                // exit();
                if($count > 0){$this->session->set_flashdata('success', $count.' Token Edited Successfully.');}
                redirect('settings/token');
            }
        }

        // $this->data['division'] = $this->Common_model->getWhere('parking_rate', $id, $field);

        // Load page
        $this->data['meta_title'] = 'Token Edit with CSV';
        $this->data['subview'] = 'token/token_edit_csv';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function token_edit($id){
        $this->form_validation->set_rules('token_no', 'Token', 'trim');
        $this->form_validation->set_rules('status', 'Status', 'trim');

        if ($this->form_validation->run() == true) {
            $token_no = $this->input->post('token_no');
            $tCheck = $this->db->where('id !=',$id)->where('token_no',$token_no)->get('token');
            if($tCheck->num_rows() > 0){
                $this->session->set_flashdata('warning', $token_no.' token already exists.');
                redirect('settings/token_edit/'.$id);
            }else{
                $form_data = array(
                    'token_no' => $token_no,
                    'status' => $this->input->post('status'),
                    'updated' => date('Y-m-d H:i:s'),
                );

                if ($this->Common_model->edit('token', $id, 'id', $form_data)) {
                    $this->session->set_flashdata('success', 'Information update successfully');
                    redirect('settings/token');
                }
            }
        }

        $this->data['info'] = $this->Common_model->getWhere('token', $id, 'id');

        // Load page
        $this->data['meta_title'] = 'Edit Token';
        $this->data['subview'] = 'token/edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function token_delete($id){
        $tokenCheck = $this->db->where('token_id',$id)->get('booking');
        if($tokenCheck->num_rows() > 0){
            $this->session->set_flashdata('warning', 'This token has been used, so this token cannot be deleted.');
        }else{
            if($this->Common_model->delete('token','id',$id)){
                $this->session->set_flashdata('success', 'Information delete successfully');
            }
        }
        redirect('settings/token');
    }
    /****************************** Division ********************************/
    /************************************************************************/  
    public function division()
    {
         //$this->data['results'] = $this->Common_model->getAllData('divisions');
         // print_r($this->data['results']); exit;
         $this->data['results'] = $this->Common_model->get_data('divisions'); 

         // $this->data['users'] = $this->manage_model->users();
        $this->data['meta_title'] = 'Division';//$this->lang->line('edit_group_title');
        $this->data['domain_title'] = $this->lang->line('domain_title');
        $this->data['subview'] = 'division/all';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function division_add()
    {
       // CI Validation
        $this->form_validation->set_rules('name_en', 'Division Name English', 'required|trim');
        $this->form_validation->set_rules('name_bn', 'Division Name Bngla', 'required|trim');

        if ($this->form_validation->run() == true) {

            $form_data = array(
                'name_en' => $this->input->post('name_en'),
                'name_bn' => $this->input->post('name_bn')
            );

            if ($this->Common_model->save('divisions', $form_data)) {
                $this->session->set_flashdata('success', 'Division create successfully.');
                redirect('settings/division');
            }
        }

        // // Load page
        $this->data['meta_title'] = 'Create Division';
        $this->data['subview'] = 'division/add';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function division_edit($id)
    {
        // CI Validation
        $this->form_validation->set_rules('name_en', 'Division Name English', 'required|trim');
        $this->form_validation->set_rules('name_bn', 'Division Name Bngla', 'required|trim');

        if ($this->form_validation->run() == true) {

            $form_data = array(
                'name_en' => $this->input->post('name_en'),
                'name_bn' => $this->input->post('name_bn')
            );

            // print_r($form_data); exit;
            if ($this->Common_model->edit('divisions', $id, 'id', $form_data)) {
                $this->session->set_flashdata('success', 'Information update successfully.');
                redirect('settings/division');
            }
        }
        //Result
        $this->data['info'] = $this->Settings_model->get_info_division($id);

        // Load page
        $this->data['meta_title'] = 'Edit Division';
        $this->data['subview'] = 'division/edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function division_delete($id)
    {
        if($this->Settings_model->get_division_delete($id)){
            $this->session->set_flashdata('success', 'Information delete successfully');
            redirect('settings/division');
        }else{
            $this->session->set_flashdata('warning', 'Something is wrong!');
            redirect('settings/division');
        }

    }

    /****************************** District ********************************/
    /************************************************************************/    
    public function district(){
        $this->data['results'] = $this->Settings_model->get_district_list();
       // echo "<pre>";
       // print_r($this->data['results']); exit;

        // Load page
        $this->data['meta_title'] = 'District List';
        $this->data['subview'] = 'district/all';
        $this->load->view('backend/_layout_main', $this->data);
    }


    public function district_add(){
        $this->form_validation->set_rules('per_division_id', 'Division', 'required|trim');
        $this->form_validation->set_rules('name_en', 'District Name (in English)', 'required|trim');
        $this->form_validation->set_rules('name_bn', 'District Name (in Bengali)', 'trim');

        if ($this->form_validation->run() == true) {
            $form_data = array(
                'division_id' => $this->input->post('per_division_id'),
                'name_en' => $this->input->post('name_en'),
                'name_bn' => $this->input->post('name_bn'),
            );

            if ($this->Common_model->save('districts', $form_data)) {
                $this->session->set_flashdata('success', 'District create successfully.');
                redirect('settings/district');
            }
        }

        $this->data['division'] = $this->Common_model->get_division();

        // Load page
        $this->data['meta_title'] = 'Create District';
        $this->data['subview'] = 'district/add';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function district_edit($id){
        $this->form_validation->set_rules('division_id', 'Division', 'required|trim');
        $this->form_validation->set_rules('name_en', 'District Name (in English)', 'required|trim');
        $this->form_validation->set_rules('name_bn', 'District Name (in Bengali)', 'trim');

        if ($this->form_validation->run() == true) {
            $form_data = array(
                'division_id' => $this->input->post('division_id'),
                'name_en' => $this->input->post('name_en'),
                'name_bn' => $this->input->post('name_bn'),
            );

            if ($this->Common_model->edit('districts', $id, 'id', $form_data)) {
                $this->session->set_flashdata('success', 'District create successfully.');
                redirect('settings/district');
            }
        }

        $this->data['info'] = $this->Settings_model->get_info('districts', $id);
        $this->data['divisions'] = $this->Common_model->get_division();

        // Load page
        $this->data['meta_title'] = 'Edit District';
        $this->data['subview'] = 'district/edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function district_delete($id){
        if($this->Common_model->delete('districts','id',$id)){
            $this->session->set_flashdata('success', 'Information delete successfully');
            redirect('settings/district');
        }else{
            $this->session->set_flashdata('warning', 'Something is wrong!');
            redirect('settings/district');
        }
    }

    /****************************** Sub Register Office ********************************/
    /************************************************************************/  
    public function sub_register_office()
    {
         //$this->data['results'] = $this->Common_model->getAllData('divisions');
         
         $this->data['results'] = $this->Settings_model->get_sub_register_office(); 
         // print_r($this->data['results']); exit;
         // $this->data['users'] = $this->manage_model->users();
         $this->data['meta_title'] = 'Sub Register Office';//$this->lang->line('edit_group_title');
         $this->data['domain_title'] = $this->lang->line('domain_title');
         $this->data['subview'] = 'sub_register_office/all';
         $this->load->view('backend/_layout_main', $this->data);
    }

    public function sub_register_office_add(){
       // CI Validation
        $this->form_validation->set_rules('name_en', 'Sub Register Office Name English', 'required|trim');
        $this->form_validation->set_rules('name_bn', 'Sub Register Office Name Bangla', 'required|trim');
        $this->form_validation->set_rules('per_division_id', 'Division Name', 'required|trim');
        $this->form_validation->set_rules('per_district_id', 'District Name', 'required|trim');
        $this->form_validation->set_rules('per_upa_tha_id', 'Upazila Name', 'required|trim');

        if ($this->form_validation->run() == true) {

            $form_data = array(
                'name_en' => $this->input->post('name_en'),
                'name_bn' => $this->input->post('name_bn'),
                'per_division_id'=> $this->input->post('per_division_id'),
                'per_district_id'=> $this->input->post('per_district_id'),
                'per_upa_tha_id' => $this->input->post('per_upa_tha_id')
            );

            if ($this->Common_model->save('sub_register_office', $form_data)) {
               // print_r($form_data);exit();
                $this->session->set_flashdata('success', 'Sub Register Office create successfully.');
                redirect('settings/sub_register_office');
            }
        }

        //Dropdown
        $this->data['divisions'] = $this->Common_model->get_division(); 

        // // Load page
        $this->data['meta_title'] = 'Create Sub Register Office';
        $this->data['subview'] = 'sub_register_office/add';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function sub_register_office_edit($id)
    {
        // CI Validation
        $this->form_validation->set_rules('name_en', 'Sub Register Office Name English', 'required|trim');
        $this->form_validation->set_rules('name_bn', 'Sub Register Office Name Bangla', 'required|trim');
        $this->form_validation->set_rules('per_division_id', 'Division Name', 'required|trim');
        $this->form_validation->set_rules('per_district_id', 'District Name', 'required|trim');
        $this->form_validation->set_rules('per_upa_tha_id', 'Upazila Name', 'required|trim');

        if ($this->form_validation->run() == true) {

            $form_data = array(
                'name_en' => $this->input->post('name_en'),
                'name_bn' => $this->input->post('name_bn'),
                'per_division_id'=> $this->input->post('per_division_id'),
                'per_district_id'=> $this->input->post('per_district_id'),
                'per_upa_tha_id' => $this->input->post('per_upa_tha_id')
            );

            // print_r($form_data); exit;
            if ($this->Common_model->edit('sub_register_office', $id, 'id', $form_data)) {
                $this->session->set_flashdata('success', 'Information update successfully.');
                redirect('settings/sub_register_office');
            }
        }
        //Result
        $this->data['info'] = $this->Settings_model->get_info_sub_register_office($id);
        //Dropdown
        $this->data['divisions'] = $this->Common_model->get_division();
        $this->data['districts'] = $this->Common_model->get_district();  
        $this->data['upazilas'] = $this->Common_model->get_upazila();  
        // Load page
        $this->data['meta_title'] = 'Edit Sub Register Office';
        $this->data['subview'] = 'sub_register_office/edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function sub_register_office_delete($id)
    {
        if($this->Settings_model->get_sub_register_office_delete($id)){
            $this->session->set_flashdata('success', 'Information delete successfully');
            redirect('settings/sub_register_office');
        }else{
            $this->session->set_flashdata('warning', 'Something is wrong!');
            redirect('settings/sub_register_office');
        }

    }

    /****************************** Mouza ********************************/
    /************************************************************************/  
    public function mouza()
    {
         //$this->data['results'] = $this->Common_model->getAllData('divisions');
         
         $this->data['results'] = $this->Settings_model->get_mouza();
         // print_r($this->data['results']); exit;
         // $this->data['users'] = $this->manage_model->users();
         $this->data['meta_title'] = 'mouza';
         //$this->lang->line('edit_group_title');
         $this->data['domain_title'] = $this->lang->line('domain_title');
         $this->data['subview'] = 'mouza/all';
         $this->load->view('backend/_layout_main', $this->data);
    }

    public function mouza_add()
    {
       // CI Validation
        $this->form_validation->set_rules('name_en', 'Mouza Name', 'required|trim');

        if ($this->form_validation->run() == true) {

            $form_data = array(
                'name_en' => $this->input->post('name_en'),
                'no_en' => $this->input->post('no_en'),
                'per_division_id'=> $this->input->post('per_division_id'),
                'per_district_id'=> $this->input->post('per_district_id'),
                'per_upa_tha_id' => $this->input->post('per_upa_tha_id')
            );

            if ($this->Common_model->save('mouza', $form_data)) {
               // print_r($form_data);exit();
                $this->session->set_flashdata('success', 'Mouza create successfully.');
                redirect('settings/mouza');
            }
        }

        //Dropdown
        $this->data['divisions'] = $this->Common_model->get_division(); 

        // // Load page
        $this->data['meta_title'] = 'Create Mouza';
        $this->data['subview'] = 'mouza/add';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function mouza_edit($id)
    {
        // CI Validation
        $this->form_validation->set_rules('name_en', 'Mouza Name', 'required|trim');

        if ($this->form_validation->run() == true) {

            $form_data = array(
                'name_en' => $this->input->post('name_en'),
                'no_en' => $this->input->post('no_en'),
                'per_division_id'=> $this->input->post('per_division_id'),
                'per_district_id'=> $this->input->post('per_district_id'),
                'per_upa_tha_id' => $this->input->post('per_upa_tha_id')
            );

            // print_r($form_data); exit;
            if ($this->Common_model->edit('mouza', $id, 'id', $form_data)) {
                $this->session->set_flashdata('success', 'Information update successfully.');
                redirect('settings/mouza');
            }
        }
        //Result
        $this->data['info'] = $this->Settings_model->get_info_mouza($id);
        //Dropdown
        $this->data['divisions'] = $this->Common_model->get_division();
        $this->data['districts'] = $this->Common_model->get_district();  
        $this->data['upazilas'] = $this->Common_model->get_upazila();  
        // Load page
        $this->data['meta_title'] = 'Edit Mouza';
        $this->data['subview'] = 'mouza/edit';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function mouza_delete($id)
    {
        if($this->Settings_model->get_mouza_delete($id)){
            $this->session->set_flashdata('success', 'Information delete successfully');
            redirect('settings/mouza');
        }else{
            $this->session->set_flashdata('warning', 'Something is wrong!');
            redirect('settings/mouza');
        }

    }

}
