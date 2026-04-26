<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance_model extends CI_Model {

    public function get_by_period($month, $year, $emp_id = null) {
        $this->db->select('a.*, e.code, e.name as employee_name, s.name as shift_name, s.time_in as shift_time_in, s.time_out as shift_time_out')
                 ->from('t_attendance a')
                 ->join('m_employee e', 'e.id = a.employee_id')
                 ->join('m_shift s', 's.id = a.shift_id', 'left')
                 ->where('MONTH(a.attendance_date)', $month)
                 ->where('YEAR(a.attendance_date)', $year);

        if ($emp_id) $this->db->where('a.employee_id', $emp_id);

        return $this->db->order_by('a.attendance_date', 'DESC')->order_by('e.name', 'ASC')->get()->result();
    }

    public function get_by_id($id) {
        return $this->db
            ->select('a.*, e.code, e.name as employee_name, s.name as shift_name')
            ->from('t_attendance a')
            ->join('m_employee e', 'e.id = a.employee_id')
            ->join('m_shift s', 's.id = a.shift_id', 'left')
            ->where('a.id', $id)
            ->get()->row();
    }

    public function get_batch_data($date) {
        // Get all active employees with their attendance for the date
        return $this->db
            ->select('e.id as employee_id, e.code, e.name, t.name as title_name, a.id as att_id, a.shift_id, a.time_in, a.time_out, a.status, a.note, a.late_in, a.early_out, a.overtime')
            ->from('m_employee e')
            ->join('m_title t', 't.id = e.title_id', 'left')
            ->join('t_attendance a', "a.employee_id = e.id AND a.attendance_date = '$date'", 'left')
            ->where('e.active', 1)
            ->order_by('e.name', 'ASC')
            ->get()->result();
    }

    public function get_recent($limit = 10) {
        return $this->db
            ->select('a.*, e.code, e.name as employee_name, s.name as shift_name')
            ->from('t_attendance a')
            ->join('m_employee e', 'e.id = a.employee_id')
            ->join('m_shift s', 's.id = a.shift_id', 'left')
            ->order_by('a.attendance_date', 'DESC')
            ->order_by('a.created_at', 'DESC')
            ->limit($limit)
            ->get()->result();
    }

    public function count_today_present() {
        return $this->db->where('attendance_date', date('Y-m-d'))->where('status', 'H')->count_all_results('t_attendance');
    }

    public function count_today_absent() {
        return $this->db->where('attendance_date', date('Y-m-d'))->where('status', 'A')->count_all_results('t_attendance');
    }

    public function count_today_late() {
        return $this->db->where('attendance_date', date('Y-m-d'))->where('late_in >', 0)->count_all_results('t_attendance');
    }

    public function get_weekly_summary() {
        $result = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $hadir = $this->db->where('attendance_date', $date)->where('status', 'H')->count_all_results('t_attendance');
            $alpha = $this->db->where('attendance_date', $date)->where('status', 'A')->count_all_results('t_attendance');
            $result[] = [
                'date'  => $date,
                'label' => date('d/m', strtotime($date)),
                'hadir' => $hadir,
                'alpha' => $alpha,
            ];
        }
        return $result;
    }

    public function get_summary_by_employee($emp_id, $month, $year) {
        return $this->db->query(
            "SELECT
                SUM(CASE WHEN status = 'H' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as alpha,
                SUM(CASE WHEN status = 'S' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN status = 'I' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN status = 'L' THEN 1 ELSE 0 END) as libur,
                SUM(late_in) as total_late,
                SUM(overtime) as total_overtime
            FROM t_attendance
            WHERE employee_id = ? AND MONTH(attendance_date) = ? AND YEAR(attendance_date) = ?",
            [$emp_id, $month, $year]
        )->row();
    }

    public function get_summary_all($month, $year) {
        return $this->db->query(
            "SELECT e.id, e.code, e.name, t.name as title_name, wl.name as location_name,
                SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) as alpha,
                SUM(CASE WHEN a.status = 'S' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN a.status = 'I' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN a.status = 'L' THEN 1 ELSE 0 END) as libur,
                SUM(COALESCE(a.late_in, 0)) as total_late,
                SUM(COALESCE(a.overtime, 0)) as total_overtime
            FROM m_employee e
            LEFT JOIN t_attendance a ON a.employee_id = e.id AND MONTH(a.attendance_date) = ? AND YEAR(a.attendance_date) = ?
            LEFT JOIN m_title t ON t.id = e.title_id
            LEFT JOIN m_work_location wl ON wl.id = e.work_location_id
            WHERE e.active = 1
            GROUP BY e.id
            ORDER BY e.name ASC",
            [$month, $year]
        )->result();
    }

    public function get_detail_report($emp_id, $month, $year) {
        return $this->db
            ->select('a.*, s.name as shift_name, s.time_in as shift_time_in, s.time_out as shift_time_out')
            ->from('t_attendance a')
            ->join('m_shift s', 's.id = a.shift_id', 'left')
            ->where('a.employee_id', $emp_id)
            ->where('MONTH(a.attendance_date)', $month)
            ->where('YEAR(a.attendance_date)', $year)
            ->order_by('a.attendance_date', 'ASC')
            ->get()->result();
    }

    // =============================================
    // CALCULATION HELPERS
    // =============================================

    public function calc_late($shift_in, $actual_in) {
        if (!$actual_in) return 0;
        $si = strtotime($shift_in);
        $ai = strtotime($actual_in);
        $diff = ($ai - $si) / 60;
        return $diff > 0 ? (int)$diff : 0;
    }

    public function calc_early_out($shift_out, $actual_out) {
        if (!$actual_out) return 0;
        $so = strtotime($shift_out);
        $ao = strtotime($actual_out);
        $diff = ($so - $ao) / 60;
        return $diff > 0 ? (int)$diff : 0;
    }

    public function calc_overtime($shift_out, $actual_out) {
        if (!$actual_out) return 0;
        $so = strtotime($shift_out);
        $ao = strtotime($actual_out);
        $diff = ($ao - $so) / 60;
        return $diff > 30 ? (int)$diff : 0; // min 30 min for overtime
    }

    public function get_shift_for_employee($emp_id) {
        // Determine shift based on group_shift
        return $this->db->select('s.*')
            ->from('m_shift s')
            ->join('m_employee e', "e.group_shift IN (1,2,3,4)", 'left')
            ->where('e.id', $emp_id)
            ->limit(1)
            ->get()->row();
    }
}
