<div class="page-header">
    <div>
        <h4><i class="fas fa-money-check-alt mr-2 text-primary"></i>Proses Payroll</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Payroll</li></ol></nav>
    </div>
</div>

<!-- Period Selector & Generate -->
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <form method="GET" class="d-flex align-items-center gap-2 mr-4">
                <label class="mb-0 font-weight-bold mr-2">Periode:</label>
                <select name="month" class="form-control" style="width:130px">
                    <?php for ($m=1; $m<=12; $m++): ?>
                    <option value="<?= str_pad($m,2,'0',STR_PAD_LEFT) ?>" <?= $month == str_pad($m,2,'0',STR_PAD_LEFT) ? 'selected' : '' ?>>
                        <?= date('F', mktime(0,0,0,$m,1)) ?>
                    </option>
                    <?php endfor; ?>
                </select>
                <select name="year" class="form-control" style="width:100px">
                    <?php for ($y=date('Y')-2; $y<=date('Y')+1; $y++): ?>
                    <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn btn-secondary ml-2"><i class="fas fa-search mr-1"></i>Tampilkan</button>
            </form>

            <form method="POST" action="<?= site_url('payroll/generate') ?>" class="d-flex align-items-center">
                <?= csrf_field() ?>
                <input type="hidden" name="month" value="<?= $month ?>">
                <input type="hidden" name="year" value="<?= $year ?>">
                <button type="submit" class="btn btn-warning mr-2" onclick="return confirm('Generate payroll untuk periode ini? Data yang sudah ada akan diupdate.')">
                    <i class="fas fa-calculator mr-1"></i> Generate Payroll
                </button>
            </form>

            <form method="POST" action="<?= site_url('payroll/approve_all') ?>" class="d-flex align-items-center">
                <?= csrf_field() ?>
                <input type="hidden" name="month" value="<?= $month ?>">
                <input type="hidden" name="year" value="<?= $year ?>">
                <button type="submit" class="btn btn-success mr-2" onclick="return confirm('Approve semua payroll draft?')">
                    <i class="fas fa-check-double mr-1"></i> Approve Semua
                </button>
            </form>

            <a href="<?= site_url('report/download_payroll?month='.$month.'&year='.$year) ?>" class="btn btn-info">
                <i class="fas fa-file-excel mr-1"></i> Export CSV
            </a>
        </div>
    </div>
</div>

<!-- Summary -->
<?php if ($summary && $summary->total_emp > 0): ?>
<div class="row mb-3">
    <div class="col-md-3">
        <div class="card text-center p-3 border-left border-primary" style="border-left-width:4px!important">
            <div class="h5 text-primary mb-0"><?= $summary->total_emp ?></div>
            <small class="text-muted">Total Karyawan</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 border-left border-success" style="border-left-width:4px!important">
            <div class="h5 text-success mb-0">Rp <?= number_format($summary->total_gross, 0, ',', '.') ?></div>
            <small class="text-muted">Total Gaji Kotor</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 border-left border-info" style="border-left-width:4px!important">
            <div class="h5 text-info mb-0">Rp <?= number_format($summary->total_net, 0, ',', '.') ?></div>
            <small class="text-muted">Total Gaji Bersih</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 border-left border-warning" style="border-left-width:4px!important">
            <div class="h5 text-warning mb-0">Rp <?= number_format(($summary->total_bpjs_tk + $summary->total_bpjs_kes + $summary->total_tax), 0, ',', '.') ?></div>
            <small class="text-muted">Total Potongan</small>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-table header-icon mr-1"></i> Payroll <?= date('F', mktime(0,0,0,$month,1)) ?> <?= $year ?></span>
        <span class="badge badge-primary badge-pill"><?= count($payrolls) ?> karyawan</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover datatable mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Grade</th>
                    <th class="text-right">Hadir</th>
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
                <td class="text-center">
                    <span class="text-success font-weight-bold"><?= $p->present_days ?></span>/<?= $p->work_days ?>
                    <?php if ($p->absent_days > 0): ?><small class="text-danger d-block">-<?= $p->absent_days ?> alpha</small><?php endif; ?>
                </td>
                <td class="text-right">Rp <?= number_format($p->basic_salary, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($p->meal_allowance + $p->transport_allowance, 0, ',', '.') ?></td>
                <td class="text-right">
                    <?= $p->overtime_pay > 0 ? 'Rp '.number_format($p->overtime_pay, 0, ',', '.') : '-' ?>
                    <?php if ($p->overtime_total > 0): ?><small class="text-primary d-block"><?= $p->overtime_total ?> mnt</small><?php endif; ?>
                </td>
                <td class="text-right text-danger">
                    Rp <?= number_format($p->late_deduction + $p->absent_deduction + $p->bpjs_tk_deduction + $p->bpjs_kes_deduction + $p->tax_deduction, 0, ',', '.') ?>
                </td>
                <td class="text-right">
                    <strong class="text-success">Rp <?= number_format($p->net_salary, 0, ',', '.') ?></strong>
                </td>
                <td><span class="badge-status badge-<?= $p->status ?>"><?= ucfirst($p->status) ?></span></td>
                <td>
                    <a href="<?= site_url('payroll/slip/' . $p->id) ?>" class="btn btn-sm btn-info btn-icon" title="Slip Gaji">
                        <i class="fas fa-file-invoice"></i>
                    </a>
                    <?php if ($p->status == 'draft'): ?>
                    <a href="<?= site_url('payroll/approve/' . $p->id) ?>" class="btn btn-sm btn-success btn-icon" title="Approve">
                        <i class="fas fa-check"></i>
                    </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="12" class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-money-check-alt"></i>
                    <p>Belum ada data payroll untuk periode ini.<br>Klik <strong>"Generate Payroll"</strong> untuk memproses.</p>
                </div>
            </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
