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


    /****************************** Blog ********************************/

    public function blog(){
        $this->data['results'] = $this->Common_model->get_data('blogs'); 

        // $this->data['users'] = $this->manage_model->users();
        $this->data['meta_title'] = 'Blog';
        $this->data['domain_title'] = $this->lang->line('domain_title');
        $this->data['subview'] = 'blog/all';
        $this->load->view('backend/_layout_main', $this->data);
    }
    public function blog_add(){
        $this->setBlogValidationRules();
        if ($this->form_validation->run() === true) {
            $title = trim((string) $this->input->post('title', true));
            $slugInput = trim((string) $this->input->post('slug', true));
            $slug = $this->makeSlug($slugInput !== '' ? $slugInput : $title);

            // print_r($this->session);exit;
            if ($this->Settings_model->getBySlug($slug)) {
                $this->session->set_flashdata('warning', 'Slug already exists. Use a unique slug.');
                redirect('settings/blog_add');
                return;
            }
            $uploadedImage = $this->handleBlogImageUpload();
            $status = (string) $this->input->post('status', true);
            $publishedAt = date('Y-m-d H:i:s');

            $form_data = array(
                'title' => $title,
                'slug' => $slug,
                'meta_title' => trim((string) $this->input->post('meta_title', true)),
                'meta_description' => trim((string) $this->input->post('meta_description', true)),
                'meta_tags' => trim((string) $this->input->post('meta_tags', true)),
                'short_description' => trim((string) $this->input->post('short_description', true)),
                'content' => (string) $this->input->post('content', false),
                'featured_image' => $uploadedImage !== null ? $uploadedImage : null,
                'status' => $status,
                'published_at' => $publishedAt,
                'created_by' => (int) $this->session->userdata('user_id'),
                'updated_by' => (int) $this->session->userdata('user_id'),
            );

            if ($this->Common_model->save('blogs', $form_data)) {
                $this->session->set_flashdata('success', 'Blog create successfully.');
                redirect('settings/blog');
            }
        }

        // Load page
        $this->data['meta_title'] = 'Create Blog Rate';
        $this->data['subview'] = 'blog/add';
        $this->load->view('backend/_layout_main', $this->data);
    }

    public function blog_edit($id){
        $this->setBlogValidationRules();

        if ($this->form_validation->run() == true) {
            $title = trim((string) $this->input->post('title', true));
            $slugInput = trim((string) $this->input->post('slug', true));
            $slug = $this->makeSlug($slugInput !== '' ? $slugInput : $title);
            $status = (string) $this->input->post('status', true);

            $form_data = array(
                'title' => $this->input->post('title'),
                // 'rate' => $this->input->post('rate'),
                // 'note' => $this->input->post('note'),
                'title' => $title,

                'slug' => $slug,
                'meta_title' => trim((string) $this->input->post('meta_title', true)),
                'meta_description' => trim((string) $this->input->post('meta_description', true)),
                'meta_tags' => trim((string) $this->input->post('meta_tags', true)),
                'short_description' => trim((string) $this->input->post('short_description', true)),
                'content' => (string) $this->input->post('content', false),
                // 'featured_image' => $featuredImage,
                'status' => $status,
                //'published_at' => $publishedAt,
                // 'updated_by' => (int) $this->session->userdata('admin_user_id'),
            );

            $uploadedImage = $this->handleBlogImageUpload();
            if ($uploadedImage === false) {
                redirect('admin/blog/edit/' . (int) $blog->id);
                return;
            }

            $featuredImage = isset($blog->featured_image) ? (string) $blog->featured_image : null;
            if ($uploadedImage !== null) {
                $featuredImage = $uploadedImage;
            }

            if($featuredImage){
                $form_data['featured_image'] = $featuredImage;
            }
        // print_r($form_data);exit;
            if ($this->Common_model->edit('blogs', $id, 'id', $form_data)) {
                $this->session->set_flashdata('success', 'Information update successfully');
                redirect('settings/blog');
            }
        }

        $this->data['blog'] = $this->Common_model->getWhere('blogs', $id, 'id');

        // Load page
        $this->data['meta_title'] = 'Edit Blog';
        $this->data['subview'] = 'blog/edit';
        $this->load->view('backend/_layout_main', $this->data);
    }


    private function makeSlug($value)
    {
        $value = strtolower(trim((string) $value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        return trim((string) $value, '-');
    }

    private function setBlogValidationRules()
    {
        $this->form_validation->set_rules('title', 'Title', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('slug', 'Slug', 'trim|max_length[255]');
        $this->form_validation->set_rules('meta_title', 'Meta Title', 'trim|max_length[255]');
        $this->form_validation->set_rules('meta_description', 'Meta Description', 'trim|max_length[500]');
        $this->form_validation->set_rules('meta_tags', 'Meta Tags', 'trim|max_length[500]');
        $this->form_validation->set_rules('short_description', 'Short Description', 'trim|max_length[500]');
        $this->form_validation->set_rules('content', 'Content', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[draft,published]');
        $this->form_validation->set_rules('published_at', 'Published At', 'trim');
    }

    private function handleBlogImageUpload()
    {
        if (!isset($_FILES['featured_image_file']) || empty($_FILES['featured_image_file']['name'])) {
            return null;
        }

        $uploadPath = FCPATH . 'uploads/blog/';
        if (!is_dir($uploadPath)) {
            @mkdir($uploadPath, 0777, true);
        }
        @chmod(FCPATH . 'uploads/', 0777);
        @chmod($uploadPath, 0777);
        if (!is_writable($uploadPath)) {
            $this->session->set_flashdata('blog_error', 'Upload folder is not writable. Please check permissions for uploads/blog.');
            return false;
        }

        $config = array(
            'upload_path' => $uploadPath,
            'allowed_types' => 'jpg|jpeg|png|gif|webp',
            'max_size' => 4096,
            'encrypt_name' => true,
        );

        $this->upload->initialize($config);
        if (!$this->upload->do_upload('featured_image_file')) {
            $this->session->set_flashdata('blog_error', $this->upload->display_errors('', ''));
            return false;
        }

        $uploaded = $this->upload->data();
        return 'uploads/blog/' . $uploaded['file_name'];
    }
    public function blog_delete($id){
        if($this->Common_model->delete('blogs','id',$id)){
            $this->session->set_flashdata('success', 'Information delete successfully');
            redirect('settings/blog');
        }else{
            $this->session->set_flashdata('warning', 'Something is wrong!');
            redirect('settings/blog');
        }
    }
}
