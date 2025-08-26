<?php
class Pages extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function view($page = 'home')
    {
        echo $page;


        if (!file_exists(APPPATH . 'views/pages/' . $page . '.php')) {
            show_404();
        }

        $data['title'] = ucfirst($page);

        if ($page == 'projects') {
            $this->load->model('Project_model');
            $data['projects'] = $this->Project_model->get_all_projects();
        }
        $data['success'] = $this->session->flashdata('success');
        $this->load->view('pages/contact', $data);



        $this->load->view('templates/header', $data);
        $this->load->view('pages/' . $page, $data);
        $this->load->view('templates/footer');
    }
}
