<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - <?= $app_name ?></title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.0.0/dist/select2-bootstrap4.min.css">
    <!-- DatePicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        :root {
            --primary: #1a3a5c;
            --primary-light: #2557a7;
            --secondary: #e8f0fe;
            --accent: #f4a261;
            --success: #2e7d32;
            --danger: #c62828;
            --sidebar-width: 260px;
            --header-height: 60px;
        }
        * { box-sizing: border-box; }
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; font-size: 13.5px; margin: 0; }

        /* SIDEBAR */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: linear-gradient(180deg, #1a3a5c 0%, #0d2137 100%);
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: all .3s;
            box-shadow: 3px 0 15px rgba(0,0,0,0.3);
        }
        #sidebar .sidebar-brand {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 12px;
        }
        #sidebar .brand-icon {
            width: 40px; height: 40px;
            background: var(--accent);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: white;
        }
        #sidebar .brand-text { color: white; }
        #sidebar .brand-text h5 { margin: 0; font-size: 14px; font-weight: 700; letter-spacing: .5px; }
        #sidebar .brand-text small { color: rgba(255,255,255,0.5); font-size: 11px; }
        #sidebar .nav-menu { flex: 1; overflow-y: auto; padding: 10px 0; }
        #sidebar .nav-menu::-webkit-scrollbar { width: 4px; }
        #sidebar .nav-menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 2px; }

        .nav-section { padding: 14px 20px 6px; font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.35); letter-spacing: 1.2px; text-transform: uppercase; }

        .nav-item-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 13px;
            transition: all .2s;
            border-left: 3px solid transparent;
        }
        .nav-item-link:hover, .nav-item-link.active {
            background: rgba(255,255,255,0.08);
            color: #fff;
            border-left-color: var(--accent);
            text-decoration: none;
        }
        .nav-item-link .nav-icon { width: 18px; text-align: center; font-size: 14px; }
        .nav-item-link .badge-count {
            margin-left: auto;
            background: var(--accent);
            color: white; font-size: 10px;
            padding: 2px 7px; border-radius: 10px;
        }

        /* Submenu */
        .nav-submenu { display: none; }
        .nav-submenu.open { display: block; }
        .nav-submenu .nav-item-link {
            padding-left: 48px;
            font-size: 12.5px;
        }
        .has-submenu .toggle-arrow { margin-left: auto; transition: transform .2s; font-size: 10px; }
        .has-submenu.open .toggle-arrow { transform: rotate(90deg); }

        #sidebar .sidebar-footer {
            padding: 14px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.5);
            font-size: 11px;
        }

        /* TOPBAR */
        #topbar {
            height: var(--header-height);
            background: #fff;
            position: fixed;
            top: 0; left: var(--sidebar-width); right: 0;
            z-index: 1040;
            display: flex; align-items: center;
            padding: 0 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            gap: 16px;
        }
        #topbar .page-title { font-size: 16px; font-weight: 700; color: var(--primary); margin: 0; flex: 1; }
        .topbar-btn { background: none; border: none; color: #555; cursor: pointer; padding: 6px; border-radius: 6px; }
        .topbar-btn:hover { background: #f0f2f5; }
        .user-menu { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .user-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; }
        .user-info { line-height: 1.2; }
        .user-info .uname { font-size: 13px; font-weight: 600; color: #333; }
        .user-info .urole { font-size: 11px; color: #888; }

        /* MAIN CONTENT */
        #main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 24px;
            min-height: calc(100vh - var(--header-height));
        }

        /* CARDS */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); margin-bottom: 20px; }
        .card-header { background: white; border-bottom: 1px solid #eee; border-radius: 12px 12px 0 0 !important; padding: 14px 20px; font-weight: 600; font-size: 14px; color: #333; display: flex; align-items: center; gap: 8px; }
        .card-header .header-icon { color: var(--primary-light); }
        .card-body { padding: 20px; }

        /* STATS CARDS */
        .stat-card { border-radius: 12px; padding: 20px; color: white; position: relative; overflow: hidden; }
        .stat-card::after { content: ''; position: absolute; right: -20px; top: -20px; width: 100px; height: 100px; border-radius: 50%; background: rgba(255,255,255,0.1); }
        .stat-card .stat-icon { font-size: 30px; opacity: 0.9; margin-bottom: 12px; }
        .stat-card .stat-value { font-size: 28px; font-weight: 800; line-height: 1; }
        .stat-card .stat-label { font-size: 12px; opacity: 0.85; margin-top: 6px; }
        .stat-card .stat-change { font-size: 11px; margin-top: 8px; opacity: 0.8; }
        .stat-bg-1 { background: linear-gradient(135deg, #1a3a5c, #2557a7); }
        .stat-bg-2 { background: linear-gradient(135deg, #2e7d32, #43a047); }
        .stat-bg-3 { background: linear-gradient(135deg, #c62828, #ef5350); }
        .stat-bg-4 { background: linear-gradient(135deg, #f57c00, #ffa726); }

        /* TABLES */
        .table-responsive { border-radius: 0 0 12px 12px; }
        .table thead th { background: #f8f9fa; color: #555; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; border-top: none; }
        .table tbody tr:hover { background: #f8f9fb; }
        .table td { vertical-align: middle; font-size: 13px; }

        /* BADGES */
        .badge-status { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-H { background: #e8f5e9; color: #2e7d32; }
        .badge-A { background: #ffebee; color: #c62828; }
        .badge-S { background: #e3f2fd; color: #1565c0; }
        .badge-I { background: #fff8e1; color: #e65100; }
        .badge-L { background: #f3e5f5; color: #6a1b9a; }
        .badge-OFF { background: #eceff1; color: #37474f; }
        .badge-active { background: #e8f5e9; color: #2e7d32; }
        .badge-inactive { background: #ffebee; color: #c62828; }
        .badge-draft { background: #fff8e1; color: #e65100; }
        .badge-approved { background: #e8f5e9; color: #2e7d32; }
        .badge-paid { background: #e3f2fd; color: #1565c0; }

        /* BUTTONS */
        .btn-primary { background: var(--primary-light); border-color: var(--primary-light); }
        .btn-primary:hover { background: var(--primary); border-color: var(--primary); }
        .btn-sm { font-size: 12px; padding: 4px 10px; }
        .btn-icon { width: 30px; height: 30px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; }

        /* FORMS */
        .form-control { font-size: 13.5px; border-radius: 8px; }
        .form-control:focus { border-color: var(--primary-light); box-shadow: 0 0 0 3px rgba(37,87,167,0.12); }
        label { font-size: 12.5px; font-weight: 600; color: #444; margin-bottom: 4px; }
        .form-group { margin-bottom: 14px; }
        .input-group-text { font-size: 13px; }

        /* ALERTS */
        .alert { border-radius: 10px; border: none; font-size: 13px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-danger { background: #ffebee; color: #c62828; }
        .alert-info { background: #e3f2fd; color: #1565c0; }

        /* PAGE HEADER */
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .page-header h4 { font-size: 18px; font-weight: 700; color: var(--primary); margin: 0; }
        .breadcrumb { background: none; padding: 0; margin: 0; font-size: 12px; }
        .breadcrumb-item + .breadcrumb-item::before { content: '›'; }

        /* FILTER BAR */
        .filter-bar { background: white; border-radius: 10px; padding: 14px 20px; margin-bottom: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; }
        .filter-bar .form-group { margin-bottom: 0; }
        .filter-bar label { font-size: 11px; }

        /* EMPTY STATE */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 48px; color: #ccc; margin-bottom: 16px; }
        .empty-state p { color: #999; font-size: 14px; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.mobile-open { transform: translateX(0); }
            #topbar { left: 0; }
            #main-content { margin-left: 0; }
        }
        .select2-container--bootstrap4 .select2-selection { font-size: 13.5px !important; }
        .dataTables_wrapper .dataTables_filter input { border-radius: 6px; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-coins"></i></div>
        <div class="brand-text">
            <h5><?= $app_name ?></h5>
            <small>v1.0 &bull; HR System</small>
        </div>
    </div>

    <div class="nav-menu">
        <div class="nav-section">Main</div>
        <a href="<?= site_url('dashboard') ?>" class="nav-item-link <?= (strpos($current_url, 'dashboard') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i> Dashboard
        </a>

        <div class="nav-section">Karyawan</div>
        <a href="<?= site_url('employee') ?>" class="nav-item-link <?= (strpos($current_url, '/employee') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-users"></i> Data Karyawan
        </a>
        <a href="<?= site_url('attendance') ?>" class="nav-item-link <?= (strpos($current_url, '/attendance') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-calendar-check"></i> Absensi
        </a>
        <a href="<?= site_url('attendance/batch') ?>" class="nav-item-link <?= (strpos($current_url, 'attendance/batch') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-list-check"></i> Input Massal
        </a>

        <div class="nav-section">Payroll</div>
        <a href="<?= site_url('payroll') ?>" class="nav-item-link <?= (strpos($current_url, '/payroll') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-money-check-alt"></i> Proses Payroll
        </a>
        <a href="<?= site_url('report/attendance') ?>" class="nav-item-link <?= (strpos($current_url, 'report/attendance') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-chart-bar"></i> Laporan Absensi
        </a>
        <a href="<?= site_url('report/payroll') ?>" class="nav-item-link <?= (strpos($current_url, 'report/payroll') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-file-invoice-dollar"></i> Laporan Payroll
        </a>

        <div class="nav-section">Master Data</div>
        <a href="<?= site_url('master/grade') ?>" class="nav-item-link <?= (strpos($current_url, 'master/grade') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-layer-group"></i> Grade / Golongan
        </a>
        <a href="<?= site_url('master/title') ?>" class="nav-item-link <?= (strpos($current_url, 'master/title') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-id-badge"></i> Jabatan
        </a>
        <a href="<?= site_url('master/shift') ?>" class="nav-item-link <?= (strpos($current_url, 'master/shift') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-clock"></i> Shift
        </a>
        <a href="<?= site_url('master/group_shift') ?>" class="nav-item-link <?= (strpos($current_url, 'master/group_shift') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-object-group"></i> Group Shift
        </a>
        <a href="<?= site_url('master/work_location') ?>" class="nav-item-link <?= (strpos($current_url, 'master/work_location') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-map-marker-alt"></i> Lokasi Kerja
        </a>
        <a href="<?= site_url('master/vendor') ?>" class="nav-item-link <?= (strpos($current_url, 'master/vendor') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-building"></i> Vendor
        </a>
        <a href="<?= site_url('master/religion') ?>" class="nav-item-link <?= (strpos($current_url, 'master/religion') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-place-of-worship"></i> Agama
        </a>
        <a href="<?= site_url('master/gender') ?>" class="nav-item-link <?= (strpos($current_url, 'master/gender') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-venus-mars"></i> Jenis Kelamin
        </a>

        <div class="nav-section">API</div>
        <a href="<?= site_url('users') ?>" class="nav-item-link <?= (strpos($current_url, '/users') !== false) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-user-shield"></i> Pengguna
        </a>
    </div>

    <div class="sidebar-footer">
        <i class="fas fa-circle text-success mr-1" style="font-size:8px"></i>
        <?= $current_user->name ?> &bull; <span class="text-capitalize"><?= $current_user->role ?></span>
    </div>
</nav>

<!-- TOPBAR -->
<header id="topbar">
    <button class="topbar-btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    <h6 class="page-title"><?= $title ?? 'Dashboard' ?></h6>

    <div class="d-flex align-items-center gap-2 ml-auto">
        <span class="text-muted small mr-3"><i class="fas fa-calendar-day mr-1"></i><?= date('d M Y') ?></span>

        <div class="dropdown">
            <div class="user-menu dropdown-toggle" data-toggle="dropdown">
                <div class="user-avatar"><?= strtoupper(substr($current_user->name, 0, 1)) ?></div>
                <div class="user-info d-none d-md-block">
                    <div class="uname"><?= $current_user->name ?></div>
                    <div class="urole"><?= ucfirst($current_user->role) ?></div>
                </div>
            </div>
            <div class="dropdown-menu dropdown-menu-right shadow" style="min-width:180px;border-radius:10px;border:none">
                <h6 class="dropdown-header">Akun Saya</h6>
                <a class="dropdown-item" href="#"><i class="fas fa-user-circle mr-2 text-muted"></i>Profil</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </div>
    </div>
</header>

<!-- MAIN CONTENT -->
<main id="main-content">

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i><?= $this->session->flashdata('success') ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i><?= $this->session->flashdata('error') ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
    <?php endif; ?>

    <?= $content ?>
</main>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Sidebar toggle
    $('#sidebarToggle').click(function() {
        $('#sidebar').toggleClass('mobile-open');
    });

    // DataTable default
    if ($('.datatable').length) {
        $('.datatable').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
            pageLength: 25,
            dom: '<"row mb-2"<"col-sm-6"l><"col-sm-6"f>>rtip',
            responsive: true
        });
    }

    // Select2
    $('.select2').select2({ theme: 'bootstrap4', width: '100%' });

    // Flatpickr dates
    $('.datepicker').flatpickr({ locale: 'id', dateFormat: 'Y-m-d', allowInput: true });
    $('.timepicker').flatpickr({ enableTime: true, noCalendar: true, dateFormat: 'H:i', time_24hr: true });

    // Auto hide alerts
    setTimeout(() => { $('.alert').alert('close'); }, 5000);

    // Confirm delete
    $(document).on('click', '.btn-delete', function(e) {
        if (!confirm('Yakin ingin menghapus data ini?')) e.preventDefault();
    });
});

function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}
</script>
</body>
</html>
