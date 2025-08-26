<?php
class Pages extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function view($page = 'home', $second) {
        echo $page;
        echo $second;


        if (!file_exists(APPPATH . 'views/pages/' . $page . '.php')) {
            show_404();
        }

        $data['title'] = ucfirst($page); // Capitalize title

        if ($page == 'projects') {
        $this->load->model('Project_model');
        $data['projects'] = $this->Project_model->get_all_projects();
    }


        $this->load->view('templates/header', $data);
        $this->load->view('pages/' . $page, $data);
        $this->load->view('templates/footer');
    }
}
