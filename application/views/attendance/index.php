<div class="page-header">
    <div>
        <h4><i class="fas fa-calendar-check mr-2 text-primary"></i>Data Absensi</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Absensi</li></ol></nav>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url('attendance/create') ?>" class="btn btn-primary mr-2">
            <i class="fas fa-plus mr-1"></i> Input Manual
        </a>
        <a href="<?= site_url('attendance/batch') ?>" class="btn btn-success mr-2">
            <i class="fas fa-list-check mr-1"></i> Input Massal
        </a>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="<?= site_url('attendance/upload_form') ?>">
                    <i class="fas fa-file-upload mr-2 text-info"></i>Upload CSV
                </a>
                <a class="dropdown-item" href="<?= site_url('attendance/download_template') ?>">
                    <i class="fas fa-file-download mr-2 text-success"></i>Download Template
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?= site_url('report/attendance?month='.$month.'&year='.$year) ?>">
                    <i class="fas fa-chart-bar mr-2 text-primary"></i>Lihat Laporan
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="filter-bar">
    <form method="GET" action="<?= site_url('attendance') ?>" class="d-flex align-items-end gap-2 flex-wrap w-100">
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
                <?php for ($m=1; $m<=12; $m++): ?>
                <option value="<?= str_pad($m,2,'0',STR_PAD_LEFT) ?>" <?= $month == str_pad($m,2,'0',STR_PAD_LEFT) ? 'selected' : '' ?>>
                    <?= date('F', mktime(0,0,0,$m,1)) ?>
                </option>
                <?php endfor; ?>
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
            <button type="submit" class="btn btn-primary d-block"><i class="fas fa-search mr-1"></i>Filter</button>
        </div>
        <div class="form-group">
            <label>&nbsp;</label>
            <a href="<?= site_url('report/download_attendance?month='.$month.'&year='.$year.($employee_id?'&employee_id='.$employee_id:'')) ?>" class="btn btn-success d-block">
                <i class="fas fa-file-excel mr-1"></i> Export CSV
            </a>
        </div>
    </form>
</div>

<!-- Summary Stats -->
<?php
$total_H = $total_A = $total_S = $total_I = $total_late = $total_ot = 0;
foreach ($attendance as $a) {
    if ($a->status == 'H') $total_H++;
    if ($a->status == 'A') $total_A++;
    if ($a->status == 'S') $total_S++;
    if ($a->status == 'I') $total_I++;
    $total_late += $a->late_in;
    $total_ot   += $a->overtime;
}
?>
<div class="row mb-3">
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-success mb-0"><?= $total_H ?></div><small class="text-muted">Hadir</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-danger mb-0"><?= $total_A ?></div><small class="text-muted">Alpha</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-info mb-0"><?= $total_S ?></div><small class="text-muted">Sakit</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-warning mb-0"><?= $total_I ?></div><small class="text-muted">Izin</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-danger mb-0"><?= $total_late ?></div><small class="text-muted">Total Terlambat (mnt)</small></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="h4 text-primary mb-0"><?= $total_ot ?></div><small class="text-muted">Total Overtime (mnt)</small></div></div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-table header-icon mr-1"></i> Data Absensi</span>
        <span class="text-muted" style="font-size:12px"><?= date('F', mktime(0,0,0,$month,1)) ?> <?= $year ?> &bull; <?= count($attendance) ?> records</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover datatable mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Shift</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Terlambat</th>
                    <th>Overtime</th>
                    <th>Status</th>
                    <th>Sumber</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($attendance)): $no = 1; foreach ($attendance as $a): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($a->attendance_date)) ?> <small class="text-muted d-block"><?= date('D', strtotime($a->attendance_date)) ?></small></td>
                <td>
                    <div class="font-weight-600"><?= esc($a->employee_name) ?></div>
                    <small class="text-muted"><?= esc($a->code) ?></small>
                </td>
                <td>
                    <?php if ($a->shift_name): ?>
                    <span class="badge badge-secondary"><?= esc($a->shift_name) ?></span>
                    <small class="text-muted d-block"><?= $a->shift_time_in ? substr($a->shift_time_in,0,5).' - '.substr($a->shift_time_out,0,5) : '' ?></small>
                    <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                </td>
                <td>
                    <?php if ($a->time_in): ?>
                    <span class="font-weight-600"><?= substr($a->time_in, 0, 5) ?></span>
                    <?php if ($a->late_in > 0): ?><small class="text-danger d-block"><i class="fas fa-exclamation-circle"></i> +<?= $a->late_in ?> mnt</small><?php endif; ?>
                    <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                </td>
                <td>
                    <?php if ($a->time_out): ?>
                    <span class="font-weight-600"><?= substr($a->time_out, 0, 5) ?></span>
                    <?php if ($a->early_out > 0): ?><small class="text-warning d-block">-<?= $a->early_out ?> mnt</small><?php endif; ?>
                    <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                </td>
                <td><?= $a->late_in > 0 ? '<span class="text-danger font-weight-600">'.$a->late_in.' mnt</span>' : '-' ?></td>
                <td><?= $a->overtime > 0 ? '<span class="text-primary font-weight-600">'.$a->overtime.' mnt</span>' : '-' ?></td>
                <td><span class="badge-status badge-<?= $a->status ?>"><?= $a->status ?></span></td>
                <td>
                    <?php $src_colors = ['manual'=>'secondary','upload'=>'info','api'=>'warning']; ?>
                    <span class="badge badge-<?= $src_colors[$a->source] ?? 'secondary' ?>"><?= $a->source ?></span>
                </td>
                <td>
                    <a href="<?= site_url('attendance/edit/' . $a->id) ?>" class="btn btn-sm btn-warning btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
                    <a href="<?= site_url('attendance/delete/' . $a->id) ?>" class="btn btn-sm btn-danger btn-icon btn-delete" title="Hapus"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="11" class="text-center py-5">
                <div class="empty-state"><i class="fas fa-calendar-times"></i><p>Tidak ada data absensi untuk periode ini.</p></div>
            </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
