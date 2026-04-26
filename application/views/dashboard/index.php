<!-- Page Header -->
<div class="page-header">
    <div>
        <h4><i class="fas fa-tachometer-alt mr-2 text-primary"></i>Dashboard</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Dashboard</li></ol></nav>
    </div>
    <span class="badge badge-pill badge-light border py-2 px-3" style="font-size:12px">
        <i class="fas fa-circle text-success mr-1" style="font-size:8px"></i>
        <?= date('l, d F Y') ?>
    </span>
</div>

<!-- Stats Cards -->
<div class="row mb-3">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stat-card stat-bg-1 shadow">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-value"><?= $total_employee ?></div>
            <div class="stat-label">Total Karyawan Aktif</div>
            <div class="stat-change"><i class="fas fa-building mr-1"></i>Multi-lokasi &amp; vendor</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stat-card stat-bg-2 shadow">
            <div class="stat-icon"><i class="fas fa-user-check"></i></div>
            <div class="stat-value"><?= $total_today_present ?></div>
            <div class="stat-label">Hadir Hari Ini</div>
            <div class="stat-change"><i class="fas fa-calendar-day mr-1"></i><?= date('d M Y') ?></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stat-card stat-bg-3 shadow">
            <div class="stat-icon"><i class="fas fa-user-times"></i></div>
            <div class="stat-value"><?= $total_today_absent ?></div>
            <div class="stat-label">Alpha Hari Ini</div>
            <div class="stat-change"><i class="fas fa-exclamation-triangle mr-1"></i>Perlu perhatian</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stat-card stat-bg-4 shadow">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-value"><?= $total_today_late ?></div>
            <div class="stat-label">Terlambat Hari Ini</div>
            <div class="stat-change"><i class="fas fa-exclamation-circle mr-1"></i>Karyawan terlambat masuk</div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Attendance Chart -->
    <div class="col-lg-8 mb-3">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-bar header-icon mr-1"></i> Statistik Absensi 7 Hari Terakhir
            </div>
            <div class="card-body">
                <canvas id="attChart" height="110"></canvas>
            </div>
        </div>
    </div>

    <!-- Employee by Location -->
    <div class="col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-map-marker-alt header-icon mr-1"></i> Karyawan per Lokasi
            </div>
            <div class="card-body">
                <canvas id="locChart" height="200"></canvas>
                <?php if (empty($emp_by_location)): ?>
                <div class="empty-state"><p>Belum ada data</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Actions -->
    <div class="col-lg-4 mb-3">
        <div class="card">
            <div class="card-header"><i class="fas fa-bolt header-icon mr-1"></i> Aksi Cepat</div>
            <div class="card-body">
                <div class="d-flex flex-column gap-2">
                    <a href="<?= site_url('employee/create') ?>" class="btn btn-primary btn-block text-left mb-2">
                        <i class="fas fa-user-plus mr-2"></i>Tambah Karyawan
                    </a>
                    <a href="<?= site_url('attendance/batch') ?>" class="btn btn-success btn-block text-left mb-2">
                        <i class="fas fa-clipboard-list mr-2"></i>Input Absensi Hari Ini
                    </a>
                    <a href="<?= site_url('attendance/upload_form') ?>" class="btn btn-info btn-block text-left mb-2">
                        <i class="fas fa-file-upload mr-2"></i>Upload Absensi
                    </a>
                    <a href="<?= site_url('payroll') ?>" class="btn btn-warning btn-block text-left mb-2">
                        <i class="fas fa-calculator mr-2"></i>Proses Payroll
                    </a>
                    <a href="<?= site_url('report/attendance') ?>" class="btn btn-secondary btn-block text-left">
                        <i class="fas fa-download mr-2"></i>Download Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance -->
    <div class="col-lg-8 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-history header-icon mr-1"></i> Absensi Terbaru</span>
                <a href="<?= site_url('attendance') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($recent_attendance)): ?>
                        <?php foreach ($recent_attendance as $att): ?>
                        <tr>
                            <td>
                                <div class="font-weight-600"><?= esc($att->employee_name) ?></div>
                                <small class="text-muted"><?= esc($att->code) ?></small>
                            </td>
                            <td><?= date('d/m/Y', strtotime($att->attendance_date)) ?></td>
                            <td><span class="badge badge-secondary"><?= esc($att->shift_name ?? '-') ?></span></td>
                            <td><?= $att->time_in ? substr($att->time_in, 0, 5) : '-' ?>
                                <?php if ($att->late_in > 0): ?><small class="text-danger">(+<?= $att->late_in ?>m)</small><?php endif; ?>
                            </td>
                            <td><?= $att->time_out ? substr($att->time_out, 0, 5) : '-' ?></td>
                            <td><span class="badge-status badge-<?= $att->status ?>"><?= $att->status ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data absensi</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- API Info Card -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="fas fa-plug header-icon mr-1"></i> Informasi REST API</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-primary mb-3">Endpoint Tersedia</h6>
                        <table class="table table-sm table-bordered" style="font-size:12px">
                            <thead><tr><th>Method</th><th>Endpoint</th><th>Keterangan</th></tr></thead>
                            <tbody>
                                <tr><td><span class="badge badge-success">GET</span></td><td><code>/api/employee</code></td><td>List karyawan</td></tr>
                                <tr><td><span class="badge badge-primary">POST</span></td><td><code>/api/employee</code></td><td>Tambah karyawan</td></tr>
                                <tr><td><span class="badge badge-primary">POST</span></td><td><code>/api/employee_batch</code></td><td>Import batch karyawan</td></tr>
                                <tr><td><span class="badge badge-success">GET</span></td><td><code>/api/attendance</code></td><td>List absensi</td></tr>
                                <tr><td><span class="badge badge-primary">POST</span></td><td><code>/api/attendance</code></td><td>Input absensi</td></tr>
                                <tr><td><span class="badge badge-primary">POST</span></td><td><code>/api/clock</code></td><td>Clock In/Out mesin absensi</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-primary mb-3">Contoh Header Request</h6>
                        <pre style="background:#1e1e1e;color:#d4d4d4;padding:14px;border-radius:8px;font-size:12px">POST <?= site_url('api/attendance') ?>

Headers:
  Content-Type: application/json
  X-API-Token: payroll_api_token_2024_secure_key_abc123

Body (Clock In):
{
  "emp_code": "EMP001",
  "type": "in",
  "datetime": "<?= date('Y-m-d H:i:s') ?>"
}</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Attendance Chart
var attData = <?= json_encode($attendance_chart) ?>;
var labels = attData.map(d => d.label);
var hadir  = attData.map(d => d.hadir);
var alpha  = attData.map(d => d.alpha);

new Chart(document.getElementById('attChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            { label: 'Hadir', data: hadir, backgroundColor: 'rgba(46,125,50,0.8)', borderRadius: 6 },
            { label: 'Alpha', data: alpha, backgroundColor: 'rgba(198,40,40,0.7)', borderRadius: 6 }
        ]
    },
    options: {
        responsive: true, plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Location Chart
<?php if (!empty($emp_by_location)): ?>
var locData = <?= json_encode($emp_by_location) ?>;
new Chart(document.getElementById('locChart'), {
    type: 'doughnut',
    data: {
        labels: locData.map(d => d.location || 'Belum ditentukan'),
        datasets: [{
            data: locData.map(d => d.total),
            backgroundColor: ['#2557a7','#43a047','#f57c00','#c62828','#7b1fa2'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { fontSize: 11 } } }
    }
});
<?php endif; ?>
</script>
