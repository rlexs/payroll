<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_model extends CI_Model {

    public function get_all($table) {
        return $this->db->order_by('id', 'ASC')->get($table)->result();
    }

    public function get_by_id($table, $id) {
        return $this->db->where('id', $id)->get($table)->row();
    }

    public function insert($table, $data) {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }

    public function update($table, $id, $data) {
        return $this->db->where('id', $id)->update($table, $data);
    }

    public function delete($table, $id) {
        return $this->db->where('id', $id)->delete($table);
    }
}
