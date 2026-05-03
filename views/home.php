<?php
require_once __DIR__ . '/../controllers/SawController.php';

$ranking = $hasilSAW['ranking'] ?? [];
$top = $ranking[0]['nama'] ?? '-';

$labels = [];
$values = [];
foreach ($ranking as $r) {
  $labels[] = $r['nama'];
  $values[] = (float)$r['nilai'];
}
?>

<div class="app-container">

  <!-- HEADER + NAV KANAN -->
  <div class="section-header">
    <div>
      <h2 class="mb-1">Dashboard SPK</h2>
      <small class="text-muted">
        prioritas fitur pada pengembang  aplikasi mobile (AHP + SAW)
      </small>
    </div>

    <div class="section-actions">
      <a href="?page=ahp" class="btn btn-primary btn-sm">AHP</a>
      <a href="?page=saw" class="btn btn-warning btn-sm">SAW</a>
      <a href="?page=hasil" class="btn btn-success btn-sm">Hasil</a>
    </div>
  </div>

  <!-- ALERT -->
  <?php if (count($ranking) == 0): ?>
    <div class="alert alert-warning">
      Data belum tersedia. Jalankan perhitungan terlebih dahulu.
    </div>
  <?php endif; ?>

  <!-- SUMMARY -->
  <div class="row g-3 mt-2">

    <div class="col-md-4">
      <div class="card shadow-sm h-100 border-primary">
        <div class="card-body">
          <small class="text-muted">Metode</small>
          <h5 class="mb-1">AHP + SAW</h5>
          <small>Pembobotan & Perankingan</small>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm h-100 border-success">
        <div class="card-body">
          <small class="text-muted">Jumlah Alternatif</small>
          <h5 class="mb-1"><?= count($ranking) ?></h5>
          <small>Fitur dianalisis</small>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm h-100 border-warning">
        <div class="card-body">
          <small class="text-muted">Fitur Terbaik</small>
          <h5 class="mb-1"><?= $top ?></h5>
          <small>Nilai tertinggi SAW</small>
        </div>
      </div>
    </div>

  </div>

  <!-- GRAFIK + TOP 3 -->
  <div class="row mt-4 g-3">

    <!-- GRAFIK -->
    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-header fw-bold">Grafik Ranking</div>
        <div class="card-body">
          <canvas id="chartHome" height="120"></canvas>
        </div>
      </div>
    </div>

    <!-- TOP 3 -->
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-header fw-bold">Top 3 Fitur</div>
        <div class="card-body">

          <?php if (count($ranking) > 0): ?>
            <ol class="mb-0">
              <?php for ($i = 0; $i < min(3, count($ranking)); $i++): ?>
                <li class="mb-1">
                  <b><?= $ranking[$i]['nama'] ?></b>
                  <small class="text-muted">
                    (<?= round($ranking[$i]['nilai'], 4) ?>)
                  </small>
                </li>
              <?php endfor; ?>
            </ol>
          <?php else: ?>
            <small class="text-muted">Belum ada data</small>
          <?php endif; ?>

        </div>
      </div>
    </div>

  </div>

  <!-- INSIGHT -->
  <div class="card mt-4 shadow-sm">
    <div class="card-body">
      <h5>Insight</h5>
      <p class="mb-0">
        Fitur <b><?= $top ?></b> menjadi prioritas utama karena memiliki nilai preferensi tertinggi
        berdasarkan pembobotan AHP dan perhitungan SAW.
      </p>
    </div>
  </div>

</div>

<script>
const ctx = document.getElementById('chartHome').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      label: 'Nilai Preferensi',
      data: <?= json_encode($values) ?>
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false }
    },
    scales: {
      y: { beginAtZero: true }
    }
  }
});
</script>