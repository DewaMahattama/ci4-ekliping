<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Kliping</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #000; padding: 6px; }
  </style>
</head>
<body>
  <h2>Laporan Kliping</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Media</th>
        <th>Kategori</th>
        <th>Klasifikasi</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($klipings as $k): ?>
      <tr>
        <td><?= $k->id ?></td>
        <td><?= esc($k->judul) ?></td>
        <td><?= esc($k->nama_media) ?></td>
        <td><?= esc($k->kategori) ?></td>
        <td><?= esc($k->klasifikasi) ?></td>
        <td><?= esc($k->tanggal) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
