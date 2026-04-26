<div class="page-header">
    <div>
        <h4><i class="fas fa-file-upload mr-2 text-primary"></i>Upload Data Absensi</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= site_url('attendance') ?>">Absensi</a></li>
            <li class="breadcrumb-item active">Upload</li>
        </ol></nav>
    </div>
    <a href="<?= site_url('attendance') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="fas fa-upload header-icon mr-1"></i> Upload File Absensi</div>
            <div class="card-body">
                <?= form_open_multipart('attendance/upload_process') ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-1"></i>
                    Upload file CSV absensi. Format: <strong>emp_code, tanggal, jam_masuk, jam_keluar, status, keterangan</strong>.<br>
                    Data yang sudah ada akan diupdate berdasarkan kode karyawan dan tanggal.
                </div>
                <div class="form-group">
                    <label>Pilih File CSV <span class="text-danger">*</span></label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" name="file_upload" id="fileUpload" accept=".csv,.xlsx,.xls" required>
                        <label class="custom-file-label" for="fileUpload">Pilih file CSV...</label>
                    </div>
                    <small class="text-muted">Format: CSV. Maksimal 5MB. Baris pertama adalah header.</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-upload mr-1"></i> Proses Upload
                    </button>
                    <a href="<?= site_url('attendance/download_template') ?>" class="btn btn-success">
                        <i class="fas fa-file-download mr-1"></i> Download Template
                    </a>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="fas fa-table header-icon mr-1"></i> Format Kolom CSV</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>No</th><th>Kolom</th><th>Contoh</th></tr></thead>
                    <tbody style="font-size:12px">
                        <tr><td>1</td><td><code>emp_code</code></td><td>EMP001</td></tr>
                        <tr><td>2</td><td><code>attendance_date</code></td><td>2024-01-15</td></tr>
                        <tr><td>3</td><td><code>time_in</code></td><td>07:05</td></tr>
                        <tr><td>4</td><td><code>time_out</code></td><td>15:10</td></tr>
                        <tr><td>5</td><td><code>status</code></td><td>H / A / S / I / L</td></tr>
                        <tr><td>6</td><td><code>note</code></td><td>Sakit dengan surat</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header"><i class="fas fa-info-circle header-icon mr-1"></i> Keterangan Status</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge-status badge-H px-3 py-2">H = Hadir</span>
                    <span class="badge-status badge-A px-3 py-2">A = Alpha</span>
                    <span class="badge-status badge-S px-3 py-2">S = Sakit</span>
                    <span class="badge-status badge-I px-3 py-2">I = Izin</span>
                    <span class="badge-status badge-L px-3 py-2">L = Libur</span>
                    <span class="badge-status badge-OFF px-3 py-2">OFF = Day Off</span>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$('.custom-file-input').on('change', function(){
    var fileName = $(this).val().split('\\').pop();
    $(this).siblings('.custom-file-label').addClass("selected").html(fileName);
});
</script>
