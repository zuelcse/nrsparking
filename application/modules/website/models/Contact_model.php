<?php defined('BASEPATH') or exit('No direct script access allowed');

class Contact_model extends CI_Model
{
    public function insert_message(array $data)
    {
        $ok = $this->db->insert('contact_messages', $data);
        if (!$ok) return false;
        return $this->db->insert_id();
    }
}
