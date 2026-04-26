<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payroll extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Payroll_model');
        $this->load->model('Employee_model');
        $this->load->model('Attendance_model');
    }

    public function index() {
        $data['title'] = 'Payroll';
        $month = $this->input->get('month') ?? date('m');
        $year  = $this->input->get('year') ?? date('Y');

        $data['month'] = $month;
        $data['year']  = $year;
        $data['payrolls'] = $this->Payroll_model->get_by_period($month, $year);
        $data['summary']  = $this->Payroll_model->get_period_summary($month, $year);
        $this->render('payroll/index', $data);
    }

    public function generate() {
        $month = $this->input->post('month') ?? date('m');
        $year  = $this->input->post('year') ?? date('Y');

        $employees = $this->Employee_model->get_all_active();
        $generated = 0;

        foreach ($employees as $emp) {
            $att_summary = $this->Attendance_model->get_summary_by_employee($emp->id, $month, $year);
            $grade = $this->db->where('id', $emp->grade_id)->get('m_grade')->row();

            if (!$grade) continue;

            // Working days in month
            $work_days = $this->_get_workdays($month, $year);

            $present  = $att_summary->hadir ?? 0;
            $absent   = $att_summary->alpha ?? 0;
            $sick     = $att_summary->sakit ?? 0;
            $leave    = $att_summary->izin  ?? 0;
            $late_min = $att_summary->total_late ?? 0;
            $ot_min   = $att_summary->total_overtime ?? 0;

            // Daily rate
            $daily_rate  = $grade->basic_salary / 26;
            $hourly_rate = $daily_rate / 8;

            // Calculations
            $basic_salary        = $grade->basic_salary;
            $meal_allowance      = $grade->meal_allowance * $present;
            $transport_allowance = $grade->transport_allowance * $present;
            $overtime_pay        = ($ot_min / 60) * $hourly_rate * 1.5;
            $late_deduction      = $late_min * ($this->config->item('late_deduction_per_minute') ?? 5000);
            $absent_deduction    = $absent * $daily_rate;

            $gross_salary = $basic_salary + $meal_allowance + $transport_allowance + $overtime_pay;

            $bpjs_tk  = $gross_salary * 0.02;
            $bpjs_kes = $gross_salary * 0.01;
            $tax      = ($gross_salary - $bpjs_tk - $bpjs_kes) * 0.05;

            $net_salary = $gross_salary - $late_deduction - $absent_deduction - $bpjs_tk - $bpjs_kes - $tax;

            $payroll_data = [
                'employee_id'        => $emp->id,
                'period_month'       => $month,
                'period_year'        => $year,
                'work_days'          => $work_days,
                'present_days'       => $present,
                'absent_days'        => $absent,
                'sick_days'          => $sick,
                'leave_days'         => $leave,
                'late_total'         => $late_min,
                'overtime_total'     => $ot_min,
                'basic_salary'       => $basic_salary,
                'meal_allowance'     => $meal_allowance,
                'transport_allowance'=> $transport_allowance,
                'overtime_pay'       => $overtime_pay,
                'late_deduction'     => $late_deduction,
                'absent_deduction'   => $absent_deduction,
                'bpjs_tk_deduction'  => $bpjs_tk,
                'bpjs_kes_deduction' => $bpjs_kes,
                'tax_deduction'      => $tax,
                'gross_salary'       => $gross_salary,
                'net_salary'         => max(0, $net_salary),
                'status'             => 'draft',
            ];

            $existing = $this->db->where(['employee_id' => $emp->id, 'period_month' => $month, 'period_year' => $year])->get('t_payroll')->row();
            if ($existing) {
                $this->db->where('id', $existing->id)->update('t_payroll', $payroll_data);
            } else {
                $this->db->insert('t_payroll', $payroll_data);
            }
            $generated++;
        }

        $this->session->set_flashdata('success', "Payroll berhasil digenerate untuk $generated karyawan!");
        redirect("payroll?month=$month&year=$year");
    }

    public function approve($id) {
        $this->db->where('id', $id)->update('t_payroll', ['status' => 'approved']);
        $this->session->set_flashdata('success', 'Payroll berhasil diapprove!');
        redirect('payroll');
    }

    public function approve_all() {
        $month = $this->input->post('month') ?? date('m');
        $year  = $this->input->post('year') ?? date('Y');
        $this->db->where(['period_month' => $month, 'period_year' => $year, 'status' => 'draft'])
                 ->update('t_payroll', ['status' => 'approved']);
        $this->session->set_flashdata('success', 'Semua payroll berhasil diapprove!');
        redirect("payroll?month=$month&year=$year");
    }

    public function slip($id) {
        $data['title'] = 'Slip Gaji';
        $data['payroll'] = $this->Payroll_model->get_detail($id);
        if (!$data['payroll']) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan!');
            redirect('payroll');
        }
        $this->render('payroll/slip', $data);
    }

    private function _get_workdays($month, $year) {
        $days = 0;
        $total = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        for ($d = 1; $d <= $total; $d++) {
            $dow = date('N', mktime(0, 0, 0, $month, $d, $year));
            if ($dow <= 5) $days++;
        }
        return $days;
    }
}
