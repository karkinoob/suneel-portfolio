<?php
class Project_model extends CI_Model
{
    public function __construct()
    {
        parent:: __construct();
    }
    public function get_all_projects() 
    {
        $this->db->orderby('created_at','desc');
        $query = $this->db->get('projects');
        retutn $query->result();
    }
    // public function get_all_projects() {
    //     return $this->db->order_by('created_at', 'DESC')->get('projects')->result();
    // }

    public function get_project($id) 
    {
        $this->db->where('id', $id);
        $query = $this->db->get('projects');
        return $query->row();
    }

    //         public function get_project($id) {
    //     return $this->db->get_where('projects', ['id' => $id])->row();
    // }
    public function add_project ($data)
    {
        return $this->db->insert('projects', $data);
    }
    public function update_project ($id, $data)
    {
        return $this->db->where('id', $id)->update('projects', $data);
    }
    public function delete_project($id) 
    {
        return $this->db->delete('projects', $id);
    }
    
        public function delete_project($id) {
        return $this->db->where('id', $id)->delete('projects');
    }
}