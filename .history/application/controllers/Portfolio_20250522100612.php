<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Portfolio extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Project_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }
    public function index()
    {
        $data['title'] = 'Portfolio';
        $data['projects'] = $this->Project_model->get_all_projects();
        $this->load->view('templates/header', $data);
        $this->load->view('portfolio/index', $data);
        $this->load->view('templates/footer');
    }
}
