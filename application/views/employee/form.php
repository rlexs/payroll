<?php $is_edit = isset($employee); ?>
<div class="page-header">
    <div>
        <h4><i class="fas fa-<?= $is_edit ? 'edit' : 'user-plus' ?> mr-2 text-primary"></i><?= $title ?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= site_url('employee') ?>">Karyawan</a></li>
            <li class="breadcrumb-item active"><?= $is_edit ? 'Edit' : 'Tambah' ?></li>
        </ol></nav>
    </div>
    <a href="<?= site_url('employee') ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<?= form_open_multipart($is_edit ? 'employee/update/' . $employee->id : 'employee/store') ?>

<div class="row">
    <!-- Data Pribadi -->
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-id-card header-icon mr-1"></i> Data Pribadi</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>NIK / Kode Karyawan <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" value="<?= esc($employee->code ?? $masters['next_code'] ?? '') ?>" required placeholder="Contoh: EMP001">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?= esc($employee->name ?? '') ?>" required placeholder="Nama sesuai KTP">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="gender_id" class="form-control select2">
                                <option value="">-- Pilih --</option>
                                <?php foreach ($masters['genders'] as $g): ?>
                                <option value="<?= $g->id ?>" <?= isset($employee) && $employee->gender_id == $g->id ? 'selected' : '' ?>>
                                    <?= esc($g->name) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="place_of_birth" class="form-control" value="<?= esc($employee->place_of_birth ?? '') ?>" placeholder="Kota lahir">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="text" name="birth_date" class="form-control datepicker" value="<?= $employee->birth_date ?? '' ?>" placeholder="YYYY-MM-DD">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Agama</label>
                            <select name="religion_id" class="form-control select2">
                                <option value="">-- Pilih --</option>
                                <?php foreach ($masters['religions'] as $r): ?>
                                <option value="<?= $r->id ?>" <?= isset($employee) && $employee->religion_id == $r->id ? 'selected' : '' ?>>
                                    <?= esc($r->name) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>No. KTP</label>
                            <input type="text" name="ktp" class="form-control" value="<?= esc($employee->ktp ?? '') ?>" maxlength="16" placeholder="16 digit NIK">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tanggal Bergabung</label>
                            <input type="text" name="join_date" class="form-control datepicker" value="<?= $employee->join_date ?? '' ?>" placeholder="YYYY-MM-DD">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alamat -->
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-map-marker-alt header-icon mr-1"></i> Alamat</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Alamat 1</label>
                            <input type="text" name="address1" class="form-control" value="<?= esc($address->address1 ?? '') ?>" placeholder="Jl., No., RT/RW">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Alamat 2</label>
                            <input type="text" name="address2" class="form-control" value="<?= esc($address->address2 ?? '') ?>" placeholder="Kelurahan, Kecamatan">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Kota</label>
                            <input type="text" name="city" class="form-control" value="<?= esc($address->city ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Provinsi</label>
                            <input type="text" name="province" class="form-control" value="<?= esc($address->province ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Kode Pos</label>
                            <input type="text" name="postal_code" class="form-control" value="<?= esc($address->postal_code ?? '') ?>" maxlength="5">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kontak -->
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-phone header-icon mr-1"></i> Kontak</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Telepon 1</label>
                            <input type="text" name="phone1" class="form-control" value="<?= esc($employee->phone1 ?? '') ?>" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Telepon 2</label>
                            <input type="text" name="phone2" class="form-control" value="<?= esc($employee->phone2 ?? '') ?>" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= esc($employee->email ?? '') ?>" placeholder="email@domain.com">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="col-lg-4">
        <!-- Foto -->
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-camera header-icon mr-1"></i> Foto Karyawan</div>
            <div class="card-body text-center">
                <div id="photoPreview" style="width:120px;height:120px;border-radius:50%;background:#e3f0ff;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;overflow:hidden;border:3px solid #2557a7">
                    <?php if (isset($employee) && $employee->photo): ?>
                    <img src="<?= base_url('uploads/photos/' . $employee->photo) ?>" style="width:100%;height:100%;object-fit:cover">
                    <?php else: ?>
                    <i class="fas fa-user" style="font-size:40px;color:#2557a7"></i>
                    <?php endif; ?>
                </div>
                <input type="file" name="photo" id="photoInput" class="form-control-file" accept="image/*" onchange="previewPhoto(this)">
                <small class="text-muted">JPG/PNG, max 2MB</small>
            </div>
        </div>

        <!-- Jabatan & Penggajian -->
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-briefcase header-icon mr-1"></i> Jabatan & Penggajian</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Grade / Golongan</label>
                    <select name="grade_id" class="form-control select2">
                        <option value="">-- Pilih Grade --</option>
                        <?php foreach ($masters['grades'] as $g): ?>
                        <option value="<?= $g->id ?>" <?= isset($employee) && $employee->grade_id == $g->id ? 'selected' : '' ?>
                            data-basic="<?= $g->basic_salary ?>" data-meal="<?= $g->meal_allowance ?>" data-transport="<?= $g->transport_allowance ?>">
                            <?= esc($g->name) ?> - <?= esc($g->code) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="gradeInfo" class="alert alert-info py-2 px-3" style="font-size:12px;display:none">
                    <strong>Info Grade:</strong><br>
                    Gaji Pokok: <span id="infoBasic">-</span><br>
                    Tunjangan Makan: <span id="infoMeal">-</span>/hari<br>
                    Tunjangan Transport: <span id="infoTransport">-</span>/hari
                </div>
                <div class="form-group">
                    <label>Jabatan</label>
                    <select name="title_id" class="form-control select2">
                        <option value="">-- Pilih Jabatan --</option>
                        <?php foreach ($masters['titles'] as $t): ?>
                        <option value="<?= $t->id ?>" <?= isset($employee) && $employee->title_id == $t->id ? 'selected' : '' ?>><?= esc($t->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Lokasi Kerja</label>
                    <select name="work_location_id" class="form-control select2">
                        <option value="">-- Pilih Lokasi --</option>
                        <?php foreach ($masters['work_locations'] as $wl): ?>
                        <option value="<?= $wl->id ?>" <?= isset($employee) && $employee->work_location_id == $wl->id ? 'selected' : '' ?>><?= esc($wl->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Vendor / Outsourcing</label>
                    <select name="vendor_id" class="form-control select2">
                        <option value="">-- Pilih Vendor --</option>
                        <?php foreach ($masters['vendors'] as $v): ?>
                        <option value="<?= $v->id ?>" <?= isset($employee) && $employee->vendor_id == $v->id ? 'selected' : '' ?>><?= esc($v->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Group Shift</label>
                    <select name="group_shift" class="form-control select2">
                        <option value="">-- Pilih Group --</option>
                        <?php foreach ($masters['group_shifts'] as $gs): ?>
                        <option value="<?= $gs->id ?>" <?= isset($employee) && $employee->group_shift == $gs->id ? 'selected' : '' ?>><?= esc($gs->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- BPJS & Status -->
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-shield-alt header-icon mr-1"></i> BPJS & Status</div>
            <div class="card-body">
                <div class="form-group">
                    <label>No. BPJS Ketenagakerjaan</label>
                    <input type="text" name="bpjs_tk" class="form-control" value="<?= esc($employee->bpjs_tk ?? '') ?>" placeholder="No BPJS TK">
                </div>
                <div class="form-group">
                    <label>No. BPJS Kesehatan</label>
                    <input type="text" name="bpjs_kes" class="form-control" value="<?= esc($employee->bpjs_kes ?? '') ?>" placeholder="No BPJS Kes">
                </div>
                <div class="form-group">
                    <label>Status Karyawan</label>
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="activeSwitch" name="active" value="1" <?= !isset($employee) || $employee->active ? 'checked' : '' ?>>
                        <label class="custom-control-label" for="activeSwitch">Karyawan Aktif</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-block mr-2">
                <i class="fas fa-save mr-1"></i> <?= $is_edit ? 'Update' : 'Simpan' ?>
            </button>
            <a href="<?= site_url('employee') ?>" class="btn btn-outline-secondary btn-block">
                <i class="fas fa-times mr-1"></i> Batal
            </a>
        </div>
    </div>
</div>
<?= form_close() ?>

<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#photoPreview').html('<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:cover">');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

$('select[name="grade_id"]').change(function() {
    var opt = $(this).find('option:selected');
    if (opt.val()) {
        $('#infoBasic').text('Rp ' + parseInt(opt.data('basic')).toLocaleString('id-ID'));
        $('#infoMeal').text('Rp ' + parseInt(opt.data('meal')).toLocaleString('id-ID'));
        $('#infoTransport').text('Rp ' + parseInt(opt.data('transport')).toLocaleString('id-ID'));
        $('#gradeInfo').show();
    } else {
        $('#gradeInfo').hide();
    }
}).trigger('change');
</script>
