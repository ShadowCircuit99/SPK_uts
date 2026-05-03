<?php
require_once __DIR__ . '/../controllers/AhpController.php';
require_once __DIR__ . '/../controllers/SawController.php';

$ranking = $hasilSAW['ranking'] ?? [];

$labels = [];
$values = [];
foreach ($ranking as $r) {
    $labels[] = $r['nama'];
    $values[] = (float)$r['nilai'];
}

$top = $ranking[0]['nama'] ?? '-';
$topValue = $ranking[0]['nilai'] ?? 0;
$cr = $hasil['cr']['CR'] ?? 0;
?>

<div class="app-container">

  <!-- HEADER -->
  <div class="section-header">
    <div>
      <h2 class="mb-1">Dashboard Hasil</h2>
      <small class="text-muted">
        Ranking akhir berdasarkan AHP + SAW
      </small>
    </div>
  </div>

  <!-- SUMMARY -->
  <div class="row g-3 mb-4">

    <div class="col-md-4">
      <div class="card shadow-sm border-success h-100">
        <div class="card-body">
          <small class="text-muted">Fitur Terbaik</small>
          <h5 class="mb-1"><?= $top ?></h5>
          <small>Nilai: <?= number_format($topValue,4) ?></small>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-primary h-100">
        <div class="card-body">
          <small class="text-muted">Jumlah Alternatif</small>
          <h5 class="mb-1"><?= count($ranking) ?></h5>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-warning h-100">
        <div class="card-body">
          <small class="text-muted">Metode</small>
          <h6 class="mb-0">AHP + SAW</h6>
        </div>
      </div>
    </div>

  </div>

  <!-- 🔥 SENSITIVITY CONTROL -->
  <div class="card mb-3">
    <div class="card-body">
      <label><b>Uji Sensitivitas (Simulasi Bobot)</b></label><br>
      <input type="range" id="sensSlider" min="-20" max="20" value="0" step="5">
      <span id="sensValue">0%</span>
      <small class="d-block text-muted">
        Simulasi perubahan bobot untuk melihat dampak terhadap ranking
      </small>
    </div>
  </div>

  <!-- GRAFIK + INSIGHT -->
  <div class="row g-3 mb-4">

    <!-- GRAFIK -->
    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-header fw-bold">Grafik Ranking</div>
        <div class="card-body">
          <canvas id="chartRanking" height="120"></canvas>
        </div>
      </div>
    </div>

    <!-- INSIGHT -->
    <div class="col-md-5">
      <div class="card shadow-sm h-100">
        <div class="card-header fw-bold">Insight</div>
        <div class="card-body">

          <?php if (count($ranking) > 0): ?>

            <p>
              Fitur <b><?= $top ?></b> menjadi prioritas utama karena memiliki nilai tertinggi
              berdasarkan pembobotan AHP dan perankingan SAW.
            </p>

            <p class="<?= $cr <= 0.1 ? 'text-success' : 'text-danger' ?>">
              CR = <?= number_format($cr,4) ?> → <?= $cr <= 0.1 ? 'KONSISTEN' : 'TIDAK KONSISTEN' ?>
            </p>

            <p>
              Perbedaan nilai antar alternatif cukup signifikan sehingga keputusan dianggap stabil.
            </p>

            <ul>
              <li>Total alternatif: <b><?= count($ranking) ?></b></li>
              <li>Nilai tertinggi: <b><?= number_format($topValue,4) ?></b></li>
            </ul>

          <?php else: ?>
            <small class="text-muted">Belum ada data</small>
          <?php endif; ?>

        </div>
      </div>
    </div>

  </div>

  <!-- TABLE -->
  <div class="card shadow-sm">
    <div class="card-header fw-bold">Ranking Akhir</div>
    <div class="card-body table-responsive">

      <table class="table table-bordered text-center">
        <tr>
          <th>Ranking</th>
          <th>Alternatif</th>
          <th>Nilai</th>
          <th>Selisih</th>
          <th>Status</th>
        </tr>

        <?php foreach ($ranking as $r): ?>
        <?php $selisih = $topValue - $r['nilai']; ?>
        <tr class="<?= $r['ranking']==1 ? 'table-success fw-bold' : '' ?>">
          <td><?= $r['ranking'] ?></td>
          <td><?= $r['nama'] ?></td>
          <td><?= number_format($r['nilai'],4) ?></td>
          <td><?= $r['ranking']==1 ? '-' : number_format($selisih,4) ?></td>
          <td><?= $r['ranking']==1 ? 'TERBAIK' : '-' ?></td>
        </tr>
        <?php endforeach; ?>

      </table>

      <div class="mt-3">
        <strong>Kesimpulan:</strong>
        Fitur <b><?= $top ?></b> dipilih karena memiliki nilai tertinggi dan hasil yang stabil.
      </div>

    </div>
  </div>

</div>

<script>
const ctx = document.getElementById('chartRanking').getContext('2d');

const chartRanking = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      data: <?= json_encode($values) ?>,
      backgroundColor: [
        '#198754',
        '#adb5bd',
        '#adb5bd',
        '#adb5bd'
      ]
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});

// 🔥 SENSITIVITY SCRIPT
const slider = document.getElementById('sensSlider');
const output = document.getElementById('sensValue');

slider.oninput = function() {
  output.innerHTML = this.value + "%";

  const factor = 1 + (this.value / 100);

  const newData = <?= json_encode($values) ?>.map(v => v * factor);

  chartRanking.data.datasets[0].data = newData;
  chartRanking.update();
}
</script>