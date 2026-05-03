<?php
require_once __DIR__ . '/../controllers/AhpController.php';
require_once __DIR__ . '/../controllers/SawController.php';

$ranking = $hasilSAW['ranking'] ?? [];
$top = $ranking[0]['nama'] ?? '-';
?>

<div class="app-container">

  <!-- HEADER + NAV -->
  <div class="section-header">
    <div>
      <h2 class="mb-1">Dashboard SAW</h2>
      <small class="text-muted">
        Matriks keputusan, normalisasi, dan nilai preferensi
      </small>
    </div>

    <div class="section-actions">
      <a href="?page=ahp" class="btn btn-primary btn-sm">AHP</a>
      <a href="?page=saw" class="btn btn-warning btn-sm">SAW</a>
      <a href="?page=hasil" class="btn btn-success btn-sm">Hasil</a>
    </div>
  </div>

  <!-- INFO -->
  <div class="alert alert-info">
    Benefit = semakin besar semakin baik, Cost = semakin kecil semakin baik.
  </div>

  <!-- SUMMARY -->
  <div class="row g-3 mb-4">

    <div class="col-md-4">
      <div class="card shadow-sm border-primary h-100">
        <div class="card-body">
          <small class="text-muted">Jumlah Alternatif</small>
          <h5 class="mb-1"><?= count($ranking) ?></h5>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-success h-100">
        <div class="card-body">
          <small class="text-muted">Fitur Terbaik</small>
          <h5 class="mb-1"><?= $top ?></h5>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-warning h-100">
        <div class="card-body">
          <small class="text-muted">Metode</small>
          <h5 class="mb-1">SAW</h5>
        </div>
      </div>
    </div>

  </div>

  <!-- MATRKS KEPUTUSAN -->
  <div class="card shadow-sm mb-4">
    <div class="card-header fw-bold">Matriks Keputusan</div>
    <div class="card-body table-responsive">

      <table class="table table-bordered table-striped text-center">
        <tr>
          <th>Alternatif</th>
          <?php foreach ($hasilSAW['kriteria'] as $k): ?>
            <th>
              <?= $k['nama_kriteria'] ?><br>
              <span class="badge <?= $k['jenis']=='benefit' ? 'bg-success' : 'bg-danger' ?>">
                <?= strtoupper($k['jenis']) ?>
              </span>
            </th>
          <?php endforeach; ?>
        </tr>

        <?php foreach ($hasilSAW['alternatif'] as $a): ?>
        <tr>
          <td class="fw-bold"><?= $a['nama_alternatif'] ?></td>
          <?php foreach ($hasilSAW['kriteria'] as $k): ?>
            <td>
              <?= $hasilSAW['nilai'][$a['id_alternatif']][$k['id_kriteria']] ?? '-' ?>
            </td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>

      </table>

    </div>
  </div>

  <!-- NORMALISASI -->
  <div class="card shadow-sm mb-4">
    <div class="card-header fw-bold">Matriks Normalisasi</div>
    <div class="card-body table-responsive">

      <table class="table table-bordered text-center">
        <tr>
          <th>Alternatif</th>
          <?php foreach ($hasilSAW['kriteria'] as $k): ?>
            <th><?= $k['nama_kriteria'] ?></th>
          <?php endforeach; ?>
        </tr>

        <?php foreach ($hasilSAW['alternatif'] as $a): ?>
        <tr>
          <td class="fw-bold"><?= $a['nama_alternatif'] ?></td>
          <?php foreach ($hasilSAW['kriteria'] as $k): ?>
            <td>
              <?= round($hasilSAW['normal'][$a['id_alternatif']][$k['id_kriteria']],4) ?>
            </td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>

      </table>

    </div>
  </div>

  <!-- NILAI PREFERENSI -->
  <div class="card shadow-sm">
    <div class="card-header fw-bold">Nilai Preferensi (Vi)</div>
    <div class="card-body">

      <table class="table table-bordered text-center">
        <tr>
          <th>Alternatif</th>
          <th>Nilai</th>
        </tr>

        <?php foreach ($ranking as $r): ?>
        <tr class="<?= $r['ranking']==1 ? 'table-success fw-bold' : '' ?>">
          <td><?= $r['nama'] ?></td>
          <td><?= round($r['nilai'],4) ?></td>
        </tr>
        <?php endforeach; ?>

      </table>

    </div>
  </div>

</div>