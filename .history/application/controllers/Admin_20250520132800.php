<?php
class Admin extends CI_Controller {
    public function __construct() {
        parent:: __construct();
        $this->load->model('project_model');
    }
    public function dashboard() {
        $data['title'] = 'Admin DashBoard';
        $data['projects'] = $this->project_model->get_all_projects();
        $this->load->view('admin/dashboard', $data);
    }
    public function add () {
        $data['title'] = 'Add Project';
        if ($_POST) {
            $project = [
                'title' => $this->input->post('title'),
                'description'  => $this->input->post('description'),
                'link' => $this->input->post('link'),
                'image' => $_FILES['image'] ['name']
            ];
            
        }
    }
}
        
