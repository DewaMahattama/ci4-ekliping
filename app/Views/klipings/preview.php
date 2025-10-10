<?= $this->extend('layout/dashboard-layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Preview Kliping</h3>
    </div>

    <div class="card-body">
        <!-- Embed PDF -->
        <iframe src="<?= $pdfUrl ?>" width="100%" height="600" style="border:1px solid #ddd;"></iframe>
    </div>

    <!-- Buttons -->
    <div class="card-footer text-right">
        <div class="d-flex justify-content-end">
            <a href="<?= site_url('klipings') ?>" class="btn btn-secondary btn-sm mr-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
            <a href="<?= site_url('klipings/downloadJpg/' . $kliping->id) ?>" class="btn btn-success btn-sm">
                <i class="fas fa-download"></i> Download JPG
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
