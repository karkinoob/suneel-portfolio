<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Portfolio extends CI_Controller 
{
    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $data['title'] = 'Portfolio';
        $this->load->view('templates/header', $data);
        $this->load->view('portfolio', $data);
        $this->load->view('templates/footer');
        $this->load->view('templates/navbar');
        $this->load->view('pages/myprojects');
        $this->load->view('pages/about');
        $this->load->view('pages/contact');
    }

    public function conatct () {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->input->post('username');
            $email = $this->input->post('email');
            $text = $this->input->post('text');
            $
        }
    }
}
