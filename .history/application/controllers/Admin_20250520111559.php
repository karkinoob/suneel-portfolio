<?php
class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('project_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data['projects'] = $this->project_model->get_all_projects();
        $data['title'] = 'Admin Dashboard';
        $this->load->view('admin/index', $data);
    }
    public function create()
    {
        $this->load->view('admin/create');
    }
    
}