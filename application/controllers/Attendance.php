<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Attendance_model');
        $this->load->model('Employee_model');
        $this->load->model('Master_model');
        $this->load->library('upload');
    }

    public function index() {
        $data['title'] = 'Data Absensi';
        $month = $this->input->get('month') ?? date('m');
        $year  = $this->input->get('year') ?? date('Y');
        $emp_id = $this->input->get('employee_id');

        $data['month'] = $month;
        $data['year']  = $year;
        $data['employee_id'] = $emp_id;
        $data['employees'] = $this->Employee_model->get_all_active();
        $data['attendance'] = $this->Attendance_model->get_by_period($month, $year, $emp_id);
        $data['shifts'] = $this->Master_model->get_all('m_shift');
        $this->render('attendance/index', $data);
    }

    public function create() {
        $data['title'] = 'Input Absensi';
        $data['employees'] = $this->Employee_model->get_all_active();
        $data['shifts'] = $this->Master_model->get_all('m_shift');
        $this->render('attendance/form', $data);
    }

    public function store() {
        $emp_id = $this->input->post('employee_id');
        $date   = $this->input->post('attendance_date');
        $shift_id = $this->input->post('shift_id');
        $time_in  = $this->input->post('time_in');
        $time_out = $this->input->post('time_out');
        $status   = $this->input->post('status');

        // Calculate late/early
        $late_in = $early_out = $overtime = 0;
        if ($shift_id && $time_in && $time_out) {
            $shift = $this->db->where('id', $shift_id)->get('m_shift')->row();
            if ($shift) {
                $late_in   = $this->Attendance_model->calc_late($shift->time_in, $time_in);
                $early_out = $this->Attendance_model->calc_early_out($shift->time_out, $time_out);
                $overtime  = $this->Attendance_model->calc_overtime($shift->time_out, $time_out);
            }
        }

        $existing = $this->db->where(['employee_id' => $emp_id, 'attendance_date' => $date])->get('t_attendance')->row();

        $att_data = [
            'employee_id'     => $emp_id,
            'shift_id'        => $shift_id,
            'attendance_date' => $date,
            'time_in'         => $time_in ?: null,
            'time_out'        => $time_out ?: null,
            'late_in'         => $late_in,
            'early_out'       => $early_out,
            'overtime'        => $overtime,
            'status'          => $status,
            'note'            => $this->input->post('note', TRUE),
            'source'          => 'manual',
        ];

        if ($existing) {
            $this->db->where('id', $existing->id)->update('t_attendance', $att_data);
        } else {
            $this->db->insert('t_attendance', $att_data);
        }

        $this->session->set_flashdata('success', 'Data absensi berhasil disimpan!');
        redirect('attendance');
    }

    public function edit($id) {
        $data['title'] = 'Edit Absensi';
        $data['attendance'] = $this->Attendance_model->get_by_id($id);
        $data['employees']  = $this->Employee_model->get_all_active();
        $data['shifts']     = $this->Master_model->get_all('m_shift');
        if (!$data['attendance']) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan!');
            redirect('attendance');
        }
        $this->render('attendance/form', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id)->delete('t_attendance');
        $this->session->set_flashdata('success', 'Data absensi berhasil dihapus!');
        redirect('attendance');
    }

    // =============================================
    // BATCH INPUT - All employees for a date
    // =============================================
    public function batch() {
        $data['title'] = 'Input Absensi Massal';
        $date = $this->input->get('date') ?? date('Y-m-d');
        $data['date'] = $date;
        $data['shifts'] = $this->Master_model->get_all('m_shift');
        $data['employees_attendance'] = $this->Attendance_model->get_batch_data($date);
        $this->render('attendance/batch', $data);
    }

    public function batch_store() {
        $date = $this->input->post('att_date');
        $employees = $this->input->post('employees');

        $saved = 0;
        foreach ($employees as $emp_id => $att) {
            if (empty($att['status'])) continue;

            $shift_id = $att['shift_id'] ?? null;
            $time_in  = $att['time_in'] ?? null;
            $time_out = $att['time_out'] ?? null;

            $late_in = $early_out = $overtime = 0;
            if ($shift_id && $time_in && $time_out) {
                $shift = $this->db->where('id', $shift_id)->get('m_shift')->row();
                if ($shift) {
                    $late_in   = $this->Attendance_model->calc_late($shift->time_in, $time_in);
                    $early_out = $this->Attendance_model->calc_early_out($shift->time_out, $time_out);
                    $overtime  = $this->Attendance_model->calc_overtime($shift->time_out, $time_out);
                }
            }

            $att_data = [
                'employee_id'     => $emp_id,
                'shift_id'        => $shift_id ?: null,
                'attendance_date' => $date,
                'time_in'         => $time_in ?: null,
                'time_out'        => $time_out ?: null,
                'late_in'         => $late_in,
                'early_out'       => $early_out,
                'overtime'        => $overtime,
                'status'          => $att['status'],
                'note'            => $att['note'] ?? '',
                'source'          => 'manual',
            ];

            $existing = $this->db->where(['employee_id' => $emp_id, 'attendance_date' => $date])->get('t_attendance')->row();
            if ($existing) {
                $this->db->where('id', $existing->id)->update('t_attendance', $att_data);
            } else {
                $this->db->insert('t_attendance', $att_data);
            }
            $saved++;
        }

        $this->session->set_flashdata('success', "Berhasil menyimpan $saved data absensi!");
        redirect('attendance');
    }

    // =============================================
    // UPLOAD EXCEL
    // =============================================
    public function upload_form() {
        $data['title'] = 'Upload Absensi';
        $this->render('attendance/upload', $data);
    }

    public function upload_process() {
        $config['upload_path']   = FCPATH . 'uploads/temp/';
        $config['allowed_types'] = 'csv|xlsx|xls';
        $config['max_size']      = 5120;
        $config['file_name']     = 'attendance_' . time();

        @mkdir($config['upload_path'], 0777, TRUE);
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('file_upload')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('attendance/upload_form');
            return;
        }

        $file = $this->upload->data();
        $filepath = $config['upload_path'] . $file['file_name'];

        try {
            $result = $this->_process_attendance_csv($filepath);
            @unlink($filepath);
            $this->session->set_flashdata('success', "Import berhasil: {$result['success']} data. Gagal: {$result['failed']}");
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Error: ' . $e->getMessage());
        }

        redirect('attendance');
    }

    private function _process_attendance_csv($filepath) {
        $success = 0; $failed = 0;
        $handle = fopen($filepath, 'r');
        $header = fgetcsv($handle); // skip header

        while (($row = fgetcsv($handle)) !== FALSE) {
            if (count($row) < 4) { $failed++; continue; }
            try {
                // Expected: emp_code, date, time_in, time_out, status, note
                $emp = $this->db->where('code', trim($row[0]))->get('m_employee')->row();
                if (!$emp) { $failed++; continue; }

                $time_in  = !empty($row[2]) ? trim($row[2]) : null;
                $time_out = !empty($row[3]) ? trim($row[3]) : null;
                $status   = !empty($row[4]) ? trim($row[4]) : 'H';

                $att_data = [
                    'employee_id'     => $emp->id,
                    'attendance_date' => trim($row[1]),
                    'time_in'         => $time_in,
                    'time_out'        => $time_out,
                    'status'          => $status,
                    'note'            => $row[5] ?? '',
                    'source'          => 'upload',
                ];

                $existing = $this->db->where(['employee_id' => $emp->id, 'attendance_date' => trim($row[1])])->get('t_attendance')->row();
                if ($existing) {
                    $this->db->where('id', $existing->id)->update('t_attendance', $att_data);
                } else {
                    $this->db->insert('t_attendance', $att_data);
                }
                $success++;
            } catch (Exception $e) {
                $failed++;
            }
        }
        fclose($handle);
        return ['success' => $success, 'failed' => $failed];
    }

    public function download_template() {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="template_attendance.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['emp_code','attendance_date','time_in','time_out','status','note']);
        fputcsv($output, ['EMP001','2024-01-15','07:00','15:05','H','']);
        fputcsv($output, ['EMP002','2024-01-15','','','S','Sakit dengan surat dokter']);
        fclose($output);
        exit;
    }
}
