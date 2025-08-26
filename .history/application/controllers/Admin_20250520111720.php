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
    public function store()
    {
        $data = array(
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'category' => $this->input->post('category'),
            'date' => $this->input->post('date'),
            'status' => $this->input->post('status'),
            'user_id' => $this->session->userdata('user_id')
        );

        if ($this->project_model->create_project($data)) {
            redirect('admin');
        } else {
            show_error('Error creating project');
        }
    }
    public function edit($id)
    {
        $data['project'] = $this->project_model->get_project($id);
        if (empty($data['project'])) {
            show_404();
        }
        $this->load->view('admin/edit', $data);
    }
    public function update($id)
    {
        $data = array(
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'category' => $this->input->post('category'),
            'date' => $this->input->post('date'),
            'status' => $this->input->post('status')
        );

        if ($this->project_model->update_project($id, $data)) {
            redirect('admin');
        } else {
            show_error('Error updating project');
        }
    }
    public function delete($id)
    {
        if ($this->project_model->delete_project($id)) {
            redirect('admin');
        } else {
            show_error('Error deleting project');
        }
    }
    public function view($slug)
    {
        $data['project'] = $this->project_model->get_project_by_slug($slug);
        if (empty($data['project'])) {
            show_404();
        }
        $this->load->view('admin/view', $data);
    }
    public function category($category)
    {
        $data['projects'] = $this->project_model->get_project_by_category($category);
        if (empty($data['projects'])) {
            show_404();
        }
        $this->load->view('admin/category', $data);
    }
    public function date($date)
    {
        $data['projects'] = $this->project_model->get_project_by_date($date);
        if (empty($data['projects'])) {
            show_404();
        }
        $this->load->view('admin/date', $data);
    }
    public function status($status)
    {
        $data['projects'] = $this->project_model->get_project_by_status($status);
        if (empty($data['projects'])) {
            show_404();
        }
        $this->load->view('admin/status', $data);
    }
    public function user($user_id)
    {
        $data['projects'] = $this->project_model->get_project_by_user($user_id);
        if (empty($data['projects'])) {
            show_404();
        }
        $this->load->view('admin/user', $data);
    }
    public function tag($tag)
    {
        $data['projects'] = $this->project_model->get_project_by_tag($tag);
        if (empty($data['projects'])) {
            show_404();
        }
        $this->load->view('admin/tag', $data);
    }
    public function search()
    {
        $query = $this->input->get('query');
        $data['projects'] = $this->project_model->search_projects($query);
        if (empty($data['projects'])) {
            show_404();
        }
        $this->load->view('admin/search', $data);
    }
    public function logout()
    {
        $this->session->unset_userdata('user_id');
        redirect('login');
    }
    public function login()
    {
        $this->load->view('admin/login');
    }
    public function authenticate()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Authenticate user
        $user = $this->project_model->authenticate($username, $password);
        if ($user) {
            $this->session->set_userdata('user_id', $user->id);
            redirect('admin');
        } else {
            show_error('Invalid username or password');
        }
    }
    public function register()
    {
        $this->load->view('admin/register');
    }
    public function create_user()
    {
        $data = array(
            'username' => $this->input->post('username'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'email' => $this->input->post('email')
        );
        if ($this->project_model->create_user($data)) {
            redirect('admin');
        } else {
            show_error('Error creating user');
        }
    }
}