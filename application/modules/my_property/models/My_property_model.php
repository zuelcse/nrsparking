<?php defined('BASEPATH') OR exit('No direct script access allowed');
class My_property_model extends CI_Model {
	public function __construct() {}

	public function my_property_list($user_id){
    $this->db->select("P.upi,Pj.project_name,PO.ownership, PKD.*, PT.type_name, PS.status_name ");
    $this->db->from('property_owner PO');
    $this->db->where('PO.owner_id',$user_id);
    $this->db->join('property P','PO.property_id = P.id');
    $this->db->join('property_khatian_dag PKD','P.id = PKD.property_id');
    $this->db->join('property_type PT','P.property_type_id = PT.id');
    $this->db->join('property_status PS','P.property_status_id = PS.id');
    $this->db->join('project Pj','P.project_id = Pj.id');
    return $this->db->get()->result_array();
  }


}
?>