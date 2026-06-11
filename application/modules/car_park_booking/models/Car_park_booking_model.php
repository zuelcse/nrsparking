<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Car_park_booking_model extends MY_Model{
   public function __construct(){

   }

  public function booking_list($limit = 1000, $offset = 0, $user_id = NULL) {
    // $user_id = NULL;
    // if ($this->ion_auth->in_group(array('user'))){$user_id = $this->session->userdata('user_id');}
      
    $this->db->select('U.username, U.email, U.first_name, U.phone, C.reg_no, C.brand_model, PR.title, PR.rate, T.token_no, B.*');
    $this->db->from('booking B');
    $this->db->join('users U', 'U.id = B.user_id', 'LEFT');
    $this->db->join('cars C', 'C.id = B.car', 'LEFT');
    $this->db->join('parking_rate PR', 'PR.id = B.parking_rate_id', 'LEFT');
    $this->db->join('token T', 'T.id = B.token_id', 'LEFT');
    
    if ($user_id != NULL) { $this->db->where('B.user_id', $user_id);}
    $this->db->where('B.token_id IS NOT NULL');//Only Paid Bookings
    $this->db->limit($limit);
    $this->db->offset($offset);
    $this->db->order_by('B.id', 'DESC');
    return $this->db->get()->result();
  }
  public function booking_list_self($limit = 1000, $offset = 0, $user_id = NULL) {
    $this->db->select('U.username, U.email, U.first_name, U.phone, C.reg_no, C.brand_model, PR.title, PR.rate, T.token_no, B.*');
    $this->db->from('booking B');
    $this->db->join('users U', 'U.id = B.user_id', 'LEFT');
    $this->db->join('cars C', 'C.id = B.car', 'LEFT');
    $this->db->join('parking_rate PR', 'PR.id = B.parking_rate_id', 'LEFT');
    $this->db->join('token T', 'T.id = B.token_id', 'LEFT');
    
    if ($user_id != NULL) { $this->db->where('B.user_id', $user_id);}
    // $this->db->where('B.token_id IS NOT NULL');// For All Bookings
    $this->db->limit($limit);
    $this->db->offset($offset);
    $this->db->order_by('B.id', 'DESC');
    return $this->db->get()->result();
  }

  public function get_info($id) { 
    $this->db->select('U.email, U.first_name, U.username, C.reg_no, C.brand_model, PR.title, PR.rate, T.token_no, B.*');
    $this->db->from('booking B');
    $this->db->join('users U', 'U.id = B.user_id', 'LEFT');
    $this->db->join('cars C', 'C.id = B.car', 'LEFT');
    $this->db->join('parking_rate PR', 'PR.id = B.parking_rate_id', 'LEFT');
    $this->db->join('token T', 'T.id = B.token_id', 'LEFT');
    
    $this->db->where('B.id', $id);
    return $this->db->get()->row();
  }


    public function get_basic_info($id){
        $this->db->select('id, upi, status');
        $this->db->from('property');
        $this->db->where('id',$id);
        $query = $this->db->get()->row();

        return $query;
    }

   public function users(){
      $data = $this->db->get('users')->result_array();
      foreach($data as $key => $val){
         $id = $val['id'];

         $this->db->select('G.*');
         $this->db->from('users_groups UG');
         $this->db->where('UG.user_id',$id);
         $this->db->join('groups G','UG.group_id = G.id');
         $data[$key]['roles'] = $this->db->get()->result_array();
      }
      return $data;
   }

   // function delete($id){
   //  $this->db->where('id', $id);
   //  $this->db->delete('booking');
   //  return true;
   // }

    /*function delete($id) {
        $img_path = './uploads/docs/'.$id.'/';
        $info = $this->get_info($id);

        if(!empty($info['info']->title_deed_file)){
           @unlink($img_path.'/'.$info['info']->title_deed_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }
        if(!empty($info['info']->baya_deed_file)){
           @unlink($img_path.'/'.$info['info']->baya_deed_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }
        
        if(!empty($info['info']->cs_file)){
           @unlink($img_path.'/'.$info['info']->cs_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }

        if(!empty($info['info']->sa_file)){
           @unlink($img_path.'/'.$info['info']->sa_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }

        if(!empty($info['info']->rs_file)){
           @unlink($img_path.'/'.$info['info']->rs_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }
        if(!empty($info['info']->bs_file)){
           @unlink($img_path.'/'.$info['info']->bs_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }

        if(!empty($info['info']->mutation_file)){
           @unlink($img_path.'/'.$info['info']->mutation_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }

        if(!empty($info['info']->dcr_file)){
           @unlink($img_path.'/'.$info['info']->dcr_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }

        if(!empty($info['info']->halafnama_file)){
           @unlink($img_path.'/'.$info['info']->halafnama_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }
        if(!empty($info['info']->aam_muktarnama_file)){
           @unlink($img_path.$info['info']->aam_muktarnama_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }
        if(!empty($info['info']->others_file)){
           @unlink($img_path.'/'.$info['info']->others_file);
           // @unlink($img_path_thumbs.$info['info']->image_file);
        }

        @unlink($img_path.'/BXP-0030.pdf');

        rmdir($img_path);

        $this->db->where('id', $id);
        $this->db->delete('property');

        $this->db->where('property_id', $id);
        $this->db->delete('property_khatian_dag');
        
        $this->db->where('property_id', $id);
        $this->db->delete('property_khajna');

        $this->db->where('property_id', $id);
        $this->db->delete('property_owner');
        
        return TRUE;
    }
    
    function delete_img($id) {
        $img_path = '../uploads/docs/';
        $info = $this->get_info($id);
        print_r($info);exit();

        if(!empty($info->title_deed_file)){
           @unlink($img_path.$info->title_deed_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }
        if(!empty($info->baya_deed_file)){
           @unlink($img_path.$info->baya_deed_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }
        
        if(!empty($info->cs_file)){
           @unlink($img_path.$info->cs_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }

        if(!empty($info->sa_file)){
           @unlink($img_path.$info->sa_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }

        if(!empty($info->rs_file)){
           @unlink($img_path.$info->rs_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }
        if(!empty($info->bs_file)){
           @unlink($img_path.$info->bs_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }

        if(!empty($info->mutation_file)){
           @unlink($img_path.$info->mutation_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }

        if(!empty($info->dcr_file)){
           @unlink($img_path.$info->dcr_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }

        if(!empty($info->halafnama_file)){
           @unlink($img_path.$info->halafnama_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }
        if(!empty($info->aam_muktarnama_file)){
           @unlink($img_path.$info->aam_muktarnama_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }
        if(!empty($info->others_file)){
           @unlink($img_path.$info->others_file);
           // @unlink($img_path_thumbs.$info->image_file);
        }
        
        return TRUE;
    }*/

}
?>