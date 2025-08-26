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
}
