<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Contact extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Contact_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
    }

    public function submit()
    {
        $this->form_validation->set_rules('name', 'Name', 'required|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('message', 'Message', 'required|min_length[5]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('pages/contact');
        } else {
            $name    = $this->input->post('name');
            $email   = $this->input->post('email');
            $message = $this->input->post('message');

            // Save to DB
            $this->Contact_model->save_contact([
                'name'    => $name,
                'email'   => $email,
                'message' => $message
            ]);

            // Load email library
            $this->load->library('email');

            // Email config (adjust to your host or Gmail)
            $config['protocol']  = 'smtp';
            $config['smtp_host'] = 'smtp.gmail.com';
            $config['smtp_port'] = 587;
            $config['smtp_user'] = 'karkisuneel20@gmail.com';      // replace
            $config['smtp_pass'] = 'your_app_password';        // replace
            $config['mailtype']  = 'html';
            $config['charset']   = 'utf-8';
            $config['newline']   = "\r\n";

            $this->email->initialize($config);

            // Build the email
            $this->email->from($email, $name);
            $this->email->to('yourdestination@example.com');   // where you want to receive
            $this->email->subject('New Contact Form Message');
            $this->email->message("
            <strong>Name:</strong> $name <br>
            <strong>Email:</strong> $email <br>
            <strong>Message:</strong><br> $message
        ");

            // Try sending
            if ($this->email->send()) {
                $this->session->set_flashdata('success', 'Message sent successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to send message.');
                log_message('error', $this->email->print_debugger());
            }

            return redirect(base_url('#contact'));
        }
    }
}
