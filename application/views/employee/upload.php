<div class="page-header">
    <div>
        <h4><i class="fas fa-file-upload mr-2 text-primary"></i>Upload Data Karyawan</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= site_url('employee') ?>">Karyawan</a></li>
            <li class="breadcrumb-item active">Upload</li>
        </ol></nav>
    </div>
    <a href="<?= site_url('employee') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="fas fa-upload header-icon mr-1"></i> Upload File</div>
            <div class="card-body">
                <?= form_open_multipart('employee/upload_process') ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-1"></i>
                    Upload file CSV atau Excel dengan format kolom sesuai template. Baris dengan kode karyawan yang sudah ada akan diupdate.
                </div>
                <div class="form-group">
                    <label>Pilih File <span class="text-danger">*</span></label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" name="file_upload" id="fileUpload" accept=".csv,.xlsx,.xls" required>
                        <label class="custom-file-label" for="fileUpload">Pilih file CSV/Excel...</label>
                    </div>
                    <small class="text-muted">Format: CSV, XLSX, XLS. Maksimal 5MB</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-upload mr-1"></i> Proses Upload
                    </button>
                    <a href="<?= site_url('employee/download_template') ?>" class="btn btn-success">
                        <i class="fas fa-file-download mr-1"></i> Download Template CSV
                    </a>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="fas fa-list header-icon mr-1"></i> Format Kolom CSV</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>No</th><th>Kolom</th><th>Keterangan</th></tr></thead>
                    <tbody style="font-size:12px">
                        <tr><td>1</td><td><code>code</code></td><td>NIK/Kode karyawan (wajib, unik)</td></tr>
                        <tr><td>2</td><td><code>name</code></td><td>Nama lengkap (wajib)</td></tr>
                        <tr><td>3</td><td><code>gender_id</code></td><td>1=Laki, 2=Perempuan</td></tr>
                        <tr><td>4</td><td><code>birth_date</code></td><td>Format YYYY-MM-DD</td></tr>
                        <tr><td>5</td><td><code>place_of_birth</code></td><td>Kota kelahiran</td></tr>
                        <tr><td>6</td><td><code>religion_id</code></td><td>ID agama (1-6)</td></tr>
                        <tr><td>7</td><td><code>ktp</code></td><td>16 digit NIK KTP</td></tr>
                        <tr><td>8</td><td><code>join_date</code></td><td>Tanggal masuk YYYY-MM-DD</td></tr>
                        <tr><td>9</td><td><code>grade_id</code></td><td>ID grade</td></tr>
                        <tr><td>10</td><td><code>title_id</code></td><td>ID jabatan</td></tr>
                        <tr><td>11</td><td><code>work_location_id</code></td><td>ID lokasi kerja</td></tr>
                        <tr><td>12</td><td><code>bpjs_tk</code></td><td>No. BPJS Ketenagakerjaan</td></tr>
                        <tr><td>13</td><td><code>bpjs_kes</code></td><td>No. BPJS Kesehatan</td></tr>
                        <tr><td>14</td><td><code>phone1</code></td><td>Nomor telepon</td></tr>
                        <tr><td>15</td><td><code>phone2</code></td><td>Nomor telepon 2</td></tr>
                        <tr><td>16</td><td><code>email</code></td><td>Alamat email</td></tr>
                        <tr><td>17</td><td><code>vendor_id</code></td><td>ID vendor</td></tr>
                        <tr><td>18</td><td><code>group_shift</code></td><td>ID group shift</td></tr>
                    </tbody>
                </table>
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
