<div class="page-header">
    <div>
        <h4><i class="fas fa-user-shield mr-2 text-primary"></i>Manajemen Pengguna</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Pengguna</li></ol></nav>
    </div>
    <a href="<?= site_url('users/api_tokens') ?>" class="btn btn-outline-primary">
        <i class="fas fa-key mr-1"></i> API Tokens
    </a>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-user-plus header-icon mr-1"></i> Tambah Pengguna</div>
            <div class="card-body">
                <?= form_open('users/store') ?>
                <div class="form-group">
                    <label>Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="form-group">
                    <label>Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-control" required>
                        <option value="admin">Admin</option>
                        <option value="hr">HR</option>
                        <option value="finance">Finance</option>
                        <option value="viewer">Viewer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                    <small class="text-muted">Minimal 6 karakter</small>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i> Simpan</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-users header-icon mr-1"></i> Daftar Pengguna</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>No</th><th>Username</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($users)): $no=1; foreach ($users as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= esc($u->username) ?></strong></td>
                        <td><?= esc($u->name) ?></td>
                        <td><small><?= esc($u->email ?? '-') ?></small></td>
                        <td>
                            <?php $rc = ['admin'=>'danger','hr'=>'primary','finance'=>'success','viewer'=>'secondary']; ?>
                            <span class="badge badge-<?= $rc[$u->role] ?? 'secondary' ?>"><?= ucfirst($u->role) ?></span>
                        </td>
                        <td>
                            <span class="badge-status <?= $u->active ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $u->active ? 'Aktif' : 'Non-Aktif' ?>
                            </span>
                        </td>
                        <td><small class="text-muted"><?= $u->last_login ? date('d/m/Y H:i', strtotime($u->last_login)) : 'Belum login' ?></small></td>
                        <td>
                            <a href="<?= site_url('users/toggle/'.$u->id) ?>" class="btn btn-sm btn-<?= $u->active ? 'secondary' : 'success' ?> btn-icon" title="<?= $u->active ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                <i class="fas fa-<?= $u->active ? 'toggle-off' : 'toggle-on' ?>"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-warning btn-icon" title="Reset Password"
                                onclick="resetPassword(<?= $u->id ?>,'<?= esc($u->name) ?>')">
                                <i class="fas fa-key"></i>
                            </button>
                            <?php if ($u->id != $current_user->id): ?>
                            <a href="<?= site_url('users/delete/'.$u->id) ?>" class="btn btn-sm btn-danger btn-icon btn-delete" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Role Description -->
        <div class="card mt-3">
            <div class="card-header"><i class="fas fa-info-circle header-icon mr-1"></i> Hak Akses Role</div>
            <div class="card-body">
                <div class="row" style="font-size:13px">
                    <div class="col-md-3"><strong class="text-danger">Admin:</strong><br>Akses penuh ke semua fitur</div>
                    <div class="col-md-3"><strong class="text-primary">HR:</strong><br>Kelola karyawan & absensi</div>
                    <div class="col-md-3"><strong class="text-success">Finance:</strong><br>Proses & approve payroll</div>
                    <div class="col-md-3"><strong class="text-secondary">Viewer:</strong><br>Lihat laporan saja</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px;border:none">
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-key mr-2"></i>Reset Password</h5></div>
            <?= form_open('', ['id' => 'resetForm']) ?>
            <div class="modal-body">
                <p id="resetUserName" class="text-muted"></p>
                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="new_password" class="form-control" required minlength="6">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="fas fa-save mr-1"></i>Reset Password</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
function resetPassword(id, name) {
    $('#resetUserName').text('Reset password untuk: ' + name);
    $('#resetForm').attr('action', '<?= site_url('users/reset_password/') ?>' + id);
    $('#resetModal').modal('show');
}
</script>
