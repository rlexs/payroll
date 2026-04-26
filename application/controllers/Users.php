<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->current_user->role !== 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('dashboard');
        }
    }

    public function index() {
        $data['title'] = 'Manajemen Pengguna';
        $data['users'] = $this->db->get('users')->result();
        $this->render('users/index', $data);
    }

    public function store() {
        $username = $this->input->post('username', TRUE);
        $name     = $this->input->post('name', TRUE);
        $email    = $this->input->post('email', TRUE);
        $role     = $this->input->post('role');
        $password = $this->input->post('password');

        $existing = $this->db->where('username', $username)->get('users')->row();
        if ($existing) {
            $this->session->set_flashdata('error', 'Username sudah digunakan!');
            redirect('users');
            return;
        }

        $this->db->insert('users', [
            'username' => $username,
            'name'     => $name,
            'email'    => $email,
            'role'     => $role,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'active'   => 1,
        ]);

        $this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan!');
        redirect('users');
    }

    public function delete($id) {
        if ($id == $this->current_user->id) {
            $this->session->set_flashdata('error', 'Tidak bisa menghapus akun sendiri!');
        } else {
            $this->db->where('id', $id)->delete('users');
            $this->session->set_flashdata('success', 'Pengguna berhasil dihapus!');
        }
        redirect('users');
    }

    public function toggle($id) {
        $user = $this->db->where('id', $id)->get('users')->row();
        if ($user) {
            $this->db->where('id', $id)->update('users', ['active' => !$user->active]);
            $this->session->set_flashdata('success', 'Status pengguna berhasil diubah!');
        }
        redirect('users');
    }

    public function reset_password($id) {
        $newpass = $this->input->post('new_password');
        if ($newpass) {
            $this->db->where('id', $id)->update('users', ['password' => password_hash($newpass, PASSWORD_BCRYPT)]);
            $this->session->set_flashdata('success', 'Password berhasil direset!');
        }
        redirect('users');
    }

    public function api_tokens() {
        $data['title'] = 'API Tokens';
        $data['tokens'] = $this->db->get('api_tokens')->result();
        $this->render('users/api_tokens', $data);
    }

    public function token_create() {
        $name = $this->input->post('name', TRUE);
        $token = bin2hex(random_bytes(24));
        $this->db->insert('api_tokens', ['token' => $token, 'name' => $name, 'active' => 1]);
        $this->session->set_flashdata('success', "Token berhasil dibuat: $token");
        redirect('users/api_tokens');
    }

    public function token_delete($id) {
        $this->db->where('id', $id)->delete('api_tokens');
        $this->session->set_flashdata('success', 'Token berhasil dihapus!');
        redirect('users/api_tokens');
    }
}
