<div class="page-header">
    <div>
        <h4><i class="fas fa-file-invoice-dollar mr-2 text-primary"></i>Laporan Payroll</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Laporan Payroll</li></ol></nav>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" action="<?= site_url('report/payroll') ?>" class="d-flex align-items-end flex-wrap w-100 gap-2">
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
            <a href="<?= site_url('report/download_payroll?month='.$month.'&year='.$year) ?>" class="btn btn-success d-block">
                <i class="fas fa-file-excel mr-1"></i> Download CSV
            </a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-table header-icon mr-1"></i> Laporan Payroll <?= $months[$month] ?> <?= $year ?></div>
    <div class="table-responsive">
        <table class="table table-hover datatable mb-0">
            <thead>
                <tr>
                    <th>No</th><th>NIK</th><th>Nama</th><th>Grade</th>
                    <th class="text-right">Gaji Pokok</th>
                    <th class="text-right">Tunjangan</th>
                    <th class="text-right">Lembur</th>
                    <th class="text-right">Potongan</th>
                    <th class="text-right">Gaji Bersih</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($payrolls)): $no=1; foreach ($payrolls as $p): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><code><?= esc($p->code) ?></code></td>
                <td><?= esc($p->name) ?></td>
                <td><span class="badge badge-info"><?= esc($p->grade_name ?? '-') ?></span></td>
                <td class="text-right">Rp <?= number_format($p->basic_salary,0,',','.') ?></td>
                <td class="text-right">Rp <?= number_format($p->meal_allowance+$p->transport_allowance,0,',','.') ?></td>
                <td class="text-right">Rp <?= number_format($p->overtime_pay,0,',','.') ?></td>
                <td class="text-right text-danger">Rp <?= number_format($p->late_deduction+$p->absent_deduction+$p->bpjs_tk_deduction+$p->bpjs_kes_deduction+$p->tax_deduction,0,',','.') ?></td>
                <td class="text-right"><strong class="text-success">Rp <?= number_format($p->net_salary,0,',','.') ?></strong></td>
                <td><span class="badge-status badge-<?= $p->status ?>"><?= ucfirst($p->status) ?></span></td>
                <td><a href="<?= site_url('payroll/slip/'.$p->id) ?>" class="btn btn-sm btn-info btn-icon"><i class="fas fa-file-invoice"></i></a></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="11" class="text-center py-4 text-muted">Belum ada data payroll untuk periode ini.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
