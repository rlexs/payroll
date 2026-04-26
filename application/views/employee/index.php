<div class="page-header">
    <div>
        <h4><i class="fas fa-users mr-2 text-primary"></i>Data Karyawan</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Karyawan</li></ol></nav>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url('employee/create') ?>" class="btn btn-primary mr-2">
            <i class="fas fa-plus mr-1"></i> Tambah
        </a>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="<?= site_url('employee/upload_form') ?>">
                    <i class="fas fa-file-upload mr-2 text-info"></i>Upload Excel/CSV
                </a>
                <a class="dropdown-item" href="<?= site_url('employee/download_template') ?>">
                    <i class="fas fa-file-download mr-2 text-success"></i>Download Template
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="fas fa-table header-icon mr-1"></i> Daftar Karyawan</span>
        <span class="badge badge-primary badge-pill"><?= count($employees) ?> Karyawan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0" id="empTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIK / Kode</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Grade</th>
                        <th>Lokasi</th>
                        <th>Vendor</th>
                        <th>Shift</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($employees)): $no = 1; foreach ($employees as $emp): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <code class="text-primary"><?= esc($emp->code) ?></code>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;border-radius:50%;background:#e3f0ff;color:#2557a7;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0">
                                <?= strtoupper(substr($emp->name, 0, 1)) ?>
                            </div>
                            <div>
                                <div class="font-weight-600"><?= esc($emp->name) ?></div>
                                <small class="text-muted"><?= esc($emp->email ?? '') ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= esc($emp->title_name ?? '-') ?></td>
                    <td><span class="badge badge-info"><?= esc($emp->grade_name ?? '-') ?></span></td>
                    <td><small><?= esc($emp->location_name ?? '-') ?></small></td>
                    <td><small><?= esc($emp->vendor_name ?? '-') ?></small></td>
                    <td><small><?= esc($emp->group_shift_name ?? '-') ?></small></td>
                    <td>
                        <span class="badge-status <?= $emp->active ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $emp->active ? 'Aktif' : 'Non-Aktif' ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= site_url('employee/edit/' . $emp->id) ?>" class="btn btn-sm btn-warning btn-icon" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= site_url('employee/toggle_active/' . $emp->id) ?>" class="btn btn-sm btn-<?= $emp->active ? 'secondary' : 'success' ?> btn-icon" title="<?= $emp->active ? 'Nonaktifkan' : 'Aktifkan' ?>">
                            <i class="fas fa-<?= $emp->active ? 'toggle-off' : 'toggle-on' ?>"></i>
                        </a>
                        <a href="<?= site_url('employee/delete/' . $emp->id) ?>" class="btn btn-sm btn-danger btn-icon btn-delete" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="10" class="text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>Belum ada data karyawan.<br>
                        <a href="<?= site_url('employee/create') ?>">Tambah karyawan pertama</a></p>
                    </div>
                </td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
