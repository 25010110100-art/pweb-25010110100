<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('UserModel');
    }

    public function index()
    {
        // Kalau sudah login, langsung arahkan ke halaman kategori (L3)
        if ($this->session->userdata('user_id')) {
            redirect('kategori');
        }

        $this->load->view('auth/login');
    }

    public function proses()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        val_message_id();
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('auth');
        }

        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password');

        $user = $this->UserModel->get_by_email($email);

        if ($user && password_verify($password, $user->user_password)) {
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata(array(
                'user_id'   => $user->user_id,
                'user_name' => $user->user_name,
            ));
            redirect('kategori');
        }

        $this->session->set_flashdata('error', 'Email atau password salah.');
        redirect('auth');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}