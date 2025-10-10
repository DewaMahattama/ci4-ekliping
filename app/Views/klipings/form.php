<?= $this->extend('layout/dashboard-layout') ?>

<?= $this->section('title') ?>
  <?= $isEdit ? 'Edit Kliping' : 'Generate Kliping' ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">

        <div class="card card-primary shadow">
          <div class="card-header">
            <h3 class="card-title mb-0">
              <?= $isEdit ? 'Edit Kliping' : 'Generate Kliping' ?>
            </h3>
          </div>

          <form action="<?= $isEdit ? site_url('klipings/update/' . $kliping->id) : site_url('klipings/store') ?>"
                method="post" enctype="multipart/form-data">
            <div class="card-body">

              <?= csrf_field() ?>
              <?php if ($isEdit): ?>
                <input type="hidden" name="_method" value="PUT">
              <?php endif; ?>

              <!-- Nama Media -->
              <div class="form-group">
                <label for="nama_media"><i class="fas fa-newspaper mr-1"></i> Nama Media</label>
                <select name="nama_media" id="nama_media"
                        class="form-control <?= session('errors.nama_media') ? 'is-invalid' : '' ?>" required>
                  <option value="" disabled <?= old('nama_media', $isEdit ? $kliping->nama_media : '') == '' ? 'selected' : '' ?>>Pilih Nama Media</option>
                  <?php $medias = ['Koran Buleleng', 'Radar Bali', 'Bali Post', 'Tribun Bali', 'Nusa Bali']; ?>
                  <?php foreach ($medias as $media): ?>
                    <option value="<?= $media ?>" <?= old('nama_media', $isEdit ? $kliping->nama_media : '') == $media ? 'selected' : '' ?>><?= $media ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= session('errors.nama_media') ?></div>
              </div>

              <!-- Tipe Media -->
              <div class="form-group">
                <label for="media_type"><i class="fas fa-bullhorn mr-1"></i> Tipe Media</label>
                <select name="media_type" id="media_type"
                        class="form-control <?= session('errors.media_type') ? 'is-invalid' : '' ?>" required>
                  <option value="" disabled <?= old('media_type', $isEdit ? $kliping->media_type : '') == '' ? 'selected' : '' ?>>Pilih Tipe Media</option>
                  <option value="online" <?= old('media_type', $isEdit ? $kliping->media_type : '') == 'online' ? 'selected' : '' ?>>Online</option>
                  <option value="offline" <?= old('media_type', $isEdit ? $kliping->media_type : '') == 'offline' ? 'selected' : '' ?>>Offline</option>
                </select>
                <div class="invalid-feedback"><?= session('errors.media_type') ?></div>
              </div>

              <!-- Kategori -->
              <div class="form-group">
                <label for="kategori"><i class="fas fa-folder-open mr-1"></i> Kategori</label>
                <select name="kategori" id="kategori"
                        class="form-control <?= session('errors.kategori') ? 'is-invalid' : '' ?>" required>
                  <option value="" disabled <?= old('kategori', $isEdit ? $kliping->kategori : '') == '' ? 'selected' : '' ?>>Pilih Kategori</option>
                  <?php $categories = ['Olahraga', 'Pendidikan', 'Pemerintahan', 'Kesehatan', 'Ekonomi']; ?>
                  <?php foreach ($categories as $category): ?>
                    <option value="<?= $category ?>" <?= old('kategori', $isEdit ? $kliping->kategori : '') == $category ? 'selected' : '' ?>><?= $category ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= session('errors.kategori') ?></div>
              </div>

              <!-- Sub Kategori -->
              <div class="form-group">
                <label for="sub_kategori"><i class="fas fa-tag mr-1"></i> Sub Kategori</label>
                <input type="text" name="sub_kategori" id="sub_kategori"
                       value="<?= old('sub_kategori', $kliping->sub_kategori ?? '') ?>"
                       class="form-control <?= session('errors.sub_kategori') ? 'is-invalid' : '' ?>"
                       placeholder="Isi sub kategori" required>
                <div class="invalid-feedback"><?= session('errors.sub_kategori') ?></div>
              </div>

              <!-- Tanggal -->
              <div class="form-group">
                <label for="tanggal"><i class="fas fa-calendar-alt mr-1"></i> Tanggal Berita</label>
                <input type="date" name="tanggal" id="tanggal"
                       value="<?= old('tanggal', $isEdit ? $kliping->tanggal : '') ?>"
                       class="form-control <?= session('errors.tanggal') ? 'is-invalid' : '' ?>" required>
                <div class="invalid-feedback"><?= session('errors.tanggal') ?></div>
              </div>

              <!-- Sentimen -->
              <div class="form-group">
                <label for="klasifikasi"><i class="fas fa-balance-scale mr-1"></i>Klasifikasi</label>
                <select 
                    name="klasifikasi" 
                    id="klasifikasi" 
                    class="form-control <?= session('errors.klasifikasi') ? 'is-invalid' : '' ?>" 
                    required
                >
                    <option value="" disabled selected> Pilih Klasifikasi</option>
                    <option value="Otomatis" <?= old('klasifikasi', $kliping->klasifikasi ?? '') === 'Otomatis' ? 'selected' : '' ?>>Otomatis</option>
                    <option value="Positif" <?= old('klasifikasi', $kliping->klasifikasi ?? '') === 'Positif' ? 'selected' : '' ?>>Positif</option>
                    <option value="Netral" <?= old('klasifikasi', $kliping->klasifikasi ?? '') === 'Netral' ? 'selected' : '' ?>>Netral</option>
                    <option value="Negatif" <?= old('klasifikasi', $kliping->klasifikasi ?? '') === 'Negatif' ? 'selected' : '' ?>>Negatif</option>
                </select>
                <div class="invalid-feedback"><?= session('errors.klasifikasi') ?></div>
              </div>

              <!-- Upload Gambar -->
              <div id="gambar_field" class="form-group">
                <label for="gambar">
                  <i class="fas fa-image mr-1"></i> Upload Gambar
                </label>
                
                <input 
                  type="file" 
                  name="gambar[]" 
                  id="gambar" 
                  accept="image/*"
                  class="form-control-file p-2 <?= session('errors.gambar') ? 'is-invalid' : '' ?>"
                  multiple 
                  onchange="previewImages(event)"
                  <?= $isEdit ? '' : 'required' ?>
                >

                <small class="form-text text-muted">
                  (*Dapat mengunggah lebih dari 1 gambar sekaligus.)
                </small>

                <div class="invalid-feedback">
                  <?= session('errors.gambar') ?: 'Silakan unggah minimal 1 gambar.' ?>
                </div>

                <!-- Container preview gambar baru -->
                <div id="preview-container" class="row mt-3"></div>
              </div>

                <!-- Tombol Hapus Semua Gambar (disembunyikan sampai ada gambar) -->
                <div class="form-group">
                  <button type="button" id="hapus-semua" class="btn btn-danger" style="display: none;">
                    <i class="fas fa-trash-alt mr-1"></i> Hapus Semua
                  </button>
                </div>

              <!-- Judul -->
              <div id="judul_field" class="form-group">
                <label for="judul"><i class="fas fa-heading mr-1"></i> Judul Berita</label>
                <input type="text" 
                      name="judul" 
                      id="judul"
                      value="<?= old('judul', $isEdit ? $kliping->judul : '') ?>"
                      class="form-control <?= session('errors.judul') ? 'is-invalid' : '' ?>"
                      placeholder="Masukkan judul berita"
                      required>
                <div class="invalid-feedback"><?= session('errors.judul') ?: 'Silakan isi judul berita.' ?></div>
              </div>

              <!-- Isi -->
              <div id="isi_field" class="form-group">
                <label for="isi"><i class="fas fa-align-left mr-1"></i> Isi Berita</label>
                <textarea name="isi" 
                          id="isi" 
                          rows="5"
                          class="form-control <?= session('errors.isi') ? 'is-invalid' : '' ?>"
                          placeholder="Masukkan isi berita"
                          required><?= old('isi', $kliping->isi ?? '') ?></textarea>
                <div class="invalid-feedback"><?= session('errors.isi') ?: 'Silakan isi isi berita.' ?></div>
              </div>

              <!-- Link -->
              <div id="link_field" class="form-group">
                <label for="link"><i class="fas fa-link mr-1"></i> Link Berita</label>
                <input type="url" 
                      name="link" 
                      id="link"
                      value="<?= old('link', $kliping->link ?? '') ?>"
                      class="form-control <?= session('errors.link') ? 'is-invalid' : '' ?>"
                      placeholder="Masukkan URL berita"
                      required>
                <div class="invalid-feedback"><?= session('errors.link') ?: 'Silakan isi link berita.' ?></div>
              </div>

              <!-- Preview PDF -->
              <?php if ($isEdit && !empty($kliping->pdf_path)): ?>
                <div class="form-group mt-4">
                  <label><i class="fas fa-file-pdf mr-1"></i> Preview PDF</label>
                  <iframe src="<?= base_url('klipings/pdf/' . $kliping->id) ?>"
                          width="100%" height="500"
                          class="border rounded shadow-sm"></iframe>
                </div>
              <?php endif; ?>
            </div>

            <div class="card-footer text-right">
              <a href="<?= site_url('klipings') ?>" class="btn btn-secondary px-4">
                <i class="fas fa-arrow-left mr-1"></i> Batal
              </a>
              <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-primary' ?> px-4">
                  <i class="fas fa-save mr-1"></i> <?= $isEdit ? 'Update' : 'Generate' ?>
              </button>
            </div>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script const BASE_URL = "<?= base_url() ?>";></script>

<script>
<?php if(session()->getFlashdata('success')): ?>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= session()->getFlashdata('success') ?>',
    timer: 2000,
    showConfirmButton: false
  });
<?php endif; ?>

<?php if(session()->getFlashdata('errors')): ?>
  Swal.fire({
    icon: 'error',
    title: 'Validasi Gagal',
    html: `<?= implode("<br>", (array)session()->getFlashdata('errors')) ?>`
  });
<?php endif; ?>

let selectedFiles = [];

document.getElementById('hapus-semua').addEventListener('click', function() {
  Swal.fire({
    title: 'Apakah Anda yakin?',
    text: 'Semua gambar yang di-upload akan dihapus!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Hapus Semua',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      // Kosongkan array selectedFiles
      selectedFiles = [];
      
      // Render ulang preview (kosongkan semua gambar yang ada)
      renderAllPreviews();
      
      // Mengupdate input file
      updateInputFiles();
      
      // Tampilkan konfirmasi sukses
      Swal.fire(
        'Berhasil!',
        'Semua gambar telah dihapus.',
        'success'
      );
    }
  });
});

// Render preview gambar baru saja
function renderAllPreviews() {
  const container = document.getElementById('preview-container');
  container.innerHTML = ''; // Kosongkan container

  // Menyembunyikan tombol Hapus Semua jika tidak ada gambar
  if (selectedFiles.length === 0) {
    document.getElementById('hapus-semua').style.display = 'none';
  } else {
    document.getElementById('hapus-semua').style.display = 'inline-block'; // Tampilkan tombol Hapus Semua
  }

  selectedFiles.forEach((file, index) => {
    const col = document.createElement('div');
    col.className = 'col-md-3 col-sm-4 col-6 position-relative mb-3 draggable';
    col.draggable = true;
    col.dataset.type = 'new';
    col.dataset.index = index;

    const card = document.createElement('div');
    card.className = 'card shadow-sm border border-secondary';
    card.style.overflow = 'hidden';

    const label = document.createElement('div');
    label.innerText = `Gambar ${index + 1}`;
    label.className = 'text-center bg-light py-0.5 small font-weight-bold border-bottom';

    const img = document.createElement('img');
    img.className = 'card-img-top';
    img.style.height = '160px';
    img.style.objectFit = 'cover';

    const reader = new FileReader();
    reader.onload = (e) => { img.src = e.target.result; };
    reader.readAsDataURL(file);

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-sm position-absolute';
    removeBtn.style.top = '5px';
    removeBtn.style.right = '5px';
    removeBtn.style.background = 'rgba(0,0,0,0.6)';
    removeBtn.style.border = 'none';
    removeBtn.style.color = 'white';
    removeBtn.innerHTML = '<i class="fas fa-times"></i>';

    // SweetAlert saat klik tombol X
    removeBtn.onclick = () => {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Gambar ini akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          selectedFiles.splice(index, 1); // Hapus gambar dari array
          updateInputFiles();  // Update file input dengan gambar yang tersisa
          renderAllPreviews(); // Render ulang gambar setelah penghapusan
          
          Swal.fire(
            'Berhasil!',
            'Gambar telah dihapus.',
            'success'
          );
        }
      });
    };

    card.appendChild(label);
    card.appendChild(img);
    card.appendChild(removeBtn);
    col.appendChild(card);
    container.appendChild(col);

    col.addEventListener('dragstart', handleDragStart);
    col.addEventListener('dragover', handleDragOver);
    col.addEventListener('drop', handleDrop);
  });
}

// Preview gambar baru saat upload
function previewImages(event) {
  const files = Array.from(event.target.files);
  selectedFiles = selectedFiles.concat(files);
  renderAllPreviews();
  updateInputFiles();
}

// Drag and Drop handlers
let draggedIndex = null;

function handleDragStart(e) {
  draggedIndex = Number(e.currentTarget.dataset.index);
}

function handleDragOver(e) {
  e.preventDefault();
}

function handleDrop(e) {
  e.preventDefault();

  const targetIndex = Number(e.currentTarget.dataset.index);

  // Tukar posisi di selectedFiles
  const draggedFile = selectedFiles[draggedIndex];
  selectedFiles.splice(draggedIndex, 1);
  selectedFiles.splice(targetIndex, 0, draggedFile);

  updateInputFiles();
  renderAllPreviews();
}

// Update input file (gambar baru)
function updateInputFiles() {
  const dataTransfer = new DataTransfer();
  selectedFiles.forEach(file => dataTransfer.items.add(file));
  document.getElementById('gambar').files = dataTransfer.files;
}

// ==============================
// Tampilkan/sembunyikan field otomatis
// ==============================
$(function() {
  function toggleFields() {
    const mediaType = $('#media_type').val();
    const isEdit = <?= $isEdit ? 'true' : 'false' ?>;

    if (mediaType === 'online') {
      // Semua field teks wajib, kecuali input file
      $('#judul_field, #isi_field, #link_field').show()
        .find('input, textarea, select').attr('required', true);

      $('#gambar_field').show()
        .find('input[type="file"]').prop('required', !isEdit); // wajib hanya kalau bukan edit
    } 
    else if (mediaType === 'offline') {
      // Sembunyikan isi & link dan hapus required-nya
      $('#isi_field, #link_field').hide()
        .find('input, textarea, select').removeAttr('required');

      // Tampilkan judul wajib, gambar wajib hanya kalau bukan edit
      $('#judul_field').show()
        .find('input, textarea, select').attr('required', true);

      $('#gambar_field').show()
        .find('input[type="file"]').prop('required', !isEdit);
    } 
    else {
      // Default tampil semua, teks wajib, input file wajib hanya kalau bukan edit
      $('#judul_field, #isi_field, #link_field').show()
        .find('input, textarea, select').attr('required', true);

      $('#gambar_field').show()
        .find('input[type="file"]').prop('required', !isEdit);
    }
  }

  $('#media_type').on('change', toggleFields);
  toggleFields(); // jalankan pas page load
});
</script>
<?= $this->endSection() ?>

