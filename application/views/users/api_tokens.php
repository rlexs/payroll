<div class="page-header">
    <div>
        <h4><i class="fas fa-key mr-2 text-primary"></i>API Tokens</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= site_url('users') ?>">Pengguna</a></li>
            <li class="breadcrumb-item active">API Tokens</li>
        </ol></nav>
    </div>
    <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-plus header-icon mr-1"></i> Buat Token Baru</div>
            <div class="card-body">
                <?= form_open('users/token_create') ?>
                <div class="form-group">
                    <label>Nama Token <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Contoh: Mesin Absensi Lantai 1">
                    <small class="text-muted">Nama deskriptif untuk mengidentifikasi token ini</small>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-plus-circle mr-1"></i> Generate Token
                </button>
                <?= form_close() ?>

                <div class="alert alert-warning mt-3 py-2" style="font-size:12px">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Token hanya ditampilkan sekali saat dibuat. Simpan token dengan aman!
                </div>
            </div>
        </div>

        <!-- API Usage Guide -->
        <div class="card mt-3">
            <div class="card-header"><i class="fas fa-book header-icon mr-1"></i> Cara Penggunaan API</div>
            <div class="card-body" style="font-size:12px">
                <p class="font-weight-bold">Sertakan token di setiap request:</p>
                <pre style="background:#1e1e1e;color:#d4d4d4;padding:10px;border-radius:8px;font-size:11px">
// Header
X-API-Token: {your_token}

// atau Query String
?token={your_token}
                </pre>
                <hr>
                <p class="font-weight-bold mb-1">Contoh Clock In:</p>
                <pre style="background:#1e1e1e;color:#d4d4d4;padding:10px;border-radius:8px;font-size:11px">
POST /api/clock
{
  "emp_code": "EMP001",
  "type": "in",
  "datetime": "2024-01-15 07:02:00"
}
                </pre>
                <hr>
                <p class="font-weight-bold mb-1">Contoh Clock Out:</p>
                <pre style="background:#1e1e1e;color:#d4d4d4;padding:10px;border-radius:8px;font-size:11px">
POST /api/clock
{
  "emp_code": "EMP001",
  "type": "out",
  "datetime": "2024-01-15 15:08:00"
}
                </pre>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-list header-icon mr-1"></i> Daftar API Token</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Token</th>
                            <th>Status</th>
                            <th>Last Used</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($tokens)): $no=1; foreach ($tokens as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="font-weight-600"><?= esc($t->name) ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <code id="token_<?= $t->id ?>" style="font-size:11px;background:#f8f9fa;padding:4px 8px;border-radius:4px;word-break:break-all">
                                    <?= substr($t->token, 0, 12) ?>...<?= substr($t->token, -6) ?>
                                </code>
                                <button class="btn btn-sm btn-outline-secondary btn-icon"
                                        onclick="copyToken('<?= $t->token ?>')" title="Copy Token">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <span class="badge-status <?= $t->active ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $t->active ? 'Aktif' : 'Non-Aktif' ?>
                            </span>
                        </td>
                        <td><small class="text-muted"><?= $t->last_used ? date('d/m/Y H:i', strtotime($t->last_used)) : 'Belum digunakan' ?></small></td>
                        <td><small class="text-muted"><?= date('d/m/Y', strtotime($t->created_at)) ?></small></td>
                        <td>
                            <a href="<?= site_url('users/token_delete/'.$t->id) ?>" class="btn btn-sm btn-danger btn-icon btn-delete" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada API token.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Endpoint Reference -->
        <div class="card mt-3">
            <div class="card-header"><i class="fas fa-plug header-icon mr-1"></i> Referensi Endpoint API</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0" style="font-size:12px">
                    <thead>
                        <tr><th>Method</th><th>Endpoint</th><th>Parameter</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge badge-success">GET</span></td>
                            <td><code><?= site_url('api/employee') ?></code></td>
                            <td><small>limit, offset, search, active</small></td>
                            <td>List semua karyawan</td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-primary">POST</span></td>
                            <td><code><?= site_url('api/employee') ?></code></td>
                            <td><small>JSON body</small></td>
                            <td>Tambah karyawan baru</td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-primary">POST</span></td>
                            <td><code><?= site_url('api/employee_batch') ?></code></td>
                            <td><small>{employees: [...]}</small></td>
                            <td>Import batch karyawan</td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-success">GET</span></td>
                            <td><code><?= site_url('api/attendance') ?></code></td>
                            <td><small>month, year, employee_id, date</small></td>
                            <td>List data absensi</td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-primary">POST</span></td>
                            <td><code><?= site_url('api/attendance') ?></code></td>
                            <td><small>JSON body / {attendance: [...]}</small></td>
                            <td>Input absensi (single/batch)</td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-primary">POST</span></td>
                            <td><code><?= site_url('api/clock') ?></code></td>
                            <td><small>emp_code, type, datetime</small></td>
                            <td>Clock in/out mesin absensi</td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-success">GET</span></td>
                            <td><code><?= site_url('api/employee/{id}') ?></code></td>
                            <td><small>id (path)</small></td>
                            <td>Detail satu karyawan</td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-warning">PUT</span></td>
                            <td><code><?= site_url('api/employee/{id}') ?></code></td>
                            <td><small>JSON body</small></td>
                            <td>Update data karyawan</td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-danger">DELETE</span></td>
                            <td><code><?= site_url('api/employee/{id}') ?></code></td>
                            <td><small>id (path)</small></td>
                            <td>Hapus karyawan</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function copyToken(token) {
    navigator.clipboard.writeText(token).then(function() {
        // Show toast
        var toast = $('<div class="alert alert-success" style="position:fixed;top:20px;right:20px;z-index:9999;padding:10px 20px;border-radius:8px;font-size:13px"><i class="fas fa-check-circle mr-2"></i>Token berhasil disalin!</div>');
        $('body').append(toast);
        setTimeout(function() { toast.fadeOut(function() { toast.remove(); }); }, 2000);
    });
}
</script>
