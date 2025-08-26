<?php
class Project_model extends CI_Model
{
    public function __construct()
    {
        parent:: __construct();
    }
    public function get_all_projects()
    {
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project($id)
    {
        $query = $this->db->get_where('projects', array('id' => $id));
        return $query->row();
    }
    public function create_project($data)
    {
        return $this->db->insert('projects', $data);
    }
    public function update_project($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('projects', $data);
    }
    public function delete_project($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('projects');
    }
    public function get_project_by_slug($slug)
    {
        $query = $this->db->get_where('projects', array('slug' => $slug));
        return $query->row();
    }
    public function get_project_by_category($category)
    {
        $this->db->where('category', $category);
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project_by_date($date)
    {
        $this->db->where('date', $date);
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project_by_status($status)
    {
        $this->db->where('status', $status);
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project_by_user($user_id)
    {
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project_by_tag($tag)
    {
        $this->db->like('tags', $tag);
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project_by_search($search)
    {
        $this->db->like('title', $search);
        $this->db->or_like('description', $search);
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project_by_order($order)
    {
        $this->db->order_by('date', $order);
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project_by_limit($limit, $offset)
    {
        $this->db->limit($limit, $offset);
        $query = $this->db->get('projects');
        return $query->result();
    }
    public function get_project_by_pagination($limit, $offset)
    {
        $this->db->limit($limit, $offset);
        $query = $this->db->get('projects');
        return $query->result();
    }
    
}