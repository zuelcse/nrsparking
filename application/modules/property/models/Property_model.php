<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Property_model extends MY_Model{
   public function __construct(){

   }

   public function get_property($limit = 1000, $offset = 0, $status = NULL, $div_id = NULL, $dis_id = NULL, $upa_id = NULL, $pdid = NULL) {
      
      $this->db->select('p.*, pr.project_name, prt.type_name, prs.status_name');
      // $this->db->select('e.*, e.name_bangla as emp_name, e.dob, e.mobile_no, e.emp_type, ed.desig_name, eg.grade_name');
      $this->db->from('property p');
      $this->db->join('project pr', 'pr.id = p.project_id', 'LEFT');
      $this->db->join('property_type prt', 'prt.id = p.property_type_id', 'LEFT');
      $this->db->join('property_status prs', 'prs.id = p.property_status_id', 'LEFT');
      
      if ($pdid != NULL) {
        $this->db->where_in('p.id', $pdid);
      }
      // $this->db->join('emp_grade eg', 'eg.id = e.grade_id', 'LEFT');
      // $this->db->join('offices o', 'o.id = e.office_id', 'LEFT');
      // $this->db->join('districts ds', 'ds.id = o.district_id', 'LEFT');
      // $this->db->join('upazilas up', 'up.id = e.upazila_id', 'LEFT');
      // $this->db->join('unions un', 'un.id = e.union_id', 'LEFT');
      if ($status != NULL) {
         $this->db->where('p.status', $status);
      }
      // if (!empty($div_id)) {
      //    $this->db->where_in('e.division_id', $div_id);
      // }
      // if (!empty($dis_id)) {
      //    $this->db->where('e.district_id', $dis_id);
      // }
      // if (!empty($upa_id)) {
      //    $this->db->where('e.upa_tha_id', $upa_id);
      // }
      $this->db->limit($limit);
      $this->db->offset($offset);
      $this->db->order_by('id', 'DESC');
      $query = $this->db->get()->result();
      // Search
      // if($this->input->get('region') != NULL){
      //     $this->db->where('u.sc_region_id', $this->input->get('region'));
      // }
      $result['rows'] = $query;
      // echo $this->db->last_query(); exit;

      // count query
      $this->db->select('COUNT(*) as count');
      $this->db->from('property');
      // $this->db->join('designations ed', 'ed.id = e.desig_id', 'LEFT');
      // $this->db->join('emp_grade eg', 'eg.id = e.grade_id', 'LEFT');
      // $this->db->join('offices o', 'o.id = e.office_id', 'LEFT');
      if (!empty($status)) {
         $this->db->where_in('status', $status);
      }
      // if (!empty($div_id)) {
      //    $this->db->where_in('e.division_id', $div_id);
      // }
      // if (!empty($dis_id)) {
      //    $this->db->where('e.district_id', $dis_id);
      // }
      // if (!empty($upa_id)) {
      //    $this->db->where('e.upa_tha_id', $upa_id);
      // }
      // if (!empty($uni_id)) {
      //    $this->db->where('e.union_id', $uni_id);
      // }

      $query = $this->db->get()->result();
      $tmp = $query;
      $result['num_rows'] = $tmp[0]->count;

      return $result;
   }

  public function get_info($id) {
        $this->db->select('p.*, pr.project_name, prt.type_name, prs.status_name, div.name_en, dis.name_en as dis_name_en, upa.name_en as upa_name_en, b.bank_name as original_bank_name, br.branch_name as original_branch_name, arc.archive_center_name as original_archive_name, r.rack_name as original_rack_name, sh.shelf_name as original_shelf_name, bx.box_name as original_box_name, cb.bank_name as copy_bank_name, cbr.branch_name as copy_branch_name, carc.archive_center_name as copy_archive_name, cr.rack_name as copy_rack_name, csh.shelf_name as copy_shelf_name, cbx.box_name as copy_box_name');
        // $this->db->select('e.*, e.name_bangla as emp_name, e.dob, e.mobile_no, e.emp_type, ed.desig_name, eg.grade_name');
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
        $this->db->join('archive_center arc', 'arc.id = p.original_archive_name', 'LEFT');
        $this->db->join('rack r', 'r.id = p.original_archive_rack_id', 'LEFT');
        $this->db->join('shelf sh', 'sh.id = p.original_archive_shelf_id', 'LEFT');
        $this->db->join('box bx', 'bx.id = p.original_archive_box_id', 'LEFT');

        // ========== Copy Document Location ==========
        $this->db->join('archive_center carc', 'carc.id = p.copy_archive_name', 'LEFT');
        $this->db->join('bank cb', 'cb.id = p.copy_bank_id', 'LEFT');
        $this->db->join('branch cbr', 'cbr.id = p.copy_bank_branch_id', 'LEFT');
        $this->db->join('rack cr', 'cr.id = p.copy_archive_rack_id', 'LEFT');
        $this->db->join('shelf csh', 'csh.id = p.copy_archive_shelf_id', 'LEFT');
        $this->db->join('box cbx', 'cbx.id = p.copy_archive_box_id', 'LEFT');
        $this->db->where('p.id', $id);

        $query['info'] = $this->db->get()->row();

        // Property Owner
         $this->db->select('po.*,u.first_name');
         $this->db->from('property_owner po');
         $this->db->join('users u', 'u.id = po.owner_id', 'LEFT');
         $this->db->where('po.property_id', $id);
         $query['owner'] = $this->db->get()->result();

         // Property Khatian Dag
         $this->db->select('*');
         $this->db->from('property_khatian_dag');
         $this->db->where('property_khatian_dag.property_id', $id);
         $query['property_khatian'] = $this->db->get()->result();

         // Property Khajna
         $this->db->select('*');
         $this->db->from('property_khajna');
         $this->db->where('property_khajna.property_id', $id);
         $query['property_khajna'] = $this->db->get()->result();
         // print_r($query['property_khajna']);exit();

        return $query;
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

    function delete($id) {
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
    }

}
?>