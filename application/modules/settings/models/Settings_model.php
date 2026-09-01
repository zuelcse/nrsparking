<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Settings_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_upazila_thana($limit = 1000, $offset = 0, $division=NULL, $district=NULL) {
        // result query
        $this->db->select('ut.id,  ut.name_en, ut.name_bd,  ut.dglr_code, ut.upazila_bbs_code,  dv.name_bn as division_name, ds.name_bn as district_name');
        $this->db->from('upazilas ut');
        $this->db->join('divisions dv', 'dv.id=ut.division_id');
        $this->db->join('districts ds', 'ds.id=ut.district_id');
        if($this->input->get('division') != NULL){
            $this->db->where('ut.division_id', $this->input->get('division'));     
        }
        if($this->input->get('district') != NULL){
            $this->db->where('ut.district_id', $this->input->get('district'));     
        }
        $this->db->limit($limit);
        $this->db->offset($offset);        
        $this->db->order_by('ut.id', 'DESC');

        $result['rows'] = $this->db->get()->result();

        // count query
        $q = $this->db->select('COUNT(*) as count');
        if($this->input->get('division') != NULL){
            $this->db->where('division_id', $this->input->get('division'));     
        }
        if($this->input->get('district') != NULL){
            $this->db->where('district_id', $this->input->get('district'));     
        }
        $this->db->from('upazilas');
        
        $tmp = $this->db->get()->result();
        $result['num_rows'] = $tmp[0]->count;

        return $result;

    }

    
    public function get_union_data() {
        // result query
        $this->db->select('*');
        $this->db->from('unions');
        $query = $this->db->get()->result();
    
        return $query;
    }

    public function get_union($limit = 1000, $offset = 0, $upazilas=NULL) {
        // result query
        $this->db->select('uni.id,  uni.upazila_id, uni.name_bd, uni.name_en, ut.name_bd as upazila_name');
        $this->db->from('unions uni');
        $this->db->join('upazilas ut', 'ut.id=uni.upazila_id');
        if($this->input->get('upazilas') != NULL){
            if(count($this->input->get('upazilas')) ==1){
                $upazila_id = str_pad($this->input->get('upazilas'), 2, '0', STR_PAD_LEFT);

            }else{
                $upazila_id = $this->input->get('upazilas');
            }
            $this->db->where('uni.upazila_id', $upazila_id);     
        }
        if(!empty($upazilas)){
           $this->db->where('uni.upazila_id', $upazilas);  
        }
        $this->db->limit($limit);
        $this->db->offset($offset);        
        $this->db->order_by('uni.id', 'ASC');

        $result['rows'] = $this->db->get()->result();

        // count query 
        $q = $this->db->select('COUNT(*) as count');
        if($this->input->get('upazilas') != NULL){
            if(count($this->input->get('upazilas')) ==1){
                $upazila_id = str_pad($this->input->get('upazilas'), 2, '0', STR_PAD_LEFT);

            }else{
                $upazila_id = $this->input->get('upazilas');
            }
            $this->db->where('id', $upazila_id);     
        }
        if(!empty($upazilas)){
           $this->db->where('upazila_id', $upazilas);  
        }
        $this->db->from('unions');
        
        $tmp = $this->db->get()->result();
        $result['num_rows'] = $tmp[0]->count;

        return $result;

    }
    public function get_offices($limit = 1000, $offset = 0) {
        // result query

       $this->db->select('of.id,of.office_name_eng, of.office_name_bng, dv.name_bn as division_name, di.name_bn as district_name, up.name_bd as upazila_name, un.name_bd as union_name');
        $this->db->from('offices of');
        $this->db->join('divisions dv', 'dv.id=of.division_id', 'LEFT');
        $this->db->join('districts di', 'di.id=of.district_id', 'LEFT');
        $this->db->join('upazilas up', 'up.id=of.upazila_id', 'LEFT');
        $this->db->join('unions un', 'un.id=of.union_id', 'LEFT');
        if(!empty($this->input->get('division'))){
            $this->db->where('of.division_id', $this->input->get('division'));     
        }
        if(!empty($this->input->get('district'))){
            $this->db->where('of.district_id', $this->input->get('district'));     
        }
        if(!empty($this->input->get('upazila'))){
            $this->db->where('of.upazila_id', $this->input->get('upazila'));     
        }
        if(!empty($this->input->get('union'))){
            $this->db->where('of.union_id', $this->input->get('union'));     
        }
        $this->db->limit($limit);
        $this->db->offset($offset);        
        $this->db->order_by('of.id', 'DESC');

        $result['rows'] = $this->db->get()->result();

        // count query
        $q = $this->db->select('COUNT(*) as count');
        $this->db->from('offices of');
        $this->db->join('divisions dv', 'dv.id=of.division_id', 'LEFT');
        $this->db->join('districts di', 'di.id=of.district_id', 'LEFT');
        $this->db->join('upazilas up', 'up.id=of.upazila_id', 'LEFT');
        $this->db->join('unions un', 'un.id=of.union_id', 'LEFT');
        if(!empty($this->input->get('division'))){
            $this->db->where('of.division_id', $this->input->get('division'));     
        }
        if(!empty($this->input->get('district'))){
            $this->db->where('of.district_id', $this->input->get('district'));     
        }
        if(!empty($this->input->get('upazila'))){
            $this->db->where('of.upazila_id', $this->input->get('upazila'));     
        }
        if(!empty($this->input->get('union'))){
            $this->db->where('of.union_id', $this->input->get('union'));     
        }
        $tmp = $this->db->get()->result();
        $result['num_rows'] = $tmp[0]->count;

        return $result;
    }

    public function get_district($limit = 1000, $offset = 0, $division=NULL) {
        // result query
       $this->db->select('di.id,  di.name_en as district_name_en, di.name_bn as district_name_bn, di.district_bbs_code, di.dglr_code, dv.name_en as division_name_en,  dv.name_bn as division_name_bn');
        $this->db->from('districts di');
        $this->db->join('divisions dv', 'dv.id=di.division_id');
        if($this->input->get('division') != NULL){
            $this->db->where('di.division_id', $this->input->get('division'));     
        }
        $this->db->limit($limit);
        $this->db->offset($offset);        
        $this->db->order_by('di.id', 'DESC');

        $result['rows'] = $this->db->get()->result();

        // count query
        $q = $this->db->select('COUNT(*) as count');
        if($this->input->get('division') != NULL){
            $this->db->where('division_id', $this->input->get('division'));     
        }
        $this->db->from('districts');
        
        $tmp = $this->db->get()->result();
        $result['num_rows'] = $tmp[0]->count;

        return $result;

    }

    public function get_division($id = NULL) {
        // result query
        $this->db->select('id, name_bn, name_en');
        $this->db->from('divisions');
        return $this->db->get()->result_array();
    }

     public function get_budget_sub_head() {
        // result query
        $this->db->select('sh.*, bh.code as head_code, ot.code as office_code');
        $this->db->from('budget_sub_heads sh');
        $this->db->join('budget_heads bh', 'bh.id=sh.budget_head_id', 'LEFT');
        $this->db->join('budget_office_types ot', 'ot.id=sh.budget_office_type_id', 'LEFT');
        $result = $this->db->get()->result();
        return $result;
    }

    public function get_info($table,$id) {
        $query = $this->db->from($table)
                        ->where('id', $id)
                        ->get()->row();
        return $query;
    }

    public function get_data($table,$id) {
        $query = $this->db->from($table)
                        ->where('office_id', $id)
                        ->get()->result();
        return $query;
    }

    function delete($id) {
       
        $info = $this->get_info($id);

        // if(file_exists($img_path.$info->image_file)){
        //    @unlink($img_path.$info->image_file);
        //    @unlink($img_path_thumbs.$info->image_file);
        // }

        $this->db->where('id', $id);
        $this->db->delete('');
        
        return TRUE;
    }    

    public function get_exemplification($limit = 1000, $offset = 0, $division=NULL) {
        // result query
       $this->db->select('exmp.id,  exmp.name_bn as name_bn, exmp.name_en as name_en, exmp.status');
        $this->db->from('exemplifications exmp');
       
        $this->db->limit($limit);
        $this->db->offset($offset);        
        $this->db->order_by('exmp.id', 'DESC');

        $result['rows'] = $this->db->get()->result();

        // count query
        $q = $this->db->select('COUNT(*) as count');
       
        $tmp = $this->db->get()->result();
        $result['num_rows'] = $tmp[0]->count;

        return $result;

    }

    public function get_designation($limit = 1000, $offset = 0) {
       
        // result query
        $this->db->select('id, office_id,  name_en, name_bn, description, status');
        $this->db->from('designations');

        $this->db->limit($limit);
        $this->db->offset($offset);        
        $this->db->order_by('id', 'DESC');

        $result['rows'] = $this->db->get()->result();

        // count query
        $q = $this->db->select('COUNT(*) as count');
   
        $this->db->from('designations');
        
        $tmp = $this->db->get()->result();
        $result['num_rows'] = $tmp[0]->count;

        return $result;

    }

    function delete_office($table, $id) {

        $this->db->where('id', $id);
        $this->db->delete($table);

        $info = $this->get_data('users',$id);

        foreach ($info as $data) {
            $this->db->where('user_id', $data->id);
            $this->db->delete('users_groups');
        }

        $this->db->where('office_id', $id);
        $this->db->delete('users');

        $this->db->where('office_id', $id);
        $this->db->delete('employee_info');

        return TRUE;
    }

    public function check_letter($table,$id) {
        $query = $this->db->from($table)
                        ->where('office_id', $id)
                        ->get()->num_rows();
        if($query==0){
            return true;
        }else{
            return false;
        }
    }

    
    public function get_info_division($id) {
        $query = $this->db->from('divisions')->where('id', $id)->get()->row();
        return $query;
    }

    public function get_info_police_stations($id) {
        $query = $this->db->from('police_stations')->where('id', $id)->get()->row();
        return $query;
    }
    public function get_info_sub_register_office($id) {
        $query = $this->db->from('sub_register_office')->where('id', $id)->get()->row();
        return $query;
    }

    public function get_info_mouza($id) {
        $query = $this->db->from('mouza')->where('id', $id)->get()->row();
        return $query;
    }

    // public function get_info_property_type($id) {
    //     $query = $this->db->from('property_type')->where('id', $id)->get()->row();
    //     return $query;
    // }

    public function get_info_property_status($id) {
        $query = $this->db->from('property_status')->where('id', $id)->get()->row();
        return $query;
    }

    public function get_division_delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('divisions');
        return TRUE;
    }

    public function get_police_stations_delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('police_stations');
        return TRUE;
    }

    public function get_sub_register_office_delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('sub_register_office');
        return TRUE;
    }

    public function get_mouza_delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('mouza');
        return TRUE;
    }

    public function get_property_type_delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('property_type');
        return TRUE;
    }

    public function get_property_status_delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('property_status');
        return TRUE;
    }

    public function get_district_list() {
        $this->db->select('ds.*, dv.name_bn as div_name_bn, dv.name_en as div_name_en');
        $this->db->from('districts ds');
        $this->db->join('divisions dv', 'dv.id = ds.division_id');   
        $query = $this->db->get()->result();
        // echo $this->db->last_query(); exit;     

        return $query;
    }

    public function get_upa_tha_list($limit=1000, $offset=0) {
      $this->db->select('up.*, ds.name_bn as dis_name_bn, ds.name_en as dis_name_en, dv.name_bn as div_name_bn, dv.name_en as div_name_en');
      $this->db->from('upazilas up');
      $this->db->join('districts ds', 'ds.id = up.district_id');
      $this->db->join('divisions dv', 'dv.id = ds.division_id');   
      $this->db->limit($limit);
      $this->db->offset($offset);
      $this->db->order_by('up.id', 'DESC');
      $query = $this->db->get()->result();
      // echo $this->db->last_query(); exit;
      $result['rows'] = $query;

      // count query
      $this->db->select('COUNT(*) as count');
      $this->db->from('upazilas');  
      $query2 = $this->db->get()->result();      
      $tmp = $query2;
      $result['num_rows'] = $tmp[0]->count;

      return $result;

    }

    public function get_sub_register_office() {
        $this->db->select('sro.*, ds.name_bn as dis_name_bn, ds.name_en as dis_name_en, dv.name_bn as div_name_bn, dv.name_en as div_name_en, up.name_en as upa_name_en');
        $this->db->from('sub_register_office sro');
        $this->db->join('districts ds', 'ds.id = sro.per_district_id');
        $this->db->join('divisions dv', 'dv.id = sro.per_division_id');   
        $this->db->join('upazilas up', 'up.id = sro.per_upa_tha_id');   
        $this->db->order_by('sro.id', 'DESC');

        //$this->db->join('divisions dv', 'dv.id = ds.division_id');   
        $query = $this->db->get()->result();
        // echo $this->db->last_query(); exit;     

        return $query;
    }

    public function get_mouza() {
        $this->db->select('mou.*, ds.name_bn as dis_name_bn, ds.name_en as dis_name_en, dv.name_bn as div_name_bn, dv.name_en as div_name_en, up.name_en as upa_name_en');
        $this->db->from('mouza mou');
        $this->db->join('districts ds', 'ds.id = mou.per_district_id');
        $this->db->join('divisions dv', 'dv.id = mou.per_division_id');   
        $this->db->join('upazilas up', 'up.id = mou.per_upa_tha_id');   
        $this->db->order_by('mou.id', 'DESC');

        //$this->db->join('divisions dv', 'dv.id = ds.division_id');   
        $query = $this->db->get()->result();
        // echo $this->db->last_query(); exit;     

        return $query;
    }

    public function getBySlug($slug){
        return $this->db->where('slug', $slug)->get('blogs')->row();
    }

}
