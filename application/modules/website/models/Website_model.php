<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Website_model extends CI_Model {
	public function __construct() {

	}

	public function users() {
		$data = $this->db->get('users')->result_array();
		foreach ($data as $key => $val) {
			$id = $val['id'];

			$this->db->select('G.*');
			$this->db->from('users_groups UG');
			$this->db->where('UG.user_id', $id);
			$this->db->join('groups G', 'UG.group_id = G.id');
			$data[$key]['roles'] = $this->db->get()->result_array();
		}
		return $data;
	}

	public function getWhere( $table, $id = null, $field='id'){
		if($id){
			$this->db->where($field,$id);
		}
		$this->db->where('status','published');
		$this->db->order_by('published_at', 'DESC');
		$data = $this->db->get($table)->result_array();
		// print_r($data);
		// exit;
		return $data;

	}

}
?>