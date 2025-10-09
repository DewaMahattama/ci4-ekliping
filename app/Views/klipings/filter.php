    <?php
    if (!function_exists('formatTitlecase')) {
        function formatTitlecase($text) {
            return ucwords(strtolower($text));
        }
    }
    ?>
<tbody>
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
          <a href="<?= site_url('klipings/downloadPdf/'.$row['id']) ?>" class="btn btn-success btn-sm mr-2">
            <i class="fas fa-download"></i>
          </a>
          <button type="button" class="btn btn-danger btn-sm btn-delete-single" data-id="<?= $row['id'] ?>">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
<?php else: ?>
  <tr><td colspan="7" class="text-center">Data tidak ditemukan</td></tr>
<?php endif; ?>
</tbody>
