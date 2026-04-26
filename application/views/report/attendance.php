<div class="page-header">
    <div>
        <h4><i class="fas fa-chart-bar mr-2 text-primary"></i>Laporan Absensi</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Laporan Absensi</li></ol></nav>
    </div>
</div>

<!-- Filter -->
<div class="filter-bar">
    <form method="GET" action="<?= site_url('report/attendance') ?>" class="d-flex align-items-end flex-wrap w-100 gap-2">
        <div class="form-group mr-2">
            <label>Karyawan</label>
            <select name="employee_id" class="form-control select2" style="min-width:220px">
                <option value="">Semua Karyawan</option>
                <?php foreach ($employees as $emp): ?>
                <option value="<?= $emp->id ?>" <?= $employee_id == $emp->id ? 'selected' : '' ?>>
                    <?= esc($emp->code) ?> - <?= esc($emp->name) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group mr-2">
            <label>Bulan</label>
            <select name="month" class="form-control">
                <?php foreach ($months as $num => $name): ?>
                <option value="<?= $num ?>" <?= $month == $num ? 'selected' : '' ?>><?= $name ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group mr-2">
            <label>Tahun</label>
            <select name="year" class="form-control">
                <?php for ($y=date('Y')-2; $y<=date('Y')+1; $y++): ?>
                <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="form-group mr-2">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary d-block"><i class="fas fa-search mr-1"></i>Tampilkan</button>
        </div>
        <div class="form-group">
            <label>&nbsp;</label>
            <a href="<?= site_url('report/download_attendance?month='.$month.'&year='.$year.($employee_id?'&employee_id='.$employee_id:'')) ?>"
               class="btn btn-success d-block">
                <i class="fas fa-file-excel mr-1"></i> Download CSV
            </a>
        </div>
    </form>
</div>

<?php if ($view_type === 'employee' && !empty($summary)): ?>
<!-- Employee Summary -->
<div class="row mb-3">
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-success mb-0"><?= $summary->hadir ?></div><small>Hadir</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-danger mb-0"><?= $summary->alpha ?></div><small>Alpha</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-info mb-0"><?= $summary->sakit ?></div><small>Sakit</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-warning mb-0"><?= $summary->izin ?></div><small>Izin</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-danger mb-0"><?= $summary->total_late ?></div><small>Total Terlambat (mnt)</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-primary mb-0"><?= $summary->total_overtime ?></div><small>Total Overtime (mnt)</small></div></div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span><i class="fas fa-table header-icon mr-1"></i>
        <?= $view_type === 'employee' ? 'Detail Absensi Karyawan' : 'Rekap Absensi Semua Karyawan' ?></span>
        <span class="text-muted" style="font-size:12px"><?= $months[$month] ?> <?= $year ?></span>
    </div>
    <div class="table-responsive">
        <?php if ($view_type === 'employee'): ?>
        <table class="table table-hover datatable mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Shift</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Status</th>
                    <th>Terlambat</th>
                    <th>Pulang Awal</th>
                    <th>Overtime</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($report as $r): ?>
            <tr class="<?= in_array($r->status, ['A','S']) ? 'table-'.($r->status=='A'?'danger':'info') : '' ?>">
                <td><?= date('d/m/Y', strtotime($r->attendance_date)) ?></td>
                <td><?= date('D', strtotime($r->attendance_date)) ?></td>
                <td><?= $r->shift_name ?? '-' ?></td>
                <td><?= $r->time_in ? substr($r->time_in,0,5) : '-' ?></td>
                <td><?= $r->time_out ? substr($r->time_out,0,5) : '-' ?></td>
                <td><span class="badge-status badge-<?= $r->status ?>"><?= $r->status ?></span></td>
                <td><?= $r->late_in > 0 ? '<span class="text-danger">'.$r->late_in.' mnt</span>' : '-' ?></td>
                <td><?= $r->early_out > 0 ? '<span class="text-warning">'.$r->early_out.' mnt</span>' : '-' ?></td>
                <td><?= $r->overtime > 0 ? '<span class="text-primary">'.$r->overtime.' mnt</span>' : '-' ?></td>
                <td><?= esc($r->note ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <table class="table table-hover datatable mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Lokasi</th>
                    <th class="text-center">Hadir</th>
                    <th class="text-center">Alpha</th>
                    <th class="text-center">Sakit</th>
                    <th class="text-center">Izin</th>
                    <th class="text-center">Libur</th>
                    <th class="text-center">Terlambat (mnt)</th>
                    <th class="text-center">Overtime (mnt)</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($report)): $no=1; foreach ($report as $r): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><code><?= esc($r->code) ?></code></td>
                <td class="font-weight-600"><?= esc($r->name) ?></td>
                <td><small><?= esc($r->title_name ?? '-') ?></small></td>
                <td><small><?= esc($r->location_name ?? '-') ?></small></td>
                <td class="text-center"><span class="text-success font-weight-bold"><?= $r->hadir ?></span></td>
                <td class="text-center"><?= $r->alpha > 0 ? '<span class="text-danger font-weight-bold">'.$r->alpha.'</span>' : '0' ?></td>
                <td class="text-center"><?= $r->sakit ?></td>
                <td class="text-center"><?= $r->izin ?></td>
                <td class="text-center"><?= $r->libur ?></td>
                <td class="text-center"><?= $r->total_late > 0 ? '<span class="text-danger">'.$r->total_late.'</span>' : '0' ?></td>
                <td class="text-center"><?= $r->total_overtime > 0 ? '<span class="text-primary">'.$r->total_overtime.'</span>' : '0' ?></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="12" class="text-center py-4 text-muted">Belum ada data absensi untuk periode ini.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
