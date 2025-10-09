<?= $this->extend('layout/dashboard-layout') ?>

<?= $this->section('content-header') ?>
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Dashboard</h1>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

  <!-- Row statistik -->
  <div class="row">

    <!-- Jumlah Kliping -->
    <div class="col-lg-3 col-6">
      <div class="small-box bg-primary">
        <div class="inner">
          <h3><?= $jumlah_kliping ?></h3>
          <p>Jumlah Kliping</p>
        </div>
        <div class="icon">
          <i class="fas fa-folder-open"></i>
        </div>
      </div>
    </div>

    <!-- Positif -->
    <div class="col-lg-3 col-6">
      <div class="small-box bg-success">
        <div class="inner">
          <h3><?= $positif ?></h3>
          <p>Positif</p>
        </div>
        <div class="icon">
          <i class="fas fa-thumbs-up"></i>
        </div>
      </div>
    </div>

    <!-- Negatif -->
    <div class="col-lg-3 col-6">
      <div class="small-box bg-danger">
        <div class="inner">
          <h3><?= $negatif ?></h3>
          <p>Negatif</p>
        </div>
        <div class="icon">
          <i class="fas fa-thumbs-down"></i>
        </div>
      </div>
    </div>

    <!-- Netral -->
    <div class="col-lg-3 col-6">
      <div class="small-box bg-warning">
        <div class="inner">
          <h3><?= $netral ?></h3>
          <p>Netral</p>
        </div>
        <div class="icon">
          <i class="fas fa-meh"></i>
        </div>
      </div>
    </div>

  </div> <!-- /.row -->

  <!-- Row Chart -->
  <div class="row mt-4">

    <!-- Pie Chart -->
    <div class="col-md-6">
      <div class="card card-info">
        <div class="card-header">
          <h3 class="card-title">Distribusi Sentimen</h3>
        </div>
        <div class="card-body">
          <canvas id="sentimenChart" height="250"></canvas>
        </div>
      </div>
    </div>

    <!-- Line Chart -->
    <div class="col-md-6">
      <div class="card card-success">
        <div class="card-header">
          <h3 class="card-title">Tren Kliping Per Bulan</h3>
        </div>
        <div class="card-body">
          <canvas id="trenChart" height="250"></canvas>
        </div>
      </div>
    </div>

  </div>


  <!-- Info tambahan -->
  <div class="row mt-4">
    <div class="col-md-6">
      <div class="card card-secondary">
        <div class="card-header">
          <h3 class="card-title">Kliping Terbaru</h3>
        </div>
        <div class="card-body">
          <?php if (!empty($latest_kliping)): ?>
            <p><strong>Judul:</strong> <?= esc($latest_kliping['judul']) ?></p>
            <p><strong>Sumber:</strong> <?= esc($latest_kliping['nama_media'] ?? '-') ?></p>
            <p><strong>Tanggal:</strong> <?= esc($latest_kliping['created_at'] ?? '-') ?></p>
          <?php else: ?>
            <p>Belum ada kliping.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-md-6">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Portal Media</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($top_sources)): ?>
                    <ul>
                        <?php foreach ($top_sources as $source): ?>
                            <li><?= esc($source['sumber']) ?> (<?= esc($source['total']) ?> berita)</li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>Belum ada kliping.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div> <!-- /.container-fluid -->
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Pie Chart
  const ctxPie = document.getElementById('sentimenChart').getContext('2d');
  new Chart(ctxPie, {
    type: 'pie',
    data: {
      labels: ['Positif', 'Netral', 'Negatif'],
      datasets: [{
        data: [<?= $positif ?>, <?= $netral ?>, <?= $negatif ?>],
        backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
        borderColor: '#fff',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });

  // Line Chart (Tren Bulanan)
  const ctxLine = document.getElementById('trenChart').getContext('2d');
  new Chart(ctxLine, {
    type: 'line',
    data: {
      labels: <?= json_encode(array_column($monthly_stats, 'bulan')) ?>,
      datasets: [{
        label: 'Jumlah Kliping',
        data: <?= json_encode(array_column($monthly_stats, 'total')) ?>,
        fill: false,
        borderColor: '#007bff',
        tension: 0.2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true,
          precision: 0
        }
      }
    }
  });
</script>
<?= $this->endSection() ?>

