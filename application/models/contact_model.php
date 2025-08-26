<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Contact_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function save_contact($data)
    {
        return $this->db->insert('contacts', $data); 
    }
}
