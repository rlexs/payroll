<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    public function login() {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('password');

            $this->db->where('username', $username)->where('active', 1);
            $user = $this->db->get('users')->row();

            if ($user && password_verify($password, $user->password)) {
                $this->session->set_userdata([
                    'user_id'   => $user->id,
                    'user_name' => $user->name,
                    'user_role' => $user->role,
                    'username'  => $user->username,
                ]);
                $this->db->where('id', $user->id)->update('users', ['last_login' => date('Y-m-d H:i:s')]);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('login');
            }
        }

        $this->load->view('auth/login', ['app_name' => $this->config->item('app_name')]);
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
