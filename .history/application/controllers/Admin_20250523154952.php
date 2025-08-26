<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Project_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            if ($username === 'admin' && $password === 'admin123') {
                $this->session->set_userdata('admin_logged_in', true);
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid username & password');
                redirect('admin/login');
            }
        }
        $this->load->view('admin/login');
    }

    public function logout()
    {
        $this->session->unset_userdata('admin_logged_in');
        redirect('admin/login');
    }
    public function dashboard()
    {
        $this->_check_login();
        $data['title'] = 'Admin DashBoard';
        $data['projects'] = $this->Project_model->get_all_projects();
        
        $this->load->view('admin/dashboard', $data);
    }

    public function add()
    {
        $this->_check_login();
        $this->load->view('templates/header', []);

        $this->load->view('admin/add', []);
        $this->load->view('templates/footer',);
    }

    public function storeProject()
    {
        //validation
        $data['title'] = 'Add Project';
        $project = [
            'title' => $this->input->post('title'),
            'description'  => $this->input->post('description'),
            'link' => $this->input->post('link'),
            // 'image' => $_FILES['image'] ['name']
        ];
        // move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $_FILES['image']['name']);
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $project['image'] = $uploadData['file_name'];
            } else {
                echo $this->upload->display_errors();
                return;
            }
        }

        $this->Project_model->add_project($project);
        redirect('admin/add');
        exit;
    }
    public function edit($id)
    {
        $this->_check_login();
        $data['title'] = 'Edit Project';
        if ($_POST) {
            $updated = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'link' => $this->input->post('link')
            ];
            if (!empty($_FILES['image']['name'])) {
                $updated['image'] = $_FILES['image']['name'];
                move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $_FILES['image']['name']);
            }
            $this->Project_model->update_project($id, $updated);
            redirect('admin/dashboard');
        }
        $data['projects'] = $this->Project_model->get_project($id);
        $this->load->view('admin/edit', $data);
    }
    public function delete($id)
    {
        $this->_check_login();
        $this->Project_model->delete_project($id);
        redirect('admin/dashboard');
    }
    public function _check_login()
    {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }


    public function add_project() {
    $this->load->helper('form');
    $this->load->library('form_validation');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/add_project');
    } else {
        $data = array(
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'image' => $this->input->post('image'), // Or handle file upload
            'link' => $this->input->post('link')
        );
        $this->Project_model->insert_project($data);
        redirect('admin/projects');
    }
}

public function list_projects() {
    $data['projects'] = $this->Project_model->get_all_projects();
    $this->load->view('admin/projects_list', $data);
}

    
}
