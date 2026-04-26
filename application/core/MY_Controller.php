<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $data = [];
    protected $current_user = null;

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->data['app_name'] = $this->config->item('app_name');
        $this->data['current_user'] = $this->current_user;
        $this->data['current_url'] = current_url();
    }

    protected function check_login() {
        if (!$this->session->userdata('user_id')) {
            if ($this->input->is_ajax_request()) {
                $this->output->set_status_header(401);
                $this->output->set_content_type('application/json');
                $this->output->set_output(json_encode(['status' => false, 'message' => 'Unauthorized']));
                $this->output->_display();
                exit;
            }
            redirect('login');
        }
        $this->current_user = (object)[
            'id'   => $this->session->userdata('user_id'),
            'name' => $this->session->userdata('user_name'),
            'role' => $this->session->userdata('user_role'),
        ];
    }

    protected function render($view, $data = []) {
        $data = array_merge($this->data, $data);
        $data['content'] = $this->load->view($view, $data, TRUE);
        $this->load->view('templates/main', $data);
    }

    protected function json($data, $status = 200) {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    protected function has_role($roles = []) {
        if (!is_array($roles)) $roles = [$roles];
        return in_array($this->current_user->role, $roles);
    }
}

class API_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_token();
    }

    protected function check_token() {
        $token = $this->input->get_request_header('X-API-Token') 
               ?? $this->input->get('token') 
               ?? $this->input->post('token');

        if (!$token) {
            $this->json(['status' => false, 'message' => 'API token required'], 401);
            exit;
        }

        $this->db->where('token', $token)->where('active', 1);
        $valid = $this->db->get('api_tokens')->row();

        if (!$valid) {
            $this->json(['status' => false, 'message' => 'Invalid API token'], 401);
            exit;
        }

        $this->db->where('id', $valid->id)->update('api_tokens', ['last_used' => date('Y-m-d H:i:s')]);
    }

    protected function json($data, $status = 200) {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
