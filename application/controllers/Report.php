<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Attendance_model');
        $this->load->model('Employee_model');
        $this->load->model('Payroll_model');
    }

    public function index() {
        $data['title'] = 'Laporan';
        $this->render('report/index', $data);
    }

    // =============================================
    // ATTENDANCE REPORT
    // =============================================
    public function attendance() {
        $data['title'] = 'Laporan Absensi';
        $data['employees'] = $this->Employee_model->get_all_active();
        $data['months'] = $this->_get_months();

        $month = $this->input->get('month') ?? date('m');
        $year  = $this->input->get('year') ?? date('Y');
        $emp_id = $this->input->get('employee_id');

        $data['month'] = $month;
        $data['year']  = $year;
        $data['employee_id'] = $emp_id;

        if ($emp_id) {
            // Per employee - detail report
            $data['report'] = $this->Attendance_model->get_detail_report($emp_id, $month, $year);
            $data['summary'] = $this->Attendance_model->get_summary_by_employee($emp_id, $month, $year);
            $data['view_type'] = 'employee';
        } else {
            // All employees summary
            $data['report'] = $this->Attendance_model->get_summary_all($month, $year);
            $data['view_type'] = 'all';
        }

        $this->render('report/attendance', $data);
    }

    public function download_attendance() {
        $month = $this->input->get('month') ?? date('m');
        $year  = $this->input->get('year') ?? date('Y');
        $emp_id = $this->input->get('employee_id');

        if ($emp_id) {
            $report = $this->Attendance_model->get_detail_report($emp_id, $month, $year);
            $emp = $this->Employee_model->get_by_id($emp_id);
            $filename = "absensi_{$emp->code}_{$year}{$month}.csv";

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Excel UTF-8

            fputcsv($output, ['LAPORAN ABSENSI - ' . $emp->name]);
            fputcsv($output, ['Periode: ' . date('F Y', mktime(0,0,0,$month,1,$year))]);
            fputcsv($output, []);
            fputcsv($output, ['Tanggal','Shift','Jam Masuk','Jam Keluar','Status','Terlambat (mnt)','Pulang Awal (mnt)','Overtime (mnt)','Keterangan']);

            foreach ($report as $row) {
                fputcsv($output, [
                    date('d/m/Y', strtotime($row->attendance_date)),
                    $row->shift_name ?? '-',
                    $row->time_in ?? '-',
                    $row->time_out ?? '-',
                    $this->_status_label($row->status),
                    $row->late_in,
                    $row->early_out,
                    $row->overtime,
                    $row->note,
                ]);
            }
            fclose($output);
        } else {
            $report = $this->Attendance_model->get_summary_all($month, $year);
            $filename = "rekap_absensi_{$year}{$month}.csv";

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($output, ['REKAP ABSENSI SELURUH KARYAWAN']);
            fputcsv($output, ['Periode: ' . date('F Y', mktime(0,0,0,$month,1,$year))]);
            fputcsv($output, []);
            fputcsv($output, ['No','NIK','Nama','Divisi/Jabatan','Lokasi','Hadir','Alpha','Sakit','Izin','Libur','Tot.Terlambat(mnt)','Tot.OT(mnt)']);

            $no = 1;
            foreach ($report as $row) {
                fputcsv($output, [
                    $no++,
                    $row->code,
                    $row->name,
                    $row->title_name ?? '-',
                    $row->location_name ?? '-',
                    $row->hadir,
                    $row->alpha,
                    $row->sakit,
                    $row->izin,
                    $row->libur,
                    $row->total_late,
                    $row->total_overtime,
                ]);
            }
            fclose($output);
        }
        exit;
    }

    // =============================================
    // PAYROLL REPORT
    // =============================================
    public function payroll() {
        $data['title'] = 'Laporan Payroll';
        $data['employees'] = $this->Employee_model->get_all_active();
        $data['months'] = $this->_get_months();

        $month = $this->input->get('month') ?? date('m');
        $year  = $this->input->get('year') ?? date('Y');
        $emp_id = $this->input->get('employee_id');

        $data['month'] = $month;
        $data['year']  = $year;
        $data['employee_id'] = $emp_id;
        $data['payrolls'] = $this->Payroll_model->get_by_period($month, $year, $emp_id);

        $this->render('report/payroll', $data);
    }

    public function download_payroll() {
        $month = $this->input->get('month') ?? date('m');
        $year  = $this->input->get('year') ?? date('Y');

        $payrolls = $this->Payroll_model->get_by_period($month, $year);
        $filename = "payroll_{$year}{$month}.csv";

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, ['LAPORAN PAYROLL - ' . date('F Y', mktime(0,0,0,$month,1,$year))]);
        fputcsv($output, []);
        fputcsv($output, ['No','NIK','Nama','Grade','Hari Kerja','Hadir','Alpha','Gaji Pokok','Makan','Transport','Lembur','Pot.Telat','Pot.Alpha','BPJSTK','BPJSKES','Pajak','Gaji Bersih','Status']);

        $no = 1;
        foreach ($payrolls as $row) {
            fputcsv($output, [
                $no++,
                $row->code,
                $row->name,
                $row->grade_name ?? '-',
                $row->work_days,
                $row->present_days,
                $row->absent_days,
                number_format($row->basic_salary, 0, ',', '.'),
                number_format($row->meal_allowance, 0, ',', '.'),
                number_format($row->transport_allowance, 0, ',', '.'),
                number_format($row->overtime_pay, 0, ',', '.'),
                number_format($row->late_deduction, 0, ',', '.'),
                number_format($row->absent_deduction, 0, ',', '.'),
                number_format($row->bpjs_tk_deduction, 0, ',', '.'),
                number_format($row->bpjs_kes_deduction, 0, ',', '.'),
                number_format($row->tax_deduction, 0, ',', '.'),
                number_format($row->net_salary, 0, ',', '.'),
                strtoupper($row->status),
            ]);
        }
        fclose($output);
        exit;
    }

    // =============================================
    // HELPER
    // =============================================
    private function _get_months() {
        return [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April',   '05' => 'Mei',       '06' => 'Juni',
            '07' => 'Juli',    '08' => 'Agustus',   '09' => 'September',
            '10' => 'Oktober', '11' => 'November',  '12' => 'Desember',
        ];
    }

    private function _status_label($status) {
        $labels = ['H' => 'Hadir', 'A' => 'Alpha', 'S' => 'Sakit', 'I' => 'Izin', 'L' => 'Libur Nasional', 'OFF' => 'Day Off'];
        return $labels[$status] ?? $status;
    }
}
