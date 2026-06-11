<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Mycars_model extends MY_Model{
   public function __construct(){

   }

  public function mycars($user_id = NULL, $status = NULL) { 
    $this->db->select('C.*');
    $this->db->from('users U');
    $this->db->join('cars C', 'U.id = C.user_id', 'LEFT');
    
    $this->db->where('U.id', $user_id);
    if($status != NULL){$this->db->where('C.status', $status);}
    // $this->db->limit($limit);
    // $this->db->offset($offset);
    $this->db->order_by('C.reg_no', 'ASC');
    return $this->db->get()->result();
  }




}
?>