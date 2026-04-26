<div class="page-header">
    <div>
        <h4><i class="fas fa-cog mr-2 text-primary"></i><?= $title ?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item active"><?= $label ?></li>
        </ol></nav>
    </div>
</div>

<div class="row">
    <!-- ADD FORM -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-plus header-icon mr-1"></i> Tambah <?= $label ?></div>
            <div class="card-body">
                <?= form_open($url_prefix . '/create') ?>
                <?php if ($table !== 'm_group_shift'): ?>
                <div class="form-group">
                    <label>Kode <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" required placeholder="Kode singkat">
                </div>
                <?php endif; ?>
                <div class="form-group">
                    <label>Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Nama <?= $label ?>">
                </div>
                <?php if (!empty($extra_fields)): ?>
                    <?php foreach ($extra_fields as $f): ?>
                    <div class="form-group">
                        <label><?= $f['label'] ?></label>
                        <input type="<?= $f['type'] ?>" name="<?= $f['name'] ?>" class="form-control"
                               placeholder="<?= $f['label'] ?>"
                               <?= strpos($f['name'],'salary') !== false || strpos($f['name'],'allowance') !== false ? 'step="1000" min="0"' : '' ?>>
                        <?php if (strpos($f['name'],'salary') !== false || strpos($f['name'],'allowance') !== false): ?>
                        <small class="text-muted">Dalam Rupiah</small>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>

    <!-- LIST -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-list header-icon mr-1"></i> Daftar <?= $label ?></span>
                <span class="badge badge-primary badge-pill"><?= count($records) ?> data</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <?php if ($table !== 'm_group_shift'): ?><th>Kode</th><?php endif; ?>
                            <th>Nama</th>
                            <?php if (!empty($extra_fields)): ?>
                                <?php foreach ($extra_fields as $f): ?>
                                <th><?= $f['label'] ?></th>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($records)): $no=1; foreach ($records as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <?php if ($table !== 'm_group_shift'): ?><td><code><?= esc($r->code) ?></code></td><?php endif; ?>
                        <td class="font-weight-600"><?= esc($r->name) ?></td>
                        <?php if (!empty($extra_fields)): ?>
                            <?php foreach ($extra_fields as $f): ?>
                            <td>
                                <?php if (strpos($f['name'],'salary') !== false || strpos($f['name'],'allowance') !== false): ?>
                                Rp <?= number_format($r->{$f['name']} ?? 0, 0, ',', '.') ?>
                                <?php else: ?>
                                <?= esc($r->{$f['name']} ?? '-') ?>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <td>
                            <a href="<?= site_url($url_prefix . '/edit/' . $r->id) ?>" class="btn btn-sm btn-warning btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= site_url($url_prefix . '/delete/' . $r->id) ?>" class="btn btn-sm btn-danger btn-icon btn-delete" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="10" class="text-center py-4 text-muted">Belum ada data.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
