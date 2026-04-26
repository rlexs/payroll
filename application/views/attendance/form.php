<?php $is_edit = isset($attendance); ?>
<div class="page-header">
    <div>
        <h4><i class="fas fa-calendar-plus mr-2 text-primary"></i><?= $title ?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= site_url('attendance') ?>">Absensi</a></li>
            <li class="breadcrumb-item active"><?= $is_edit ? 'Edit' : 'Tambah' ?></li>
        </ol></nav>
    </div>
    <a href="<?= site_url('attendance') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="fas fa-edit header-icon mr-1"></i> Form Absensi</div>
            <div class="card-body">
                <?= form_open($is_edit ? 'attendance/store' : 'attendance/store') ?>
                <?php if ($is_edit): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Karyawan <span class="text-danger">*</span></label>
                            <select name="employee_id" class="form-control select2" required>
                                <option value="">-- Pilih Karyawan --</option>
                                <?php foreach ($employees as $emp): ?>
                                <option value="<?= $emp->id ?>" <?= isset($attendance) && $attendance->employee_id == $emp->id ? 'selected' : '' ?>>
                                    <?= esc($emp->code) ?> - <?= esc($emp->name) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tanggal <span class="text-danger">*</span></label>
                            <input type="text" name="attendance_date" class="form-control datepicker" value="<?= isset($attendance) ? $attendance->attendance_date : date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Shift</label>
                            <select name="shift_id" class="form-control select2" id="shiftSelect">
                                <option value="">-- Pilih Shift --</option>
                                <?php foreach ($shifts as $s): ?>
                                <option value="<?= $s->id ?>"
                                    data-in="<?= substr($s->time_in,0,5) ?>"
                                    data-out="<?= substr($s->time_out,0,5) ?>"
                                    <?= isset($attendance) && $attendance->shift_id == $s->id ? 'selected' : '' ?>>
                                    <?= esc($s->name) ?> (<?= substr($s->time_in,0,5) ?>-<?= substr($s->time_out,0,5) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Jam Masuk</label>
                            <input type="text" name="time_in" id="timeIn" class="form-control timepicker" value="<?= isset($attendance) ? substr($attendance->time_in,0,5) : '' ?>" placeholder="HH:MM">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Jam Keluar</label>
                            <input type="text" name="time_out" id="timeOut" class="form-control timepicker" value="<?= isset($attendance) ? substr($attendance->time_out,0,5) : '' ?>" placeholder="HH:MM">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="H" <?= isset($attendance) && $attendance->status == 'H' ? 'selected' : '' ?>>H - Hadir</option>
                                <option value="A" <?= isset($attendance) && $attendance->status == 'A' ? 'selected' : '' ?>>A - Alpha</option>
                                <option value="S" <?= isset($attendance) && $attendance->status == 'S' ? 'selected' : '' ?>>S - Sakit</option>
                                <option value="I" <?= isset($attendance) && $attendance->status == 'I' ? 'selected' : '' ?>>I - Izin</option>
                                <option value="L" <?= isset($attendance) && $attendance->status == 'L' ? 'selected' : '' ?>>L - Libur</option>
                                <option value="OFF" <?= isset($attendance) && $attendance->status == 'OFF' ? 'selected' : '' ?>>OFF - Day Off</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="note" class="form-control" value="<?= esc($attendance->note ?? '') ?>" placeholder="Opsional">
                        </div>
                    </div>
                </div>

                <div id="attCalc" class="alert alert-info py-2 px-3 mb-3" style="font-size:12px;display:none">
                    <strong>Kalkulasi Otomatis:</strong>
                    Terlambat: <strong id="calcLate">0</strong> mnt |
                    Pulang Awal: <strong id="calcEarly">0</strong> mnt |
                    Overtime: <strong id="calcOT">0</strong> mnt
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-save mr-1"></i> Simpan</button>
                    <a href="<?= site_url('attendance') ?>" class="btn btn-outline-secondary"><i class="fas fa-times mr-1"></i> Batal</a>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
$('#shiftSelect').change(function(){
    var opt = $(this).find('option:selected');
    if (opt.val()) {
        $('#timeIn').val(opt.data('in'));
        $('#timeOut').val(opt.data('out'));
    }
    calcAttendance();
});

function timeToMin(t) {
    if (!t) return null;
    var parts = t.split(':');
    return parseInt(parts[0]) * 60 + parseInt(parts[1]);
}

function calcAttendance() {
    var shiftOpt = $('#shiftSelect').find('option:selected');
    var timeIn = $('#timeIn').val();
    var timeOut = $('#timeOut').val();

    if (!shiftOpt.val() || !timeIn || !timeOut) { $('#attCalc').hide(); return; }

    var sIn  = timeToMin(shiftOpt.data('in'));
    var sOut = timeToMin(shiftOpt.data('out'));
    var aIn  = timeToMin(timeIn);
    var aOut = timeToMin(timeOut);

    var late  = Math.max(0, aIn - sIn);
    var early = Math.max(0, sOut - aOut);
    var ot    = (aOut - sOut) > 30 ? Math.max(0, aOut - sOut) : 0;

    $('#calcLate').text(late);
    $('#calcEarly').text(early);
    $('#calcOT').text(ot);
    $('#attCalc').show();
}

$('#timeIn, #timeOut').on('change', calcAttendance);
</script>
