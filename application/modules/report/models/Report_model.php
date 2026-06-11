<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends MY_Model{
   public function __construct(){

   }

  public function booking_list($from_date,$to_date,$pkgs_id,$user_id,$car_number,$token_id){
    $this->db->select('U.email, U.first_name, U.username, C.reg_no, PR.title, PR.rate, T.token_no, B.*');
    $this->db->from('booking B');
    $this->db->join('users U', 'U.id = B.user_id', 'LEFT');
    $this->db->join('cars C', 'C.id = B.car', 'LEFT');
    $this->db->join('parking_rate PR', 'PR.id = B.parking_rate_id', 'LEFT');
    $this->db->join('token T', 'T.id = B.token_id', 'LEFT');
    
    if ($pkgs_id != '') { $this->db->where('B.parking_rate_id', $pkgs_id);}
    if ($user_id != '') { $this->db->where('B.user_id', $user_id);}
    if ($car_number != '') { $this->db->where('B.car', $car_number);}
    if ($token_id != '') { $this->db->where('B.token_id', $token_id);}
    $this->db->where("substr(B.check_in_datetime, 1,10) BETWEEN '$from_date' AND '$to_date'");
    $this->db->where("B.token_id is not NULL");
    $this->db->order_by('B.token_id', 'ASC');
    return $this->db->get()->result();
  }
  public function filled_now($from_date,$to_date,$pkgs_id,$user_id,$car_number,$token_id){
    $this->db->select('U.email, U.first_name, U.username, C.reg_no, PR.title, PR.rate, T.token_no, B.*');
    $this->db->from('booking B');
    $this->db->join('users U', 'U.id = B.user_id', 'LEFT');
    $this->db->join('cars C', 'C.id = B.car', 'LEFT');
    $this->db->join('parking_rate PR', 'PR.id = B.parking_rate_id', 'LEFT');
    $this->db->join('token T', 'T.id = B.token_id', 'LEFT');
    
    if ($pkgs_id != '') { $this->db->where('B.parking_rate_id', $pkgs_id);}
    if ($user_id != '') { $this->db->where('B.user_id', $user_id);}
    if ($car_number != '') { $this->db->where('B.car', $car_number);}
    if ($token_id != '') { $this->db->where('B.token_id', $token_id);}
    // $this->db->where("substr(B.check_in_datetime, 1,10) BETWEEN '$from_date' AND '$to_date'");
    $this->db->where('DATE(B.check_in_datetime) <= "'.$from_date.'"');
    $this->db->where('DATE(B.check_out_datetime) >= "'.$from_date.'"');
    $this->db->where("B.token_id is not NULL");
    $this->db->where("B.status = 0");
    $this->db->order_by('B.token_id', 'ASC');
    //$this->db->get()->result();
    //echo $this->db->last_query();exit($from_date.'X');
    return $this->db->get()->result();
  }
  public function user_vehicles($user_id,$car_number){
    /*$this->db->select('U.email, U.first_name, U.username, U.active as ustatus, C.reg_no, C.brand_model, C.status as cstatus');
    $this->db->from('users U');
    $this->db->join('cars C', 'C.user_id = U.id', 'LEFT');
    
    if ($user_id != '') { $this->db->where('U.id', $user_id);}
    if ($car_number != '') { $this->db->where('C.reg_no', $car_number);}
    $this->db->order_by('U.first_name', 'ASC');
    return $this->db->get()->result();
    */

    $this->db->select('id, email, first_name, surname, username, active as ustatus');
    $this->db->from('users U');
    if ($user_id != '') { $this->db->where('U.id', $user_id);}
    $this->db->order_by('U.first_name', 'ASC');
    // $this->db->limit(200);
    $data = $this->db->get()->result_array();

    foreach($data as $key=>$vals){
      $this->db->select('reg_no, brand_model, status as cstatus');
      $this->db->from('cars C');
      $this->db->where('C.user_id', $vals['id']);
      // if ($car_number != '') { $this->db->where('C.reg_no', $car_number);}
      $this->db->order_by('C.reg_no', 'ASC');
      $data[$key]['cars'] = $this->db->get()->result_array();
    }
    // echo "<pre>";
    // print_r($data);exit();
    return $data;
  }

  public function today_booking_status($from_date,$to_date,$pkgs_id,$user_id,$car_number,$token_id){
    $this->db->select('U.email, U.first_name, U.last_name, U.username, C.reg_no, PR.title, PR.rate, T.token_no, B.*');
    $this->db->from('booking B');
    $this->db->join('users U', 'U.id = B.user_id', 'LEFT');
    $this->db->join('cars C', 'C.id = B.car', 'LEFT');
    $this->db->join('parking_rate PR', 'PR.id = B.parking_rate_id', 'LEFT');
    $this->db->join('token T', 'T.id = B.token_id', 'LEFT');
    $this->db->where("substr(B.check_in_datetime, 1,10) BETWEEN '$from_date' AND '$to_date'");
    if(!empty($pkgs_id)){$this->db->where('B.parking_rate_id',$pkgs_id);}
    if(!empty($user_id)){$this->db->where('B.user_id',$user_id);}
    if(!empty($car_number)){$this->db->where('B.car',$car_number);}
    if(!empty($token_id)){$this->db->where('B.token_id',$token_id);}
    // $this->db->where("B.booking_date BETWEEN '$from_date' AND '$to_date'");
    $this->db->order_by('B.token_id', 'ASC');
    return $this->db->get()->result();
  }

   public function project_wise_report(){
      $project_id = $this->input->post('project_id');

      $this->db->select("PY.*, PT.project_name,PTy.type_name,PS.status_name,SUM(PKD.land_area) as land_area");
      $this->db->from('property PY');
      $this->db->join('project PT','PY.project_id = PT.id');
      $this->db->join('property_type PTy','PY.property_type_id = PTy.id');
      $this->db->join('property_status PS','PY.property_status_id = PS.id');
      $this->db->join('property_khatian_dag PKD','PY.id = PKD.property_id','LEFT');
      if(!empty($project_id)){
        $this->db->where('PT.id',$project_id);
      }
      $this->db->order_by('PY.upi',$project_id);
      $this->db->group_by('PKD.property_id',$project_id);
      $data = $this->db->get()->result_array();
      return $data;
   }

  public function ownership_report(){
    $owner_id = $this->input->post('owner_data_id');
    $data['owner_info'] = $this->db->select('email,first_name,phone')->where('id',$owner_id)->where('user_type',1)->get('users')->result_array();

    $this->db->select("P.upi,Pj.project_name,PO.ownership, PKD.*, PT.type_name, PS.status_name ");
    $this->db->from('property_owner PO');
    $this->db->where('PO.owner_id',$owner_id);
    $this->db->join('property P','PO.property_id = P.id');
    $this->db->join('property_khatian_dag PKD','P.id = PKD.property_id');
    $this->db->join('property_type PT','P.property_type_id = PT.id');
    $this->db->join('property_status PS','P.property_status_id = PS.id');
    $this->db->join('project Pj','P.project_id = Pj.id');
    $data['property_info'] = $this->db->get()->result_array();
    
    return $data;
  }

  public function property_summary_type(){
    $this->db->select('PT.type_name, SUM(PKD.land_area) land_area');
    $this->db->from('property_type PT');
    $this->db->join('property P','PT.id = P.property_type_id');
    $this->db->join('property_khatian_dag PKD','P.id = PKD.property_id');
    $this->db->group_by('P.property_type_id');
    return $this->db->get()->result_array();
  }
  public function property_summary_status(){
    $this->db->select('PS.status_name, SUM(PKD.land_area) land_area');
    $this->db->from('property_status PS');
    $this->db->join('property P','PS.id = P.property_status_id');
    $this->db->join('property_khatian_dag PKD','P.id = PKD.property_id');
    $this->db->group_by('P.property_type_id');
    return $this->db->get()->result_array();
  }

  public function document_location_details() {
    $this->db->select('p.upi,p.original_document_type, p.copy_document_type, pr.project_name, prt.type_name, prs.status_name, div.name_en, dis.name_en as dis_name_en, upa.name_en as upa_name_en, b.bank_name as original_bank_name, br.branch_name as original_branch_name,ac.archive_center_name as original_archive_center, r.rack_name as original_rack_name, sh.shelf_name as original_shelf_name, bx.box_name as original_box_name, cb.bank_name as copy_bank_name, cbr.branch_name as copy_branch_name, cac.archive_center_name as copy_archive_center, cr.rack_name as copy_rack_name, csh.shelf_name as copy_shelf_name, cbx.box_name as copy_box_name');
    $this->db->from('property p');
    $this->db->join('project pr', 'pr.id = p.project_id', 'LEFT');
    $this->db->join('property_type prt', 'prt.id = p.property_type_id', 'LEFT');
    $this->db->join('property_status prs', 'prs.id = p.property_status_id', 'LEFT');
    $this->db->join('divisions div', 'div.id = p.division_id', 'LEFT');
    $this->db->join('districts dis', 'dis.id = p.district_id', 'LEFT');
    $this->db->join('upazilas upa', 'upa.id = p.upazila_id', 'LEFT');
    // ========== original Document Location ==========
    $this->db->join('bank b', 'b.id = p.original_bank_id', 'LEFT');
    $this->db->join('branch br', 'br.id = p.original_bank_branch_id', 'LEFT');
    $this->db->join('archive_center ac', 'ac.id = p.original_archive_name', 'LEFT');
    $this->db->join('rack r', 'r.id = p.original_archive_rack_id', 'LEFT');
    $this->db->join('shelf sh', 'sh.id = p.original_archive_shelf_id', 'LEFT');
    $this->db->join('box bx', 'bx.id = p.original_archive_box_id', 'LEFT');

    // ========== Copy Document Location ==========
    $this->db->join('bank cb', 'cb.id = p.copy_bank_id', 'LEFT');
    $this->db->join('branch cbr', 'cbr.id = p.copy_bank_branch_id', 'LEFT');
    $this->db->join('archive_center cac', 'cac.id = p.copy_archive_name', 'LEFT');
    $this->db->join('rack cr', 'cr.id = p.copy_archive_rack_id', 'LEFT');
    $this->db->join('shelf csh', 'csh.id = p.copy_archive_shelf_id', 'LEFT');
    $this->db->join('box cbx', 'cbx.id = p.copy_archive_box_id', 'LEFT');
    // $this->db->where('p.id', $id);

    return $this->db->get()->result();
  }
  public function document_location_original() {
    $archive_center_id = $this->input->post('archive_center_id');
    $bank_id = $this->input->post('bank_id');
    // $id = $this->db->where('upi',$upi)->get('property')->row()->id;

    if(!empty($bank_id)){ $query = 'b.bank_name as original_bank_name, br.branch_name as original_branch_name,cb.bank_name as copy_bank_name, cbr.branch_name as copy_branch_name';
    }elseif (!empty($archive_center_id)) {
      $query = 'ac.archive_center_name as original_archive_center, r.rack_name as original_rack_name, sh.shelf_name as original_shelf_name, bx.box_name as original_box_name,
      cac.archive_center_name as copy_archive_center, cr.rack_name as copy_rack_name, csh.shelf_name as copy_shelf_name, cbx.box_name as copy_box_name';
    }

    $this->db->select("p.upi,p.original_document_type, p.copy_document_type, pr.project_name, prt.type_name, prs.status_name, div.name_en, dis.name_en as dis_name_en, upa.name_en as upa_name_en,$query");
    $this->db->from('property p');
    $this->db->join('project pr', 'pr.id = p.project_id', 'LEFT');
    $this->db->join('property_type prt', 'prt.id = p.property_type_id', 'LEFT');
    $this->db->join('property_status prs', 'prs.id = p.property_status_id', 'LEFT');
    $this->db->join('divisions div', 'div.id = p.division_id', 'LEFT');
    $this->db->join('districts dis', 'dis.id = p.district_id', 'LEFT');
    $this->db->join('upazilas upa', 'upa.id = p.upazila_id', 'LEFT');
    // ========== original Document Location ==========
    if(!empty($bank_id)){
      $this->db->join('bank b', 'b.id = p.original_bank_id', 'LEFT');
      $this->db->join('branch br', 'br.id = p.original_bank_branch_id', 'LEFT');
      $this->db->join('bank cb', 'cb.id = p.copy_bank_id', 'LEFT');
      $this->db->join('branch cbr', 'cbr.id = p.copy_bank_branch_id', 'LEFT');
      $this->db->where('p.original_document_type',1);
      $this->db->where('b.id',$bank_id);
    }elseif (!empty($archive_center_id)) {
      $this->db->join('archive_center ac', 'ac.id = p.original_archive_name', 'LEFT');
      $this->db->join('rack r', 'r.id = p.original_archive_rack_id', 'LEFT');
      $this->db->join('shelf sh', 'sh.id = p.original_archive_shelf_id', 'LEFT');
      $this->db->join('box bx', 'bx.id = p.original_archive_box_id', 'LEFT');
      $this->db->join('archive_center cac', 'cac.id = p.copy_archive_name', 'LEFT');
      $this->db->join('rack cr', 'cr.id = p.copy_archive_rack_id', 'LEFT');
      $this->db->join('shelf csh', 'csh.id = p.copy_archive_shelf_id', 'LEFT');
      $this->db->join('box cbx', 'cbx.id = p.copy_archive_box_id', 'LEFT');
      $this->db->where('p.original_document_type',2);
      $this->db->where('p.original_archive_name',$archive_center_id);
    }
    // ========== Copy Document Location ==========
    // $this->db->where('p.id', $id);
    return $this->db->get()->result();
    echo "<pre>";
    print_r($this->db->get()->result());exit();
  }
  public function document_location_copy() {
    $archive_center_id = $this->input->post('archive_center_id');
    $bank_id = $this->input->post('bank_id');
    // $id = $this->db->where('upi',$upi)->get('property')->row()->id;

    if(!empty($bank_id)){ $query = 'b.bank_name as original_bank_name, br.branch_name as original_branch_name,cb.bank_name as copy_bank_name, cbr.branch_name as copy_branch_name';
    }elseif (!empty($archive_center_id)) {
      $query = 'ac.archive_center_name as original_archive_center, r.rack_name as original_rack_name, sh.shelf_name as original_shelf_name, bx.box_name as original_box_name,
      cac.archive_center_name as copy_archive_center, cr.rack_name as copy_rack_name, csh.shelf_name as copy_shelf_name, cbx.box_name as copy_box_name';
    }

    $this->db->select("p.upi,p.original_document_type, p.copy_document_type, pr.project_name, prt.type_name, prs.status_name, div.name_en, dis.name_en as dis_name_en, upa.name_en as upa_name_en,$query");
    $this->db->from('property p');
    $this->db->join('project pr', 'pr.id = p.project_id', 'LEFT');
    $this->db->join('property_type prt', 'prt.id = p.property_type_id', 'LEFT');
    $this->db->join('property_status prs', 'prs.id = p.property_status_id', 'LEFT');
    $this->db->join('divisions div', 'div.id = p.division_id', 'LEFT');
    $this->db->join('districts dis', 'dis.id = p.district_id', 'LEFT');
    $this->db->join('upazilas upa', 'upa.id = p.upazila_id', 'LEFT');
    // ========== original Document Location ==========
    if(!empty($bank_id)){
      $this->db->join('bank b', 'b.id = p.original_bank_id', 'LEFT');
      $this->db->join('branch br', 'br.id = p.original_bank_branch_id', 'LEFT');
      $this->db->join('bank cb', 'cb.id = p.copy_bank_id', 'LEFT');
      $this->db->join('branch cbr', 'cbr.id = p.copy_bank_branch_id', 'LEFT');
      $this->db->where('p.copy_document_type',1);
      $this->db->where('b.id',$bank_id);
    }elseif (!empty($archive_center_id)) {
      $this->db->join('archive_center ac', 'ac.id = p.original_archive_name', 'LEFT');
      $this->db->join('rack r', 'r.id = p.original_archive_rack_id', 'LEFT');
      $this->db->join('shelf sh', 'sh.id = p.original_archive_shelf_id', 'LEFT');
      $this->db->join('box bx', 'bx.id = p.original_archive_box_id', 'LEFT');
      $this->db->join('archive_center cac', 'cac.id = p.copy_archive_name', 'LEFT');
      $this->db->join('rack cr', 'cr.id = p.copy_archive_rack_id', 'LEFT');
      $this->db->join('shelf csh', 'csh.id = p.copy_archive_shelf_id', 'LEFT');
      $this->db->join('box cbx', 'cbx.id = p.copy_archive_box_id', 'LEFT');
      $this->db->where('p.copy_document_type',2);
      $this->db->where('p.copy_archive_name',$archive_center_id);
    }
    // ========== Copy Document Location ==========
    // $this->db->where('p.id', $id);
    return $this->db->get()->result();
    echo "<pre>";
    print_r($this->db->get()->result());exit();
  }

  public function document_status_missing(){
    $doc_id = $this->input->post('doc_id');
    if($doc_id != 'all'){$docs[$doc_id] = $this->uploadFls($doc_id);}
    else{$docs = $this->uploadFls();}
    $data['flds'] = $docs;
    foreach ($docs as $key => $value) {$this->db->select($key);}
    $this->db->select("P.upi,Pj.project_name, PT.type_name, PS.status_name");
    $this->db->from('property P');
    $this->db->join('property_type PT','P.property_type_id = PT.id');
    $this->db->join('property_status PS','P.property_status_id = PS.id');
    $this->db->join('project Pj','P.project_id = Pj.id');
    if($doc_id != 'all'){
      foreach ($docs as $key => $value) {$this->db->where($key,NULL);}
    }
      
    $data['info'] = $this->db->get()->result_array();
    return $data;
    // echo "<pre>";
    // print_r($data['info']);exit();
  }
  public function uploadFls($sl = NULL){
    $fileFLDs = array(
      'title_deed_file' => 'Title Deed',
      'baya_deed_file' => 'Baya Deed',
      'cs_file' => 'CS',
      'sa_file' => 'SA',
      'rs_file' => 'RS',
      'bs_file' => 'BS',
      'mutation_file' => 'Mutation',
      'dcr_file' => 'DCR',
      'halafnama_file' => 'Halafnama',
      'aam_muktarnama_file' => 'Aam-Muktarnama',
      'others_file' => 'Others'
    );

    if($sl != NULL){ return $fileFLDs[$sl]; }
    else{return $fileFLDs;}
  }

  public function sales_report(){
    $data['from_date']=$from_date = $this->input->post('from_date');
    $data['to_date']=$to_date   = $this->input->post('to_date');

    $this->db->select("P.upi, P.square_size, Pj.project_name, PKD.*, PT.type_name, PS.status_name, S.*");
    $this->db->from('property_sale S');
    $this->db->join('property P','S.property_id = P.id');
    $this->db->join('property_khatian_dag PKD','S.pkd_id = PKD.id','LEFT');
    $this->db->join('property_type PT','P.property_type_id = PT.id','LEFT');
    $this->db->join('property_status PS','P.property_status_id = PS.id','LEFT');
    $this->db->join('project Pj','P.project_id = Pj.id');
    $this->db->where("S.sale_date BETWEEN '$from_date' AND '$to_date'");
    $this->db->order_by('S.sale_date','ASC');
    $this->db->order_by('P.upi','ASC');
    $data['info'] = $this->db->get()->result_array();
    return $data;
    echo "<pre>";
    print_r($data);exit();
  }
}
?>