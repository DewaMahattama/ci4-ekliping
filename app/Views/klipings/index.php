<?= $this->extend('layout/dashboard-layout') ?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Card Header -->
<div class="card-header d-flex justify-content-between align-items-center">
  <h3 class="card-title m-0"><?= $title ?></h3>
  <a href="<?= site_url('klipings/create') ?>" class="btn btn-success ms-auto" style="margin-left:auto;" title="Tambah Data">
    <i class="fas fa-plus"></i> Tambah Berita
  </a>
</div>

  <div class="card-body">
    <!-- Filter Form -->
    <form id="filterForm" method="get" action="<?= site_url('klipings') ?>" class="mb-4">
      <div class="row g-3 align-items-end">
        <div class="col-md-3">
          <label for="judul" class="form-label">Judul</label>
          <input type="text" name="judul" id="judul" class="form-control auto-submit"
                 placeholder="Cari Judul" value="<?= esc($judul ?? '') ?>">
        </div>

        <div class="col-md-2">
          <label for="media" class="form-label">Media</label>
          <select name="media" id="media" class="form-control auto-submit">
            <option value="">Pilih Media</option>
            <?php foreach ($mediaTypes as $m): ?>
              <option value="<?= esc($m) ?>" <?= isset($media) && $media == $m ? 'selected' : '' ?>><?= esc(ucwords(strtolower($m))) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-2">
          <label for="klasifikasi" class="form-label">Klasifikasi</label>
          <select name="klasifikasi" id="klasifikasi" class="form-control auto-submit">
            <option value="">Pilih Klasifikasi</option>
            <?php foreach ($klasifikasis as $kls): ?>
              <option value="<?= esc($kls) ?>" <?= isset($klasifikasi) && $klasifikasi == $kls ? 'selected' : '' ?>><?= esc($kls) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-2">
          <label for="portal_media" class="form-label">Portal Media</label>
          <select name="portal_media" id="portal_media" class="form-control auto-submit">
            <option value="">Pilih Portal Media</option>
            <?php foreach ($portalMedia as $pm): ?>
              <option value="<?= esc($pm) ?>" <?= isset($portal_media) && $portal_media == $pm ? 'selected' : '' ?>><?= esc($pm) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-2">
          <label for="tanggal" class="form-label">Tanggal</label>
          <input type="date" name="tanggal" id="tanggal" class="form-control auto-submit" value="<?= esc($tanggal ?? '') ?>">
        </div>

        <div class="col-md-1 d-flex gap-2">
          <a href="<?= site_url('klipings') ?>" class="btn btn-secondary ms-auto" style="margin-left:auto;" title="Reset Filter">
            <i class="fas fa-undo"></i> Reset
          </a>
        </div>
      </div>
    </form>

    <!-- Tombol Aksi Bulk -->
    <div class="mb-3">
      <button id="btnDeleteSelected" type="button" class="btn btn-danger btn-sm d-none">
        <i class="fas fa-trash"></i> Hapus
      </button>
      <button id="btnDownloadSelected" type="button" class="btn btn-success btn-sm d-none">
        <i class="fas fa-download"></i> Download
      </button>
      <button id="btnDeleteAll" type="button" class="btn btn-danger btn-sm d-none">
        <i class="fas fa-trash"></i> Hapus Semua
      </button>
      <button id="btnDownloadAll" type="button" class="btn btn-success btn-sm d-none">
        <i class="fas fa-download"></i> Download Semua
      </button>
    </div>

    <!-- Tabel Data -->
    <?php
    if (!function_exists('formatTitlecase')) {
        function formatTitlecase($text) {
            return ucwords(strtolower($text));
        }
    }
    ?>
    <form id="bulkActionForm" method="post" action="<?= site_url('klipings/bulkAction') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="action" id="bulkActionField">
      <table id="klipingTable" class="table table-bordered table-striped">
        <thead class="text-center">
          <tr>
            <th style="width: 5%;"><input type="checkbox" id="selectAll"></th>
            <th style="width: 35%;">Judul Berita</th>
            <th style="width: 10%;">Tipe Media</th>
            <th style="width: 15%;">Portal Media</th>
            <th style="width: 10%;">Klasifikasi</th>
            <th style="width: 10%;">Tanggal</th>
            <th style="width: 15%;">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <tbody id="klipingTableBody">
        <?php if (!empty($klipings)): ?>
          <?php foreach ($klipings as $row): ?>
            <tr>
              <td class="text-center">
                <div class="icheck-primary d-inline">
                  <input type="checkbox" id="cb<?= $row['id'] ?>" name="ids[]" value="<?= $row['id'] ?>" class="rowCheckbox">
                  <label for="cb<?= $row['id'] ?>"></label>
                </div>
              </td>
              <td><?= esc($row['judul'] ?? '') ?></td>
              <td><?= formatTitlecase(esc($row['media_type'] ?? '')) ?></td>
              <td><?= esc($row['nama_media'] ?? '') ?></td>
              <td><?= esc($row['klasifikasi'] ?? '') ?></td>
              <td><?= esc($row['tanggal'] ?? '') ?></td>
              <td class="text-center">
                <div class="btn-group">
                  <a href="<?= site_url('klipings/edit/'.$row['id']) ?>" class="btn btn-warning btn-sm mr-2">
                    <i class="fas fa-edit"></i>
                  </a>
                  <button type="button" class="btn btn-success btn-sm mr-2 btn-download-single" data-id="<?= $row['id'] ?>">
                    <i class="fas fa-download"></i>
                  </button>
                  <button type="button" class="btn btn-danger btn-sm btn-delete-single" data-id="<?= $row['id'] ?>">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="7" class="text-center">Belum ada data</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </form>
  </div>
</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const formFilter = document.getElementById("filterForm");
  const tbody = document.getElementById("klipingTableBody");
  const selectAll = document.getElementById("selectAll");
  const bulkForm = document.getElementById("bulkActionForm");
  const actionField = document.getElementById("bulkActionField");
  const checkboxes = () => document.querySelectorAll(".rowCheckbox");

  // Update tombol bulk
  function updateButtons() {
    const checkedCount = document.querySelectorAll(".rowCheckbox:checked").length;
    const totalCount = checkboxes().length;

    document.querySelectorAll("#btnDeleteSelected,#btnDownloadSelected,#btnDeleteAll,#btnDownloadAll").forEach(btn => btn.classList.add("d-none"));

    if (checkedCount === 0) return;
    if (checkedCount === totalCount) {
      document.getElementById("btnDeleteAll").classList.remove("d-none");
      document.getElementById("btnDownloadAll").classList.remove("d-none");
    } else {
      document.getElementById("btnDeleteSelected").classList.remove("d-none");
      document.getElementById("btnDownloadSelected").classList.remove("d-none");
    }
  }

  // Select all
  selectAll.addEventListener("change", function () {
    checkboxes().forEach(cb => cb.checked = selectAll.checked);
    updateButtons();
  });

  // Delegasi event checkboxes agar tetap jalan setelah filter
  tbody.addEventListener("change", function(e) {
    if (e.target.classList.contains("rowCheckbox")) {
      updateButtons();
    }
  });

  // Filter AJAX
  function fetchData() {
    let params = new URLSearchParams(new FormData(formFilter)).toString();
    fetch("<?= site_url('klipings/filter') ?>?" + params)
      .then(res => res.text())
      .then(html => {
        tbody.innerHTML = html;
        updateButtons();
      });
  }

  document.querySelectorAll(".auto-submit").forEach(el => {
    el.addEventListener("change", fetchData);
  });

  document.getElementById("judul").addEventListener("keyup", function () {
    clearTimeout(this.delay);
    this.delay = setTimeout(fetchData, 600);
  });

  // Bulk actions
  function confirmBulk(action, text, isDownload = false) {
    Swal.fire({
      title: 'Konfirmasi',
      text: text,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, lanjutkan',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        if (isDownload) {
          Swal.fire({icon: 'success', title: 'Diproses', text: 'File sedang disiapkan...', timer: 1500, showConfirmButton: false})
            .then(() => {
              if (action === 'downloadAll') {
                window.location.href = "<?= site_url('klipings/downloadAll') ?>";
              } else if (action === 'download') {
                actionField.value = 'download';
                bulkForm.submit();
              }
            });
        } else {
          actionField.value = action;
          bulkForm.submit();
        }
      }
    });
  }

  document.getElementById("btnDeleteSelected").addEventListener("click", () => confirmBulk('delete', 'Yakin hapus data terpilih?'));
  document.getElementById("btnDownloadSelected").addEventListener("click", () => confirmBulk('download', 'Download data terpilih?', true));
  document.getElementById("btnDeleteAll").addEventListener("click", () => confirmBulk('deleteAll', 'Semua data akan dihapus, lanjutkan?'));
  document.getElementById("btnDownloadAll").addEventListener("click", () => confirmBulk('downloadAll', 'Download semua data?', true));

  // Delegasi untuk delete single
  tbody.addEventListener("click", function(e) {
    if (e.target.closest(".btn-delete-single")) {
      let id = e.target.closest(".btn-delete-single").getAttribute("data-id");
      Swal.fire({
        title: 'Konfirmasi',
        text: 'Yakin hapus data ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          const form = document.createElement('form');
          form.method = 'post';
          form.action = "<?= site_url('klipings/bulkAction') ?>";
          form.innerHTML = `
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="ids[]" value="${id}">
          `;
          document.body.appendChild(form);
          form.submit();
        }
      });
    }
  });

// Delegasi untuk tombol download per item
tbody.addEventListener("click", function(e) {
  const btn = e.target.closest(".btn-download-single");
  if (btn) {
    const id = btn.getAttribute("data-id");

    // Panggil konfirmasi dengan gaya yang sama seperti confirmBulk
    Swal.fire({
      title: 'Konfirmasi',
      text: 'Ingin mengunduh file JPG ini?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, download',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          icon: 'success',
          title: 'Diproses',
          text: 'File sedang disiapkan...',
          timer: 1500,
          showConfirmButton: false
        }).then(() => {
          // Redirect ke controller download
          window.location.href = "<?= site_url('klipings/downloadJpg/') ?>" + id;
        });
      }
    });
  }
});

  // Flash message
  <?php if (session()->getFlashdata('success')): ?>
    Swal.fire('Sukses', '<?= session()->getFlashdata('success') ?>', 'success');
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    Swal.fire('Gagal', '<?= session()->getFlashdata('error') ?>', 'error');
  <?php endif; ?>
});
</script>

<?= $this->endSection() ?>
