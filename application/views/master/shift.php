<div class="page-header">
    <div>
        <h4><i class="fas fa-clock mr-2 text-primary"></i>Master Shift</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item active">Shift</li></ol></nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="fas fa-plus header-icon mr-1"></i> Tambah Shift</div>
            <div class="card-body">
                <?= form_open('master/shift/create') ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Shift <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="Misal: Shift 1">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kode</label>
                            <input type="text" name="code" class="form-control" required placeholder="S1">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jam Masuk <span class="text-danger">*</span></label>
                            <input type="time" name="time_in" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jam Keluar <span class="text-danger">*</span></label>
                            <input type="time" name="time_out" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Toleransi Masuk (mnt)</label>
                            <input type="number" name="tolerance_in" class="form-control" value="15" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Toleransi Keluar (mnt)</label>
                            <input type="number" name="tolerance_out" class="form-control" value="15" min="0">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="crossMidnight" name="cross_midnight" value="1">
                                <label class="custom-control-label" for="crossMidnight">Melewati Tengah Malam (Shift Malam)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i> Simpan Shift</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-list header-icon mr-1"></i> Daftar Shift</span>
                <span class="badge badge-primary badge-pill"><?= count($shifts) ?> shift</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Toleransi</th>
                            <th>Lintas Malam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($shifts)): $no=1; foreach ($shifts as $s): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><code><?= esc($s->code) ?></code></td>
                        <td class="font-weight-600"><?= esc($s->name) ?></td>
                        <td><span class="badge badge-success"><?= substr($s->time_in,0,5) ?></span></td>
                        <td><span class="badge badge-danger"><?= substr($s->time_out,0,5) ?></span></td>
                        <td><small>Masuk: <?= $s->tolerance_in ?>m | Keluar: <?= $s->tolerance_out ?>m</small></td>
                        <td>
                            <?php if ($s->cross_midnight): ?>
                            <span class="badge badge-warning"><i class="fas fa-moon mr-1"></i>Ya</span>
                            <?php else: ?>
                            <span class="badge badge-light text-muted">Tidak</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= site_url('master/shift/delete/'.$s->id) ?>" class="btn btn-sm btn-danger btn-icon btn-delete" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data shift.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Shift Info -->
        <div class="card mt-3">
            <div class="card-header"><i class="fas fa-info-circle header-icon mr-1"></i> Konfigurasi Shift Default</div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="p-3 rounded" style="background:#e8f5e9">
                            <div class="font-weight-bold text-success" style="font-size:18px">07:00</div>
                            <small class="text-success">Shift 1 Masuk</small>
                            <div class="font-weight-bold text-danger" style="font-size:18px">15:00</div>
                            <small class="text-danger">Shift 1 Keluar</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded" style="background:#fff8e1">
                            <div class="font-weight-bold text-warning" style="font-size:18px">15:00</div>
                            <small class="text-warning">Shift 2 Masuk</small>
                            <div class="font-weight-bold text-danger" style="font-size:18px">23:00</div>
                            <small class="text-danger">Shift 2 Keluar</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded" style="background:#e3f2fd">
                            <div class="font-weight-bold text-info" style="font-size:18px">23:00</div>
                            <small class="text-info">Shift 3 Masuk</small>
                            <div class="font-weight-bold text-danger" style="font-size:18px">07:00</div>
                            <small class="text-danger">Shift 3 Keluar</small>
                            <div><span class="badge badge-warning mt-1">Lintas Malam</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
