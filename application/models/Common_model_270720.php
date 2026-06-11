<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model {

   public function __construct() {
      parent::__construct();
      $this->load->model('Property/Property_model');
      $this->load->library(['ion_auth']);
   }

  // Token Update Script, Booking Done but not parking then the token to be free and Booking status is 3
  // Use in *Car_park_booking, *Report, *Settings Controller
  // Zuel Ali, 23-06-2020
  public function booking_token_AutoUpdate(){
    $today = date('Y-m-d');
    $condition_status = array(0,1);
    $query = $this->db->where("booking_date < ",$today)
            ->where_in('status',$condition_status)
            ->where('token_id IS NOT NULL')
            ->get('booking');
    if($query->num_rows() > 0){
      foreach ($query->result_array() as $key => $value) {
        $bookingData = array('status' => 3,'updated'=>date('Y-m-d H:i:s'));
        if($this->edit('booking', $value['id'], 'id', $bookingData)){
          $tokenData = array('status' => 0,'updated'=>date('Y-m-d H:i:s'));
          $this->edit('token', $value['token_id'], 'id', $tokenData);
        }
      }
    }
    return true;
  }

    public function get_data($table, $order_by=NULL, $order=NULL) {
      $this->db->select('*');
      $this->db->from($table);
      if($order != NULL){$this->db->order_by($order_by, $order);}
      $query = $this->db->get();
      
      if($query->num_rows() > 0){
          return $query->result();
      }else{
          return FALSE;
      }
    }
    public function getWhere($table, $id, $field){
      return $this->db->where($field,$id)->get($table)->row();
    }
    public function delete($tbl,$by,$id) {
        $this->db->where($by, $id);
        $this->db->delete($tbl);
        return TRUE;
    }

    public function parking_status(){
        $data[''] = '-select-';
        if ($this->ion_auth->in_group(array('staff'))){
          $stopPack = array('');
        }else{
          $stopPack = array(4,5);
        }
        $this->db->select("id, title, rate");
        $this->db->from('parking_rate');      
        $this->db->where_not_in('id',$stopPack);      
        $this->db->order_by('title', 'ASC');
        $query = $this->db->get();

        foreach ($query->result_array() AS $rows) {
            $data[$rows['id'].'_'.$rows['rate']] = $rows["title"].' - ('.$rows["rate"].')';
        }
        return $data;
    }

    public function get_packageCondition($id){
      return $this->db->where('id',$id)->get('parking_rate')->row()->note;
    }

    public function state(){
        // $data[''] = '-select state-';
        $this->db->select("id, state_name");
        $this->db->from('state');      
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get();

        foreach ($query->result_array() AS $rows) {
          $data[$rows['id']] = $rows["state_name"];
        }
        return $data;
    }

    public function get_users_old(){
      $data[''] = '--select--';
      $this->db->select('id, first_name');
      $this->db->where('active', 1);
      $query = $this->db->get('users');
      foreach ($query->result_array() AS $rows) {
         $data[$rows['id']] = $rows['first_name'];
      }
      return $data;
    }

    public function get_users(){
      $data[''] = '--select--';
      $this->db->select('U.id, U.first_name');
      $this->db->from('users U');
      $this->db->join('users_groups UG','U.id = UG.user_id');
      $this->db->where('UG.group_id',3);
      $this->db->where('U.active',1);
      $query = $this->db->get();

      foreach ($query->result_array() AS $rows) {
        $data[$rows['id']] = $rows['first_name'];
      }
      return $data;
    }

    public function get_cars(){
      $data[''] = '--select--';
      $this->db->select('U.id, U.username');
      $this->db->from('users U');
      $this->db->join('users_groups UG','U.id = UG.user_id');
      $this->db->where('UG.group_id',3);
      $this->db->where('U.active',1);
      $query = $this->db->get();

      foreach ($query->result_array() AS $rows) {
        $data[$rows['id']] = $rows['username'];
      }
      return $data;
    }

    public function get_tokens(){
      $data[''] = '--select--';
      $this->db->select('id, token_no');
      $this->db->where('status', 1);
      $query = $this->db->get('token');
      foreach ($query->result_array() AS $rows) {
         $data[$rows['id']] = $rows['token_no'];
      }
      return $data;
    }   


   public function get_user_details($id = NULL) {
      // if no id was passed use the current users id
      $id = isset($id) ? $id : $this->session->userdata('user_id');

      $this->db->select('id, first_name, last_name, username, email, phone, user_type, created_on, last_login');
      $this->db->from('users');
      $this->db->where('id', $id);
      $query = $this->db->get()->row();        

      return $query;
   }

   public function getAllData($table){
      return $this->db->get($table)->result_array();
   }

   public function save($tbl, $data){
      return $this->db->insert($tbl, $data);
   }

    public function edit($table, $id, $field, $data) {
        $this->db->where($field, $id);
        if ($this->db->update($table, $data)) {
            return true;
        } else {
            return false;
        }
    }

    public function get_configuration(){
        return $this->db->where('id', 1)->get('property_config')->row();
    }

    public function get_bank_name(){
        $data[''] = '-Select Bank Name-';
        $this->db->select("id, bank_name");
        $this->db->from('bank');      
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get();

        foreach ($query->result_array() AS $rows) {
            $data[$rows['id']] = $rows["bank_name"];
        }
        return $data;
    }
}
