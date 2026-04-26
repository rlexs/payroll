<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payroll_model extends CI_Model {

    public function get_by_period($month, $year, $emp_id = null) {
        $this->db->select('p.*, e.code, e.name, gr.name as grade_name, t.name as title_name, wl.name as location_name')
                 ->from('t_payroll p')
                 ->join('m_employee e', 'e.id = p.employee_id')
                 ->join('m_grade gr', 'gr.id = e.grade_id', 'left')
                 ->join('m_title t', 't.id = e.title_id', 'left')
                 ->join('m_work_location wl', 'wl.id = e.work_location_id', 'left')
                 ->where('p.period_month', $month)
                 ->where('p.period_year', $year);

        if ($emp_id) $this->db->where('p.employee_id', $emp_id);

        return $this->db->order_by('e.name', 'ASC')->get()->result();
    }

    public function get_detail($id) {
        return $this->db->select('p.*, e.code, e.name, e.bpjs_tk, e.bpjs_kes, e.phone1, e.email, gr.name as grade_name, t.name as title_name, wl.name as location_name, v.name as vendor_name')
                        ->from('t_payroll p')
                        ->join('m_employee e', 'e.id = p.employee_id')
                        ->join('m_grade gr', 'gr.id = e.grade_id', 'left')
                        ->join('m_title t', 't.id = e.title_id', 'left')
                        ->join('m_work_location wl', 'wl.id = e.work_location_id', 'left')
                        ->join('m_vendor v', 'v.id = e.vendor_id', 'left')
                        ->where('p.id', $id)
                        ->get()->row();
    }

    public function get_period_summary($month, $year) {
        return $this->db->query(
            "SELECT COUNT(*) as total_emp,
                SUM(gross_salary) as total_gross,
                SUM(net_salary) as total_net,
                SUM(bpjs_tk_deduction) as total_bpjs_tk,
                SUM(bpjs_kes_deduction) as total_bpjs_kes,
                SUM(tax_deduction) as total_tax,
                SUM(overtime_pay) as total_overtime,
                SUM(absent_deduction) as total_absent_ded,
                SUM(late_deduction) as total_late_ded
            FROM t_payroll
            WHERE period_month = ? AND period_year = ?",
            [$month, $year]
        )->row();
    }
}
