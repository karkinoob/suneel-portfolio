<?php
class Project_model extends CI_Model
{
    public function __construct()
    {
        parent:: __construct();
    }
    public function get_all_projects() 
    {
        $this->db->order created_at
    }
}