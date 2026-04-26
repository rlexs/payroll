<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
/*
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
*/

$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';

// Dashboard
$route['dashboard'] = 'dashboard/index';

// Employee
$route['employee'] = 'employee/index';
$route['employee/(:any)'] = 'employee/$1';

// Attendance
$route['attendance'] = 'attendance/index';
$route['attendance/(:any)'] = 'attendance/$1';

// Payroll
$route['payroll'] = 'payroll/index';
$route['payroll/(:any)'] = 'payroll/$1';

// Report
$route['report'] = 'report/index';
$route['report/(:any)'] = 'report/$1';

// Master Data
$route['master/grade'] = 'master/grade';
$route['master/grade/(:any)'] = 'master/grade/$1';
$route['master/title'] = 'master/title';
$route['master/vendor'] = 'master/vendor';
$route['master/work_location'] = 'master/work_location';
$route['master/group_shift'] = 'master/group_shift';
$route['master/shift'] = 'master/shift';
$route['master/(:any)'] = 'master/$1';

// API Routes
$route['api/employee'] = 'api/employee';
$route['api/employee/(:any)'] = 'api/employee/$1';
$route['api/attendance'] = 'api/attendance';
$route['api/attendance/(:any)'] = 'api/attendance/$1';

// User management
$route['users'] = 'users/index';
$route['users/(:any)'] = 'users/$1';