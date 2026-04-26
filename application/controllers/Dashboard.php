<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        $this->load->model('Employee_model');
        $this->load->model('Attendance_model');

        $data['total_employee'] = $this->Employee_model->count_active();
        $data['total_today_present'] = $this->Attendance_model->count_today_present();
        $data['total_today_absent'] = $this->Attendance_model->count_today_absent();
        $data['total_today_late'] = $this->Attendance_model->count_today_late();

        // Attendance summary last 7 days
        $data['attendance_chart'] = $this->Attendance_model->get_weekly_summary();

        // Recent attendance
        $data['recent_attendance'] = $this->Attendance_model->get_recent(10);

        // Employee by location
        $data['emp_by_location'] = $this->Employee_model->count_by_location();

        $data['title'] = 'Dashboard';
        $this->render('dashboard/index', $data);
    }
}
