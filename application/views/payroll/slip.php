<div class="page-header">
    <div>
        <h4><i class="fas fa-file-invoice-dollar mr-2 text-primary"></i>Slip Gaji</h4>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary mr-2" onclick="window.print()"><i class="fas fa-print mr-1"></i> Cetak</button>
        <a href="<?= site_url('payroll') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" id="slipCard">
            <!-- Header Slip -->
            <div class="card-body border-bottom pb-3" style="background:linear-gradient(135deg,#1a3a5c,#2557a7);border-radius:12px 12px 0 0;color:white">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div style="width:48px;height:48px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div>
                                <h5 class="mb-0" style="font-weight:800">SLIP GAJI KARYAWAN</h5>
                                <small style="opacity:.8">Payroll System</small>
                            </div>
                        </div>
                        <div style="font-size:13px;opacity:.85">
                            Periode: <strong><?= date('F Y', mktime(0,0,0,$payroll->period_month,1,$payroll->period_year)) ?></strong>
                        </div>
                    </div>
                    <div class="text-right">
                        <div style="background:rgba(255,255,255,0.15);border-radius:8px;padding:10px 16px;font-size:13px">
                            No. Slip: <strong>SL-<?= $payroll->period_year ?><?= str_pad($payroll->period_month,2,'0',STR_PAD_LEFT) ?>-<?= str_pad($payroll->id,4,'0',STR_PAD_LEFT) ?></strong>
                        </div>
                        <div class="mt-2">
                            <span style="background:<?= $payroll->status=='paid'?'#43a047':($payroll->status=='approved'?'#1e88e5':'#e65100') ?>;color:white;padding:4px 12px;border-radius:20px;font-size:12px">
                                <?= strtoupper($payroll->status) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Employee Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-primary font-weight-bold mb-2"><i class="fas fa-user mr-1"></i>Data Karyawan</h6>
                        <table style="font-size:13px;width:100%">
                            <tr><td style="width:110px;color:#888">NIK</td><td>: <strong><?= esc($payroll->code) ?></strong></td></tr>
                            <tr><td style="color:#888">Nama</td><td>: <strong><?= esc($payroll->name) ?></strong></td></tr>
                            <tr><td style="color:#888">Jabatan</td><td>: <?= esc($payroll->title_name ?? '-') ?></td></tr>
                            <tr><td style="color:#888">Grade</td><td>: <?= esc($payroll->grade_name ?? '-') ?></td></tr>
                            <tr><td style="color:#888">Lokasi</td><td>: <?= esc($payroll->location_name ?? '-') ?></td></tr>
                            <tr><td style="color:#888">Vendor</td><td>: <?= esc($payroll->vendor_name ?? '-') ?></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary font-weight-bold mb-2"><i class="fas fa-calendar mr-1"></i>Rekap Kehadiran</h6>
                        <table style="font-size:13px;width:100%">
                            <tr><td style="width:140px;color:#888">Hari Kerja</td><td>: <strong><?= $payroll->work_days ?> hari</strong></td></tr>
                            <tr><td style="color:#888">Hadir</td><td>: <span class="text-success font-weight-bold"><?= $payroll->present_days ?> hari</span></td></tr>
                            <tr><td style="color:#888">Alpha</td><td>: <span class="text-danger"><?= $payroll->absent_days ?> hari</span></td></tr>
                            <tr><td style="color:#888">Sakit</td><td>: <?= $payroll->sick_days ?> hari</td></tr>
                            <tr><td style="color:#888">Izin</td><td>: <?= $payroll->leave_days ?> hari</td></tr>
                            <tr><td style="color:#888">Total Terlambat</td><td>: <span class="text-danger"><?= $payroll->late_total ?> menit</span></td></tr>
                            <tr><td style="color:#888">Total Overtime</td><td>: <span class="text-primary"><?= $payroll->overtime_total ?> menit</span></td></tr>
                        </table>
                    </div>
                </div>

                <!-- Salary Breakdown -->
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success font-weight-bold mb-2"><i class="fas fa-plus-circle mr-1"></i>Pendapatan</h6>
                        <table class="table table-sm" style="font-size:13px">
                            <tr><td>Gaji Pokok</td><td class="text-right">Rp <?= number_format($payroll->basic_salary, 0, ',', '.') ?></td></tr>
                            <tr><td>Tunjangan Makan</td><td class="text-right">Rp <?= number_format($payroll->meal_allowance, 0, ',', '.') ?></td></tr>
                            <tr><td>Tunjangan Transport</td><td class="text-right">Rp <?= number_format($payroll->transport_allowance, 0, ',', '.') ?></td></tr>
                            <tr><td>Upah Lembur</td><td class="text-right">Rp <?= number_format($payroll->overtime_pay, 0, ',', '.') ?></td></tr>
                            <tr class="font-weight-bold" style="border-top:2px solid #dee2e6">
                                <td>Total Bruto</td>
                                <td class="text-right text-success">Rp <?= number_format($payroll->gross_salary, 0, ',', '.') ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-danger font-weight-bold mb-2"><i class="fas fa-minus-circle mr-1"></i>Potongan</h6>
                        <table class="table table-sm" style="font-size:13px">
                            <tr><td>Potongan Terlambat</td><td class="text-right">Rp <?= number_format($payroll->late_deduction, 0, ',', '.') ?></td></tr>
                            <tr><td>Potongan Alpha</td><td class="text-right">Rp <?= number_format($payroll->absent_deduction, 0, ',', '.') ?></td></tr>
                            <tr><td>BPJS Ketenagakerjaan</td><td class="text-right">Rp <?= number_format($payroll->bpjs_tk_deduction, 0, ',', '.') ?></td></tr>
                            <tr><td>BPJS Kesehatan</td><td class="text-right">Rp <?= number_format($payroll->bpjs_kes_deduction, 0, ',', '.') ?></td></tr>
                            <tr><td>Pajak (PPh 21)</td><td class="text-right">Rp <?= number_format($payroll->tax_deduction, 0, ',', '.') ?></td></tr>
                            <tr class="font-weight-bold" style="border-top:2px solid #dee2e6">
                                <td>Total Potongan</td>
                                <td class="text-right text-danger">Rp <?= number_format($payroll->late_deduction + $payroll->absent_deduction + $payroll->bpjs_tk_deduction + $payroll->bpjs_kes_deduction + $payroll->tax_deduction, 0, ',', '.') ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Take Home Pay -->
                <div class="p-3 mt-2 rounded" style="background:linear-gradient(135deg,#e8f5e9,#f1f8e9);border:2px solid #81c784">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="font-weight-bold" style="font-size:14px;color:#2e7d32">GAJI BERSIH (TAKE HOME PAY)</div>
                            <small class="text-muted">Periode <?= date('F Y', mktime(0,0,0,$payroll->period_month,1,$payroll->period_year)) ?></small>
                        </div>
                        <div class="h4 mb-0 font-weight-bold text-success">
                            Rp <?= number_format($payroll->net_salary, 0, ',', '.') ?>
                        </div>
                    </div>
                </div>

                <!-- BPJS Numbers -->
                <?php if ($payroll->bpjs_tk || $payroll->bpjs_kes): ?>
                <div class="mt-3 p-3 rounded" style="background:#f8f9fa;font-size:12px">
                    <strong>Info BPJS:</strong>
                    <?php if ($payroll->bpjs_tk): ?>No. BPJS TK: <code><?= esc($payroll->bpjs_tk) ?></code><?php endif; ?>
                    <?php if ($payroll->bpjs_kes): ?>&nbsp;|&nbsp; No. BPJS Kes: <code><?= esc($payroll->bpjs_kes) ?></code><?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Signature -->
                <div class="row mt-4">
                    <div class="col-md-4 text-center">
                        <div style="border-bottom:1px solid #ccc;height:60px;margin-bottom:8px"></div>
                        <small class="text-muted">HRD Manager</small>
                    </div>
                    <div class="col-md-4 text-center">
                        <div style="border-bottom:1px solid #ccc;height:60px;margin-bottom:8px"></div>
                        <small class="text-muted">Finance Manager</small>
                    </div>
                    <div class="col-md-4 text-center">
                        <div style="border-bottom:1px solid #ccc;height:60px;margin-bottom:8px"></div>
                        <small class="text-muted">Karyawan Bersangkutan</small>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <small class="text-muted">Dicetak: <?= date('d/m/Y H:i:s') ?> | Dokumen ini dicetak secara otomatis oleh sistem</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    #sidebar, #topbar, .page-header .d-flex, nav[aria-label] { display: none !important; }
    #main-content { margin: 0 !important; padding: 0 !important; }
    .col-lg-8 { max-width: 100%; flex: 0 0 100%; }
    .card { box-shadow: none !important; border: 1px solid #ccc !important; }
}
</style>
