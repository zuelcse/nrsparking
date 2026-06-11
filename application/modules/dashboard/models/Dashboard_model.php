<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends MY_Model{
  public function __construct(){}

  public function administrator_dashboard(){
    $today = date('Y-m-d');
    // $today = '2020-05-07';
    $user_id = $this->session->userdata('user_id');

  	$data['total_space'] = $this->db->where('id',1)->get('car_parking_qty')->row()->qty;
    $data['today_booking'] = $this->db->like('check_in_datetime',$today)->where('token_id is  NOT NULL')->get('booking')->num_rows();
    $data['today_unparked'] = $data['total_space'] - $data['today_booking'];

    // $ar = array(1,2);
    // $data['_today_arrive'] = $this->db->like('check_in_datetime',$today)
    //                         ->where_in('status',$ar)->get('booking')->num_rows();

    $data['total_arrived'] = $this->db->where('status',1)->get('booking')->num_rows();

    $data['today_release'] = $this->db->like('check_in_datetime',$today)
                            ->where('status',2)->get('booking')->num_rows();

    $data['today_unrelease'] = $data['total_arrived'] - $data['today_release'];

    $this->db->select('U.id');
    $this->db->from('users U');
    $this->db->join('users_groups UG','U.id = UG.user_id');
    $this->db->where('UG.group_id',3);
    $data['total_client'] = $this->db->get()->num_rows();

    $data['user_total_booking'] = $this->db->where('user_id',$user_id)->get('booking')->num_rows();
    $data['user_today_booking'] = $this->db->where('user_id',$user_id)->like('check_in_datetime',$today)->get('booking')->num_rows();
    $data['user_unpaid_booking'] = $this->db->where('user_id',$user_id)->where('token_id',NULL)->get('booking')->num_rows();


    // $data['user_today_booking'] = $this->db->where('user_id',$user_id)->where('booking_date',$today)->get('booking');


    // $data['total_land'] = $this->db->select_sum('land_area')->get('property_khatian_dag')->row()->land_area;

  	// $this->db->select('Pty.type_name, SUM(PKD.land_area) land_area');
  	// $this->db->from('property_type Pty');
  	// $this->db->join('property P','Pty.id = P.property_type_id','LEFT');
  	// $this->db->join('property_khatian_dag PKD','P.id = PKD.property_id','LEFT');
  	// $this->db->order_by('Pty.type_name');
  	// $this->db->group_by('P.property_type_id');
  	// $data['property_type_land'] = $this->db->get()->result_array();

  	/*$status = array('leased' => 1, 'mortgaged' => 3,);
  	$this->db->select('SUM(PKD.land_area) land_area');
  	$this->db->from('property P');
  	$this->db->join('property_khatian_dag PKD','P.id = PKD.property_id');
  	$this->db->where_in('P.property_status_id',$status);
  	$this->db->group_by('P.property_status_id');
  	$data['lease_mort'] = $this->db->get()->result_array();

  	$type = array('owned' => 4);
  	$this->db->select('SUM(PKD.land_area) land_area');
  	$this->db->from('property P');
  	$this->db->join('property_khatian_dag PKD','P.id = PKD.property_id');
  	$this->db->where_in('P.property_type_id',$type);
  	$this->db->group_by('P.property_type_id');
  	$data['owned_land'] = $this->db->get()->result_array();*/

  	// $data['total_project'] = $this->db->get('project')->num_rows();
  	// $data['total_property'] = $this->db->where('status',1)->get('property')->num_rows();
  	// $data['total_owner'] = $this->db->where('user_type',1)->get('users')->num_rows();

  	// $year = date('Y');
  	
  	// $data['total_ldt_property'] = $this->ldt_due()->num_rows();

  	// $this->db->select('PS.status_name, SUM(PKD.land_area) land_area');
  	// $this->db->from('property_status PS');
  	// $this->db->join('property P','PS.id = P.property_status_id','LEFT');
  	// $this->db->join('property_khatian_dag PKD','P.id = PKD.property_id','LEFT');
  	// $this->db->group_by('P.property_status_id');
  	// $data['property_status_land'] = $this->db->get()->result_array();

  	// $this->db->select('Pj.project_name, SUM(PKD.land_area) land_area');
  	// $this->db->from('project Pj');
  	// $this->db->join('property P','Pj.id = P.project_id','LEFT');
  	// $this->db->join('property_khatian_dag PKD','P.id = PKD.property_id','LEFT');
  	// $this->db->group_by('P.project_id');
  	// $data['project_land'] = $this->db->get()->result_array();


  	return $data;
  	print_r($data);exit();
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
  	$this->db->where("P.status", 1);
  	return $this->db->get();
  }


  public function checker_dashboard(){
    $data['approved_property']  = $this->db->where('status',1)->get('property')->num_rows();
    $data['pending_property']   = $this->db->where('status',0)->get('property')->num_rows();
    $data['reject_property']    = $this->db->where('status',3)->get('property')->num_rows();
    $data['archive_property']   = $this->db->where('status',2)->get('property')->num_rows();
    return $data;
  }
}