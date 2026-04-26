<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Master_model');
    }

    // Generic CRUD for simple masters
    private function _crud($table, $label, $view_prefix, $extra_fields = []) {
        $action = $this->uri->segment(3) ?? 'index';
        $id = $this->uri->segment(4);

        switch ($action) {
            case 'index':
            default:
                $data['title'] = 'Master ' . $label;
                $data['records'] = $this->Master_model->get_all($table);
                $data['table'] = $table;
                $data['label'] = $label;
                $data['url_prefix'] = 'master/' . $view_prefix;
                $data['extra_fields'] = $extra_fields;
                $this->render('master/generic', $data);
                break;

            case 'create':
                if ($this->input->post()) {
                    $insert = [
                        'code' => $this->input->post('code', TRUE),
                        'name' => $this->input->post('name', TRUE),
                    ];
                    foreach ($extra_fields as $f) {
                        $insert[$f['name']] = $this->input->post($f['name'], TRUE);
                    }
                    $this->db->insert($table, $insert);
                    $this->session->set_flashdata('success', $label . ' berhasil ditambahkan!');
                }
                redirect("master/$view_prefix");
                break;

            case 'edit':
                $data['title'] = 'Edit ' . $label;
                $data['record'] = $this->Master_model->get_by_id($table, $id);
                $data['table'] = $table;
                $data['label'] = $label;
                $data['url_prefix'] = 'master/' . $view_prefix;
                $data['extra_fields'] = $extra_fields;
                $this->render('master/edit', $data);
                break;

            case 'update':
                $update = [
                    'code' => $this->input->post('code', TRUE),
                    'name' => $this->input->post('name', TRUE),
                ];
                foreach ($extra_fields as $f) {
                    $update[$f['name']] = $this->input->post($f['name'], TRUE);
                }
                $this->db->where('id', $id)->update($table, $update);
                $this->session->set_flashdata('success', $label . ' berhasil diperbarui!');
                redirect("master/$view_prefix");
                break;

            case 'delete':
                $this->db->where('id', $id)->delete($table);
                $this->session->set_flashdata('success', $label . ' berhasil dihapus!');
                redirect("master/$view_prefix");
                break;
        }
    }

    public function grade() {
        $extra = [
            ['name' => 'basic_salary',        'label' => 'Gaji Pokok',          'type' => 'number'],
            ['name' => 'meal_allowance',       'label' => 'Tunjangan Makan',     'type' => 'number'],
            ['name' => 'transport_allowance',  'label' => 'Tunjangan Transport', 'type' => 'number'],
        ];
        $this->_crud('m_grade', 'Grade/Golongan', 'grade', $extra);
    }

    public function title() {
        $this->_crud('m_title', 'Jabatan', 'title');
    }

    public function work_location() {
        $extra = [['name' => 'address', 'label' => 'Alamat', 'type' => 'text']];
        $this->_crud('m_work_location', 'Lokasi Kerja', 'work_location', $extra);
    }

    public function vendor() {
        $extra = [
            ['name' => 'contact_person', 'label' => 'Contact Person', 'type' => 'text'],
            ['name' => 'phone',          'label' => 'Telepon',        'type' => 'text'],
            ['name' => 'email',          'label' => 'Email',          'type' => 'email'],
        ];
        $this->_crud('m_vendor', 'Vendor/Outsourcing', 'vendor', $extra);
    }

    public function group_shift() {
        $action = $this->uri->segment(3) ?? 'index';
        $id = $this->uri->segment(4);

        switch ($action) {
            case 'index':
            default:
                $data['title'] = 'Master Group Shift';
                $data['records'] = $this->Master_model->get_all('m_group_shift');
                $data['table'] = 'm_group_shift';
                $data['label'] = 'Group Shift';
                $data['url_prefix'] = 'master/group_shift';
                $data['extra_fields'] = [['name' => 'description', 'label' => 'Deskripsi', 'type' => 'text']];
                $this->render('master/generic', $data);
                break;
            case 'create':
                if ($this->input->post()) {
                    $this->db->insert('m_group_shift', [
                        'name'        => $this->input->post('name', TRUE),
                        'description' => $this->input->post('description', TRUE),
                    ]);
                    $this->session->set_flashdata('success', 'Group Shift berhasil ditambahkan!');
                }
                redirect('master/group_shift');
                break;
            case 'edit':
                $data['title'] = 'Edit Group Shift';
                $data['record'] = $this->Master_model->get_by_id('m_group_shift', $id);
                $data['label'] = 'Group Shift';
                $data['url_prefix'] = 'master/group_shift';
                $data['extra_fields'] = [['name' => 'description', 'label' => 'Deskripsi', 'type' => 'text']];
                $this->render('master/edit', $data);
                break;
            case 'update':
                $this->db->where('id', $id)->update('m_group_shift', [
                    'name'        => $this->input->post('name', TRUE),
                    'description' => $this->input->post('description', TRUE),
                ]);
                $this->session->set_flashdata('success', 'Group Shift berhasil diperbarui!');
                redirect('master/group_shift');
                break;
            case 'delete':
                $this->db->where('id', $id)->delete('m_group_shift');
                $this->session->set_flashdata('success', 'Group Shift berhasil dihapus!');
                redirect('master/group_shift');
                break;
        }
    }

    public function shift() {
        $action = $this->uri->segment(3) ?? 'index';
        $id = $this->uri->segment(4);

        switch ($action) {
            case 'index':
            default:
                $data['title'] = 'Master Shift';
                $data['shifts'] = $this->Master_model->get_all('m_shift');
                $this->render('master/shift', $data);
                break;
            case 'create':
                if ($this->input->post()) {
                    $this->db->insert('m_shift', [
                        'name'           => $this->input->post('name', TRUE),
                        'code'           => $this->input->post('code', TRUE),
                        'time_in'        => $this->input->post('time_in'),
                        'time_out'       => $this->input->post('time_out'),
                        'cross_midnight' => $this->input->post('cross_midnight') ? 1 : 0,
                        'tolerance_in'   => $this->input->post('tolerance_in') ?? 15,
                        'tolerance_out'  => $this->input->post('tolerance_out') ?? 15,
                    ]);
                    $this->session->set_flashdata('success', 'Shift berhasil ditambahkan!');
                }
                redirect('master/shift');
                break;
            case 'delete':
                $this->db->where('id', $id)->delete('m_shift');
                $this->session->set_flashdata('success', 'Shift berhasil dihapus!');
                redirect('master/shift');
                break;
        }
    }

    public function religion() {
        $this->_crud('m_religion', 'Agama', 'religion');
    }

    public function gender() {
        $this->_crud('m_gender', 'Jenis Kelamin', 'gender');
    }
}
