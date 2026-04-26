<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Employee_model');
        $this->load->model('Master_model');
        $this->load->library('upload');
        $this->load->library('excel', null, 'excel');
    }

    public function index() {
        $data['title'] = 'Data Karyawan';
        $data['employees'] = $this->Employee_model->get_all_with_relation();
        $this->render('employee/index', $data);
    }

    public function create() {
        $data['title'] = 'Tambah Karyawan';
        $data['masters'] = $this->_get_masters();
        $this->render('employee/form', $data);
    }

    public function store() {
        $rules = $this->_validation_rules();
        $this->form_validation->set_rules($rules);

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('employee/create');
            return;
        }

        $photo = $this->_upload_photo();

        $data = [
            'code'             => $this->input->post('code', TRUE),
            'name'             => $this->input->post('name', TRUE),
            'gender_id'        => $this->input->post('gender_id'),
            'birth_date'       => $this->input->post('birth_date'),
            'place_of_birth'   => $this->input->post('place_of_birth', TRUE),
            'religion_id'      => $this->input->post('religion_id'),
            'ktp'              => $this->input->post('ktp', TRUE),
            'join_date'        => $this->input->post('join_date'),
            'grade_id'         => $this->input->post('grade_id'),
            'title_id'         => $this->input->post('title_id'),
            'work_location_id' => $this->input->post('work_location_id'),
            'bpjs_tk'          => $this->input->post('bpjs_tk', TRUE),
            'bpjs_kes'         => $this->input->post('bpjs_kes', TRUE),
            'phone1'           => $this->input->post('phone1', TRUE),
            'phone2'           => $this->input->post('phone2', TRUE),
            'email'            => $this->input->post('email', TRUE),
            'vendor_id'        => $this->input->post('vendor_id'),
            'group_shift'      => $this->input->post('group_shift'),
            'active'           => $this->input->post('active') ?? 1,
        ];

        if ($photo) $data['photo'] = $photo;

        $emp_id = $this->Employee_model->insert($data);

        if ($emp_id) {
            // Save address
            $address = [
                'employee_id' => $emp_id,
                'address1'    => $this->input->post('address1', TRUE),
                'address2'    => $this->input->post('address2', TRUE),
                'city'        => $this->input->post('city', TRUE),
                'province'    => $this->input->post('province', TRUE),
                'postal_code' => $this->input->post('postal_code', TRUE),
            ];
            $this->db->insert('m_address', $address);

            $this->session->set_flashdata('success', 'Karyawan berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data karyawan!');
        }
        redirect('employee');
    }

    public function edit($id) {
        $data['title'] = 'Edit Karyawan';
        $data['employee'] = $this->Employee_model->get_by_id($id);
        $data['address'] = $this->db->where('employee_id', $id)->get('m_address')->row();
        $data['masters'] = $this->_get_masters();

        if (!$data['employee']) {
            $this->session->set_flashdata('error', 'Karyawan tidak ditemukan!');
            redirect('employee');
        }
        $this->render('employee/form', $data);
    }

    public function update($id) {
        $rules = $this->_validation_rules($id);
        $this->form_validation->set_rules($rules);

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('employee/edit/' . $id);
            return;
        }

        $photo = $this->_upload_photo();

        $data = [
            'code'             => $this->input->post('code', TRUE),
            'name'             => $this->input->post('name', TRUE),
            'gender_id'        => $this->input->post('gender_id'),
            'birth_date'       => $this->input->post('birth_date'),
            'place_of_birth'   => $this->input->post('place_of_birth', TRUE),
            'religion_id'      => $this->input->post('religion_id'),
            'ktp'              => $this->input->post('ktp', TRUE),
            'join_date'        => $this->input->post('join_date'),
            'grade_id'         => $this->input->post('grade_id'),
            'title_id'         => $this->input->post('title_id'),
            'work_location_id' => $this->input->post('work_location_id'),
            'bpjs_tk'          => $this->input->post('bpjs_tk', TRUE),
            'bpjs_kes'         => $this->input->post('bpjs_kes', TRUE),
            'phone1'           => $this->input->post('phone1', TRUE),
            'phone2'           => $this->input->post('phone2', TRUE),
            'email'            => $this->input->post('email', TRUE),
            'vendor_id'        => $this->input->post('vendor_id'),
            'group_shift'      => $this->input->post('group_shift'),
            'active'           => $this->input->post('active') ?? 1,
        ];

        if ($photo) $data['photo'] = $photo;

        $this->Employee_model->update($id, $data);

        // Update address
        $address_check = $this->db->where('employee_id', $id)->get('m_address')->row();
        $address = [
            'address1'    => $this->input->post('address1', TRUE),
            'address2'    => $this->input->post('address2', TRUE),
            'city'        => $this->input->post('city', TRUE),
            'province'    => $this->input->post('province', TRUE),
            'postal_code' => $this->input->post('postal_code', TRUE),
        ];

        if ($address_check) {
            $this->db->where('employee_id', $id)->update('m_address', $address);
        } else {
            $address['employee_id'] = $id;
            $this->db->insert('m_address', $address);
        }

        $this->session->set_flashdata('success', 'Data karyawan berhasil diperbarui!');
        redirect('employee');
    }

    public function delete($id) {
        $employee = $this->Employee_model->get_by_id($id);
        if ($employee) {
            $this->Employee_model->delete($id);
            $this->session->set_flashdata('success', 'Karyawan berhasil dihapus!');
        }
        redirect('employee');
    }

    public function toggle_active($id) {
        $employee = $this->Employee_model->get_by_id($id);
        if ($employee) {
            $this->db->where('id', $id)->update('m_employee', ['active' => !$employee->active]);
            $this->session->set_flashdata('success', 'Status karyawan berhasil diubah!');
        }
        redirect('employee');
    }

    // =============================================
    // UPLOAD EXCEL
    // =============================================
    public function upload_form() {
        $data['title'] = 'Upload Data Karyawan';
        $this->render('employee/upload', $data);
    }

    public function upload_process() {
        $config['upload_path']   = FCPATH . 'uploads/temp/';
        $config['allowed_types'] = 'xlsx|xls|csv';
        $config['max_size']      = 5120;
        $config['file_name']     = 'employee_' . time();

        @mkdir($config['upload_path'], 0777, TRUE);

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('file_upload')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('employee/upload_form');
            return;
        }

        $file = $this->upload->data();
        $filepath = $config['upload_path'] . $file['file_name'];

        try {
            $result = $this->_process_excel_employee($filepath);
            @unlink($filepath);
            $this->session->set_flashdata('success', "Berhasil import {$result['success']} data. Gagal: {$result['failed']}");
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Error: ' . $e->getMessage());
        }

        redirect('employee');
    }

    private function _process_excel_employee($filepath) {
        // Using simple CSV parsing for demo (in production use PhpSpreadsheet)
        $success = 0; $failed = 0;

        if (pathinfo($filepath, PATHINFO_EXTENSION) === 'csv') {
            $handle = fopen($filepath, 'r');
            $header = fgetcsv($handle); // skip header
            while (($row = fgetcsv($handle)) !== FALSE) {
                if (count($row) < 5) { $failed++; continue; }
                try {
                    $data = [
                        'code'      => trim($row[0]),
                        'name'      => trim($row[1]),
                        'join_date' => trim($row[2]),
                        'phone1'    => trim($row[3]),
                        'email'     => trim($row[4]),
                        'active'    => 1,
                    ];
                    $existing = $this->db->where('code', $data['code'])->get('m_employee')->row();
                    if ($existing) {
                        $this->db->where('id', $existing->id)->update('m_employee', $data);
                    } else {
                        $this->db->insert('m_employee', $data);
                    }
                    $success++;
                } catch (Exception $e) {
                    $failed++;
                }
            }
            fclose($handle);
        }

        return ['success' => $success, 'failed' => $failed];
    }

    public function download_template() {
        $headers = ['code','name','gender_id','birth_date','place_of_birth','religion_id','ktp',
                    'join_date','grade_id','title_id','work_location_id','bpjs_tk','bpjs_kes',
                    'phone1','phone2','email','vendor_id','group_shift'];

        $filename = 'template_employee.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);
        fputcsv($output, ['EMP999','Nama Karyawan','1','1990-01-01','Jakarta','1','3171012345678901',
                          '2024-01-01','1','1','1','BPJSTK001','BPJSKES001',
                          '08123456789','','email@example.com','1','1']);
        fclose($output);
        exit;
    }

    // =============================================
    // HELPERS
    // =============================================
    private function _get_masters() {
        return [
            'genders'        => $this->Master_model->get_all('m_gender'),
            'religions'      => $this->Master_model->get_all('m_religion'),
            'grades'         => $this->Master_model->get_all('m_grade'),
            'titles'         => $this->Master_model->get_all('m_title'),
            'work_locations' => $this->Master_model->get_all('m_work_location'),
            'vendors'        => $this->Master_model->get_all('m_vendor'),
            'group_shifts'   => $this->Master_model->get_all('m_group_shift'),
        ];
    }

    private function _validation_rules($id = null) {
        return [
            ['field' => 'code', 'label' => 'Kode', 'rules' => 'required|trim'],
            ['field' => 'name', 'label' => 'Nama', 'rules' => 'required|trim'],
        ];
    }

    private function _upload_photo() {
        if (!isset($_FILES['photo']) || empty($_FILES['photo']['name'])) return null;

        $path = FCPATH . 'uploads/photos/';
        @mkdir($path, 0777, TRUE);

        $config = [
            'upload_path'   => $path,
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048,
            'file_name'     => 'emp_' . time(),
        ];

        $this->upload->initialize($config);
        if ($this->upload->do_upload('photo')) {
            return $this->upload->data('file_name');
        }
        return null;
    }
}
