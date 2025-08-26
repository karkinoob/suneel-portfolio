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
        $data['success'] = $this->session->flashdata('success');
        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar');
        $this->load->view('portfolio', $data);
        $this->load->view('pages/myprojects');
        $this->load->view('pages/about');
        $this->load->view('pages/contact', $data);
        $this->load->view('templates/footer');
    }
}
