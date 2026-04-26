<div class="page-header">
    <div>
        <h4><i class="fas fa-clipboard-list mr-2 text-primary"></i>Input Absensi Massal</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= site_url('attendance') ?>">Absensi</a></li>
            <li class="breadcrumb-item active">Input Massal</li>
        </ol></nav>
    </div>
    <a href="<?= site_url('attendance') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
</div>

<!-- Date selector -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="mb-0 mr-2 font-weight-bold">Tanggal:</label>
            <input type="text" name="date" class="form-control datepicker" value="<?= $date ?>" style="width:160px">
            <button type="submit" class="btn btn-primary ml-2"><i class="fas fa-search mr-1"></i>Pilih Tanggal</button>
            <span class="ml-3 text-muted"><i class="fas fa-info-circle mr-1"></i>
            <?= date('l, d F Y', strtotime($date)) ?>
            </span>
        </form>
    </div>
</div>

<?= form_open('attendance/batch_store') ?>
<input type="hidden" name="att_date" value="<?= $date ?>">

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users header-icon mr-1"></i> Daftar Karyawan - <?= date('d/m/Y', strtotime($date)) ?></span>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-success mr-2" onclick="setAllStatus('H')">
                <i class="fas fa-check-circle mr-1"></i> Semua Hadir
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger mr-2" onclick="setAllStatus('L')">
                <i class="fas fa-times-circle mr-1"></i> Semua Libur
            </button>
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="fas fa-save mr-1"></i> Simpan Semua
            </button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="batchTable">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>NIK</th>
                    <th>Nama Karyawan</th>
                    <th>Jabatan</th>
                    <th style="width:140px">Shift</th>
                    <th style="width:100px">Jam Masuk</th>
                    <th style="width:100px">Jam Keluar</th>
                    <th style="width:120px">Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($employees_attendance)): $no = 1; foreach ($employees_attendance as $emp): ?>
            <tr class="<?= $emp->status ? 'table-'.($emp->status=='H'?'success':($emp->status=='A'?'danger':($emp->status=='S'?'info':'light'))) : '' ?>">
                <td><?= $no++ ?></td>
                <td><code><?= esc($emp->code) ?></code></td>
                <td>
                    <div class="font-weight-600"><?= esc($emp->name) ?></div>
                    <small class="text-muted"><?= esc($emp->title_name ?? '') ?></small>
                </td>
                <td><small><?= esc($emp->title_name ?? '-') ?></small></td>
                <td>
                    <select name="employees[<?= $emp->employee_id ?>][shift_id]" class="form-control form-control-sm shift-select" style="font-size:12px">
                        <option value="">- Shift -</option>
                        <?php foreach ($shifts as $s): ?>
                        <option value="<?= $s->id ?>"
                            data-in="<?= substr($s->time_in,0,5) ?>"
                            data-out="<?= substr($s->time_out,0,5) ?>"
                            <?= $emp->shift_id == $s->id ? 'selected' : '' ?>>
                            <?= esc($s->name) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <input type="text" name="employees[<?= $emp->employee_id ?>][time_in]"
                        class="form-control form-control-sm time-in"
                        value="<?= $emp->time_in ? substr($emp->time_in,0,5) : '' ?>"
                        placeholder="HH:MM" style="font-size:12px;width:80px">
                </td>
                <td>
                    <input type="text" name="employees[<?= $emp->employee_id ?>][time_out]"
                        class="form-control form-control-sm time-out"
                        value="<?= $emp->time_out ? substr($emp->time_out,0,5) : '' ?>"
                        placeholder="HH:MM" style="font-size:12px;width:80px">
                </td>
                <td>
                    <select name="employees[<?= $emp->employee_id ?>][status]" class="form-control form-control-sm status-select" style="font-size:12px">
                        <option value="">-</option>
                        <option value="H" <?= $emp->status == 'H' ? 'selected' : '' ?>>H - Hadir</option>
                        <option value="A" <?= $emp->status == 'A' ? 'selected' : '' ?>>A - Alpha</option>
                        <option value="S" <?= $emp->status == 'S' ? 'selected' : '' ?>>S - Sakit</option>
                        <option value="I" <?= $emp->status == 'I' ? 'selected' : '' ?>>I - Izin</option>
                        <option value="L" <?= $emp->status == 'L' ? 'selected' : '' ?>>L - Libur</option>
                        <option value="OFF" <?= $emp->status == 'OFF' ? 'selected' : '' ?>>OFF</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="employees[<?= $emp->employee_id ?>][note]"
                        class="form-control form-control-sm"
                        value="<?= esc($emp->note ?? '') ?>"
                        placeholder="Ket..." style="font-size:12px">
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada karyawan aktif.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-body border-top text-right">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save mr-1"></i> Simpan Absensi
        </button>
    </div>
</div>
<?= form_close() ?>

<script>
function setAllStatus(status) {
    $('.status-select').val(status).trigger('change');
    if (status === 'H') {
        // Auto-fill shift time for all H
        $('.shift-select').each(function() {
            var opt = $(this).find('option:selected');
            if (opt.val()) {
                $(this).closest('tr').find('.time-in').val(opt.data('in'));
                $(this).closest('tr').find('.time-out').val(opt.data('out'));
            }
        });
    }
}

$(document).on('change', '.shift-select', function() {
    var opt = $(this).find('option:selected');
    var row = $(this).closest('tr');
    if (opt.val()) {
        row.find('.time-in').val(opt.data('in'));
        row.find('.time-out').val(opt.data('out'));
    }
});

$(document).on('change', '.status-select', function() {
    var row = $(this).closest('tr');
    row.removeClass('table-success table-danger table-info table-light table-warning');
    var colors = {'H':'success','A':'danger','S':'info','I':'warning','L':'light','OFF':'light'};
    var c = colors[$(this).val()];
    if (c) row.addClass('table-'+c);
});
</script>
