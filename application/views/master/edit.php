<div class="page-header">
    <div>
        <h4><i class="fas fa-edit mr-2 text-primary"></i>Edit <?= $label ?></h4>
    </div>
    <a href="<?= site_url($url_prefix) ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-edit header-icon mr-1"></i> Form Edit <?= $label ?></div>
            <div class="card-body">
                <?= form_open($url_prefix . '/update/' . $record->id) ?>
                <?php if (!isset($extra_fields) || !in_array('description', array_column($extra_fields ?? [], 'name'))): ?>
                <?php if (isset($record->code)): ?>
                <div class="form-group">
                    <label>Kode <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" value="<?= esc($record->code) ?>" required>
                </div>
                <?php endif; ?>
                <?php endif; ?>
                <div class="form-group">
                    <label>Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= esc($record->name) ?>" required>
                </div>
                <?php if (!empty($extra_fields)): ?>
                    <?php foreach ($extra_fields as $f): ?>
                    <div class="form-group">
                        <label><?= $f['label'] ?></label>
                        <input type="<?= $f['type'] ?>" name="<?= $f['name'] ?>" class="form-control"
                               value="<?= esc($record->{$f['name']} ?? '') ?>"
                               <?= strpos($f['name'],'salary') !== false || strpos($f['name'],'allowance') !== false ? 'step="1000" min="0"' : '' ?>>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-save mr-1"></i> Update</button>
                    <a href="<?= site_url($url_prefix) ?>" class="btn btn-outline-secondary"><i class="fas fa-times mr-1"></i> Batal</a>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
