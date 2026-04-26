<div class="page-header">
    <div>
        <h4><i class="fas fa-chart-bar mr-2 text-primary"></i>Laporan</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Laporan</li></ol></nav>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100" style="border-left:4px solid #2557a7">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:50px;height:50px;background:#e3f0ff;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-right:14px">
                        <i class="fas fa-calendar-check text-primary" style="font-size:22px"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Laporan Absensi Per Karyawan</h6>
                        <small class="text-muted">Detail harian per individu</small>
                    </div>
                </div>
                <p style="font-size:13px;color:#666">Lihat rekap absensi harian satu karyawan dalam satu periode bulan. Tampilkan jam masuk, keluar, keterlambatan, dan overtime.</p>
                <a href="<?= site_url('report/attendance') ?>" class="btn btn-primary btn-block">
                    <i class="fas fa-eye mr-1"></i> Buka Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100" style="border-left:4px solid #43a047">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:50px;height:50px;background:#e8f5e9;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-right:14px">
                        <i class="fas fa-users text-success" style="font-size:22px"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Rekap Absensi Semua Karyawan</h6>
                        <small class="text-muted">Summary seluruh karyawan</small>
                    </div>
                </div>
                <p style="font-size:13px;color:#666">Tampilkan rekap absensi seluruh karyawan dalam satu periode. Export ke CSV/Excel untuk kebutuhan HR dan manajemen.</p>
                <a href="<?= site_url('report/attendance') ?>" class="btn btn-success btn-block">
                    <i class="fas fa-eye mr-1"></i> Buka Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100" style="border-left:4px solid #f57c00">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:50px;height:50px;background:#fff8e1;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-right:14px">
                        <i class="fas fa-money-check-alt text-warning" style="font-size:22px"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Laporan Payroll</h6>
                        <small class="text-muted">Rekap penggajian bulanan</small>
                    </div>
                </div>
                <p style="font-size:13px;color:#666">Laporan penggajian seluruh karyawan per periode. Menampilkan gaji pokok, tunjangan, potongan, dan gaji bersih.</p>
                <a href="<?= site_url('report/payroll') ?>" class="btn btn-warning btn-block">
                    <i class="fas fa-eye mr-1"></i> Buka Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100" style="border-left:4px solid #c62828">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:50px;height:50px;background:#ffebee;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-right:14px">
                        <i class="fas fa-file-excel" style="font-size:22px;color:#c62828"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Export Absensi ke CSV</h6>
                        <small class="text-muted">Download langsung</small>
                    </div>
                </div>
                <p style="font-size:13px;color:#666">Download rekap absensi seluruh karyawan bulan ini dalam format CSV, siap dibuka di Excel atau Google Sheets.</p>
                <a href="<?= site_url('report/download_attendance?month='.date('m').'&year='.date('Y')) ?>" class="btn btn-danger btn-block">
                    <i class="fas fa-download mr-1"></i> Download CSV Bulan Ini
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100" style="border-left:4px solid #1565c0">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:50px;height:50px;background:#e3f2fd;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-right:14px">
                        <i class="fas fa-file-invoice-dollar" style="font-size:22px;color:#1565c0"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Export Payroll ke CSV</h6>
                        <small class="text-muted">Download langsung</small>
                    </div>
                </div>
                <p style="font-size:13px;color:#666">Download laporan payroll bulan ini dalam format CSV. Berisi komponen gaji lengkap termasuk tunjangan dan potongan.</p>
                <a href="<?= site_url('report/download_payroll?month='.date('m').'&year='.date('Y')) ?>" class="btn btn-primary btn-block">
                    <i class="fas fa-download mr-1"></i> Download CSV Bulan Ini
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100" style="border-left:4px solid #6a1b9a">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:50px;height:50px;background:#f3e5f5;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-right:14px">
                        <i class="fas fa-file-invoice" style="font-size:22px;color:#6a1b9a"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Slip Gaji Karyawan</h6>
                        <small class="text-muted">Print slip per karyawan</small>
                    </div>
                </div>
                <p style="font-size:13px;color:#666">Lihat dan cetak slip gaji individual karyawan. Tersedia setelah payroll diproses dan diapprove.</p>
                <a href="<?= site_url('payroll') ?>" class="btn btn-secondary btn-block" style="background:#6a1b9a;border-color:#6a1b9a">
                    <i class="fas fa-print mr-1"></i> Ke Halaman Payroll
                </a>
            </div>
        </div>
    </div>
</div>
