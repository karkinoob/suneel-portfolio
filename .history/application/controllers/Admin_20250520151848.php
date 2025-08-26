<?php
class Admin extends CI_Controller {
    public function __construct() {
        parent:: __construct();
        $this->load->model('Project_model');
    }
    public function dashboard() {
        $data['title'] = 'Admin DashBoard';
        $data['projects'] = $this->Project_model->get_all_projects();
        $this->load->view('admin/dashboard', $data);
    }

    public function addView() {
                $this->load->view('admin/add', $data);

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
            move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $_FILES['image']['name']);

            $this->Project_model->add_project($project);
            redirect('admin/dashboard');
        }
        $this->load->view('admin/add', $data);
    }
    public function edit ($id) {
        $data['title'] = 'Edit Project';
        if ($_POST) {
            $updated = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'link' => $this->input->post('link')
            ];
            if(!empty($_FILES['image'] ['name'])) {
                $updated['image'] = $_FILES['image'] ['name'];
                move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $_FILES['image']['name']);
            }
            $this->Project_model->update_project($id, $updated);
            redirect('admin/dashboard');           
        }
        $this->load->view('admin/edit',$data);
    }
        public function delete($id) {
        $this->Project_model->delete_project($id);
        redirect('admin/dashboard');
    }
}
        
