<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends API_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Employee_model');
        $this->load->model('Attendance_model');
    }

    // =============================================
    // EMPLOYEE API
    // =============================================

    // GET/POST /api/employee
    public function employee() {
        $method = $this->input->method(TRUE);

        switch ($method) {
            case 'GET':
                $this->_get_employees();
                break;
            case 'POST':
                $this->_create_employee();
                break;
            default:
                $this->json(['status' => false, 'message' => 'Method not allowed'], 405);
        }
    }

    // GET /api/employee/{id} or PUT/DELETE
    public function employee_detail($id = null) {
        if (!$id) { $this->json(['status' => false, 'message' => 'ID required'], 400); return; }
        $method = $this->input->method(TRUE);

        switch ($method) {
            case 'GET':
                $emp = $this->Employee_model->get_by_id($id);
                if (!$emp) { $this->json(['status' => false, 'message' => 'Not found'], 404); return; }
                $emp->address = $this->db->where('employee_id', $id)->get('m_address')->row();
                $this->json(['status' => true, 'data' => $emp]);
                break;

            case 'PUT':
                $raw = json_decode($this->input->raw_input_stream, TRUE) ?? [];
                if (empty($raw)) { $this->json(['status' => false, 'message' => 'No data'], 400); return; }
                $allowed = ['name','phone1','phone2','email','active','grade_id','title_id','work_location_id','vendor_id','group_shift'];
                $update = array_intersect_key($raw, array_flip($allowed));
                $this->db->where('id', $id)->update('m_employee', $update);
                $this->json(['status' => true, 'message' => 'Employee updated']);
                break;

            case 'DELETE':
                $this->db->where('id', $id)->delete('m_employee');
                $this->json(['status' => true, 'message' => 'Employee deleted']);
                break;

            default:
                $this->json(['status' => false, 'message' => 'Method not allowed'], 405);
        }
    }

    private function _get_employees() {
        $limit  = (int)($this->input->get('limit') ?? 50);
        $offset = (int)($this->input->get('offset') ?? 0);
        $search = $this->input->get('search');
        $active = $this->input->get('active');

        $this->db->select('e.*, g.name as gender_name, r.name as religion_name, gr.name as grade_name, t.name as title_name, wl.name as location_name, v.name as vendor_name, gs.name as group_shift_name')
                 ->from('m_employee e')
                 ->join('m_gender g', 'g.id = e.gender_id', 'left')
                 ->join('m_religion r', 'r.id = e.religion_id', 'left')
                 ->join('m_grade gr', 'gr.id = e.grade_id', 'left')
                 ->join('m_title t', 't.id = e.title_id', 'left')
                 ->join('m_work_location wl', 'wl.id = e.work_location_id', 'left')
                 ->join('m_vendor v', 'v.id = e.vendor_id', 'left')
                 ->join('m_group_shift gs', 'gs.id = e.group_shift', 'left');

        if ($search) {
            $this->db->group_start()
                     ->like('e.name', $search)
                     ->or_like('e.code', $search)
                     ->or_like('e.email', $search)
                     ->group_end();
        }

        if ($active !== null) {
            $this->db->where('e.active', (int)$active);
        }

        $total = $this->db->count_all_results('m_employee e', FALSE);
        $employees = $this->db->limit($limit, $offset)->get()->result();

        $this->json([
            'status' => true,
            'total'  => $total,
            'limit'  => $limit,
            'offset' => $offset,
            'data'   => $employees,
        ]);
    }

    private function _create_employee() {
        $raw = json_decode($this->input->raw_input_stream, TRUE) ?? [];
        $post = !empty($raw) ? $raw : $this->input->post();

        $required = ['code', 'name'];
        foreach ($required as $field) {
            if (empty($post[$field])) {
                $this->json(['status' => false, 'message' => "Field '$field' is required"], 422);
                return;
            }
        }

        // Check duplicate code
        $existing = $this->db->where('code', $post['code'])->get('m_employee')->row();
        if ($existing) {
            $this->json(['status' => false, 'message' => 'Employee code already exists'], 409);
            return;
        }

        $allowed = ['code','name','gender_id','birth_date','place_of_birth','religion_id','ktp',
                    'join_date','grade_id','title_id','work_location_id','bpjs_tk','bpjs_kes',
                    'phone1','phone2','email','vendor_id','group_shift','active'];

        $data = array_intersect_key($post, array_flip($allowed));
        $data['active'] = $data['active'] ?? 1;

        $this->db->insert('m_employee', $data);
        $emp_id = $this->db->insert_id();

        // Insert address if provided
        if (!empty($post['address'])) {
            $addr = $post['address'];
            $this->db->insert('m_address', [
                'employee_id' => $emp_id,
                'address1'    => $addr['address1'] ?? '',
                'address2'    => $addr['address2'] ?? '',
                'city'        => $addr['city'] ?? '',
                'province'    => $addr['province'] ?? '',
                'postal_code' => $addr['postal_code'] ?? '',
            ]);
        }

        $this->json(['status' => true, 'message' => 'Employee created', 'id' => $emp_id], 201);
    }

    // Batch import employees
    public function employee_batch() {
        if ($this->input->method(TRUE) !== 'POST') {
            $this->json(['status' => false, 'message' => 'Method not allowed'], 405);
            return;
        }

        $raw = json_decode($this->input->raw_input_stream, TRUE);
        if (empty($raw) || !isset($raw['employees'])) {
            $this->json(['status' => false, 'message' => 'employees array required'], 422);
            return;
        }

        $success = $failed = 0;
        $errors = [];

        foreach ($raw['employees'] as $i => $emp) {
            try {
                if (empty($emp['code']) || empty($emp['name'])) {
                    $failed++;
                    $errors[] = "Row $i: code and name required";
                    continue;
                }

                $existing = $this->db->where('code', $emp['code'])->get('m_employee')->row();
                $data = array_intersect_key($emp, array_flip(['code','name','gender_id','birth_date','place_of_birth',
                        'religion_id','ktp','join_date','grade_id','title_id','work_location_id',
                        'bpjs_tk','bpjs_kes','phone1','phone2','email','vendor_id','group_shift','active']));
                $data['active'] = $data['active'] ?? 1;

                if ($existing) {
                    $this->db->where('id', $existing->id)->update('m_employee', $data);
                } else {
                    $this->db->insert('m_employee', $data);
                }
                $success++;
            } catch (Exception $e) {
                $failed++;
                $errors[] = "Row $i: " . $e->getMessage();
            }
        }

        $this->json(['status' => true, 'success' => $success, 'failed' => $failed, 'errors' => $errors]);
    }

    // =============================================
    // ATTENDANCE API
    // =============================================

    // GET /api/attendance or POST
    public function attendance() {
        $method = $this->input->method(TRUE);
        switch ($method) {
            case 'GET':
                $this->_get_attendance();
                break;
            case 'POST':
                $this->_create_attendance();
                break;
            default:
                $this->json(['status' => false, 'message' => 'Method not allowed'], 405);
        }
    }

    private function _get_attendance() {
        $month  = $this->input->get('month') ?? date('m');
        $year   = $this->input->get('year') ?? date('Y');
        $emp_id = $this->input->get('employee_id');
        $date   = $this->input->get('date');

        $this->db->select('a.*, e.code, e.name as employee_name, s.name as shift_name')
                 ->from('t_attendance a')
                 ->join('m_employee e', 'e.id = a.employee_id', 'left')
                 ->join('m_shift s', 's.id = a.shift_id', 'left');

        if ($date) {
            $this->db->where('a.attendance_date', $date);
        } else {
            $this->db->where('MONTH(a.attendance_date)', $month)
                     ->where('YEAR(a.attendance_date)', $year);
        }

        if ($emp_id) $this->db->where('a.employee_id', $emp_id);

        $data = $this->db->order_by('a.attendance_date', 'DESC')->get()->result();
        $this->json(['status' => true, 'total' => count($data), 'data' => $data]);
    }

    private function _create_attendance() {
        $raw  = json_decode($this->input->raw_input_stream, TRUE) ?? [];
        $post = !empty($raw) ? $raw : $this->input->post();

        // Support single or batch
        $records = isset($post['attendance']) ? $post['attendance'] : [$post];

        $success = $failed = 0;

        foreach ($records as $rec) {
            try {
                if (empty($rec['employee_id']) && !empty($rec['emp_code'])) {
                    $emp = $this->db->where('code', $rec['emp_code'])->get('m_employee')->row();
                    if (!$emp) { $failed++; continue; }
                    $rec['employee_id'] = $emp->id;
                }

                if (empty($rec['employee_id']) || empty($rec['attendance_date'])) {
                    $failed++; continue;
                }

                $late_in = $early_out = $overtime = 0;
                if (!empty($rec['shift_id']) && !empty($rec['time_in']) && !empty($rec['time_out'])) {
                    $shift = $this->db->where('id', $rec['shift_id'])->get('m_shift')->row();
                    if ($shift) {
                        $late_in   = $this->Attendance_model->calc_late($shift->time_in, $rec['time_in']);
                        $early_out = $this->Attendance_model->calc_early_out($shift->time_out, $rec['time_out']);
                        $overtime  = $this->Attendance_model->calc_overtime($shift->time_out, $rec['time_out']);
                    }
                }

                $att_data = [
                    'employee_id'     => $rec['employee_id'],
                    'shift_id'        => $rec['shift_id'] ?? null,
                    'attendance_date' => $rec['attendance_date'],
                    'time_in'         => $rec['time_in'] ?? null,
                    'time_out'        => $rec['time_out'] ?? null,
                    'late_in'         => $late_in,
                    'early_out'       => $early_out,
                    'overtime'        => $overtime,
                    'status'          => $rec['status'] ?? 'H',
                    'note'            => $rec['note'] ?? '',
                    'source'          => 'api',
                ];

                $existing = $this->db->where(['employee_id' => $rec['employee_id'], 'attendance_date' => $rec['attendance_date']])->get('t_attendance')->row();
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

        $this->json([
            'status'  => true,
            'message' => "Processed: $success success, $failed failed",
            'success' => $success,
            'failed'  => $failed,
        ], 201);
    }

    // Clock in/out endpoint for device integration
    public function clock() {
        if ($this->input->method(TRUE) !== 'POST') {
            $this->json(['status' => false, 'message' => 'POST only'], 405);
            return;
        }

        $raw  = json_decode($this->input->raw_input_stream, TRUE) ?? [];
        $post = !empty($raw) ? $raw : $this->input->post();

        $emp_code = $post['emp_code'] ?? null;
        $type     = $post['type'] ?? null; // 'in' or 'out'
        $datetime = $post['datetime'] ?? date('Y-m-d H:i:s');

        if (!$emp_code || !in_array($type, ['in', 'out'])) {
            $this->json(['status' => false, 'message' => 'emp_code and type (in/out) required'], 422);
            return;
        }

        $emp = $this->db->where('code', $emp_code)->where('active', 1)->get('m_employee')->row();
        if (!$emp) {
            $this->json(['status' => false, 'message' => 'Employee not found'], 404);
            return;
        }

        $date = date('Y-m-d', strtotime($datetime));
        $time = date('H:i:s', strtotime($datetime));

        $existing = $this->db->where(['employee_id' => $emp->id, 'attendance_date' => $date])->get('t_attendance')->row();

        if ($type === 'in') {
            if ($existing) {
                if (empty($existing->time_in)) {
                    $this->db->where('id', $existing->id)->update('t_attendance', ['time_in' => $time, 'source' => 'api']);
                }
            } else {
                $this->db->insert('t_attendance', [
                    'employee_id'     => $emp->id,
                    'attendance_date' => $date,
                    'time_in'         => $time,
                    'status'          => 'H',
                    'source'          => 'api',
                ]);
            }
            $this->json(['status' => true, 'message' => 'Clock in recorded', 'employee' => $emp->name, 'time' => $time]);
        } else {
            // clock out
            if ($existing) {
                $update = ['time_out' => $time];
                if ($existing->shift_id) {
                    $shift = $this->db->where('id', $existing->shift_id)->get('m_shift')->row();
                    if ($shift) {
                        $update['overtime']   = $this->Attendance_model->calc_overtime($shift->time_out, $time);
                        $update['early_out']  = $this->Attendance_model->calc_early_out($shift->time_out, $time);
                    }
                }
                $this->db->where('id', $existing->id)->update('t_attendance', $update);
            } else {
                $this->db->insert('t_attendance', [
                    'employee_id'     => $emp->id,
                    'attendance_date' => $date,
                    'time_out'        => $time,
                    'status'          => 'H',
                    'source'          => 'api',
                ]);
            }
            $this->json(['status' => true, 'message' => 'Clock out recorded', 'employee' => $emp->name, 'time' => $time]);
        }
    }
}
