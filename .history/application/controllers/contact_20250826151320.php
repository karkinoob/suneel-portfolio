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

            // Gmail SMTP config
            $config = [
                'protocol'   => 'smtp',
                'smtp_host'  => 'smtp.gmail.com',
                'smtp_port'  => 587,
                'smtp_user'  => 'karkisuneel20@gmail.com',   // your Gmail
                'smtp_pass'  => 'YOUR_APP_PASSWORD',         // ⚠️ App password, not Gmail login
                'smtp_crypto'=> 'tls',
                'mailtype'   => 'html',
                'charset'    => 'utf-8',
                'newline'    => "\r\n",
                'wordwrap'   => TRUE
            ];

            $this->email->initialize($config);

            // Always use your Gmail as sender
            $this->email->from('karkisuneel20@gmail.com', 'Portfolio Contact Form');
            $this->email->to('karkisuneel20@gmail.com');   // destination email
            $this->email->reply_to($email, $name);         // user's email for reply
            $this->email->subject('New Contact Form Message');
            $this->email->message("
                <strong>Name:</strong> $name <br>
                <strong>Email:</strong> $email <br>
                <strong>Message:</strong><br> $message
            ");

            if ($this->email->send()) {
                $this->session->set_flashdata('success', 'Message sent successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to send message.');
                log_message('error', $this->email->print_debugger()); // check logs/application/logs
            }

            return redirect(base_url('#contact'));
        }
    }
}
