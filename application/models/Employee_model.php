<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_model extends CI_Model {

    public function get_all_with_relation() {
        return $this->db
            ->select('e.*, g.name as gender_name, r.name as religion_name, gr.name as grade_name, t.name as title_name, wl.name as location_name, v.name as vendor_name, gs.name as group_shift_name')
            ->from('m_employee e')
            ->join('m_gender g', 'g.id = e.gender_id', 'left')
            ->join('m_religion r', 'r.id = e.religion_id', 'left')
            ->join('m_grade gr', 'gr.id = e.grade_id', 'left')
            ->join('m_title t', 't.id = e.title_id', 'left')
            ->join('m_work_location wl', 'wl.id = e.work_location_id', 'left')
            ->join('m_vendor v', 'v.id = e.vendor_id', 'left')
            ->join('m_group_shift gs', 'gs.id = e.group_shift', 'left')
            ->order_by('e.code', 'ASC')
            ->get()->result();
    }

    public function get_all_active() {
        return $this->db
            ->select('e.*, t.name as title_name, wl.name as location_name, gr.name as grade_name')
            ->from('m_employee e')
            ->join('m_title t', 't.id = e.title_id', 'left')
            ->join('m_work_location wl', 'wl.id = e.work_location_id', 'left')
            ->join('m_grade gr', 'gr.id = e.grade_id', 'left')
            ->where('e.active', 1)
            ->order_by('e.name', 'ASC')
            ->get()->result();
    }

    public function get_by_id($id) {
        return $this->db
            ->select('e.*, g.name as gender_name, r.name as religion_name, gr.name as grade_name, t.name as title_name, wl.name as location_name, v.name as vendor_name, gs.name as group_shift_name, gr.basic_salary, gr.meal_allowance, gr.transport_allowance')
            ->from('m_employee e')
            ->join('m_gender g', 'g.id = e.gender_id', 'left')
            ->join('m_religion r', 'r.id = e.religion_id', 'left')
            ->join('m_grade gr', 'gr.id = e.grade_id', 'left')
            ->join('m_title t', 't.id = e.title_id', 'left')
            ->join('m_work_location wl', 'wl.id = e.work_location_id', 'left')
            ->join('m_vendor v', 'v.id = e.vendor_id', 'left')
            ->join('m_group_shift gs', 'gs.id = e.group_shift', 'left')
            ->where('e.id', $id)
            ->get()->row();
    }

    public function insert($data) {
        $this->db->insert('m_employee', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('m_employee', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('m_employee');
    }

    public function count_active() {
        return $this->db->where('active', 1)->count_all_results('m_employee');
    }

    public function count_by_location() {
        return $this->db
            ->select('wl.name as location, COUNT(e.id) as total')
            ->from('m_employee e')
            ->join('m_work_location wl', 'wl.id = e.work_location_id', 'left')
            ->where('e.active', 1)
            ->group_by('e.work_location_id')
            ->get()->result();
    }

    public function generate_code() {
        $last = $this->db->select('code')->order_by('id', 'DESC')->limit(1)->get('m_employee')->row();
        if (!$last) return 'EMP001';
        $num = (int)substr($last->code, 3) + 1;
        return 'EMP' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
