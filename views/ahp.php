<?php
require_once __DIR__ . '/../controllers/AhpController.php';
?>

<div class="app-container">

  <!-- HEADER + NAV -->
  <div class="section-header">
    <div>
      <h2 class="mb-1">Dashboard AHP</h2>
      <small class="text-muted">
        Pembobotan kriteria dan uji konsistensi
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
    AHP digunakan untuk menentukan bobot prioritas antar kriteria berdasarkan perbandingan berpasangan.
  </div>

  <!-- SUMMARY -->
  <div class="row g-3 mb-4">

    <div class="col-md-4">
      <div class="card shadow-sm border-primary h-100">
        <div class="card-body">
          <small class="text-muted">Jumlah Kriteria</small>
          <h5 class="mb-1"><?= count($kriteria) ?></h5>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-success h-100">
        <div class="card-body">
          <small class="text-muted">Nilai CR</small>
          <h5 class="mb-1"><?= round($hasil['cr']['CR'],4) ?></h5>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-warning h-100">
        <div class="card-body">
          <small class="text-muted">Status</small>
          <h5 class="mb-1">
            <span class="badge <?= $hasil['cr']['konsisten'] ? 'bg-success' : 'bg-danger' ?>">
              <?= $hasil['cr']['konsisten'] ? 'KONSISTEN' : 'TIDAK' ?>
            </span>
          </h5>
        </div>
      </div>
    </div>

  </div>

  <!-- MATRKS -->
  <div class="card shadow-sm mb-4">
    <div class="card-header fw-bold">Matriks Perbandingan</div>
    <div class="card-body table-responsive">

      <table class="table table-bordered table-striped text-center">
        <tr>
          <th>Kriteria</th>
          <?php foreach ($kriteria as $k): ?>
            <th><?= $k['nama_kriteria'] ?></th>
          <?php endforeach; ?>
        </tr>

        <?php foreach ($kriteria as $i => $row): ?>
        <tr>
          <td class="fw-bold"><?= $row['nama_kriteria'] ?></td>
          <?php foreach ($kriteria as $j => $col): ?>
            <td><?= round($hasil['matriks'][$i][$j], 4) ?></td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
      </table>

    </div>
  </div>

  <!-- BOBOT -->
  <div class="card shadow-sm mb-4">
    <div class="card-header fw-bold">Bobot Kriteria</div>
    <div class="card-body">

      <table class="table table-bordered text-center">
        <tr>
          <th>Kriteria</th>
          <th>Bobot</th>
          <th>%</th>
        </tr>

        <?php foreach ($kriteria as $i => $k): ?>
        <tr>
          <td><?= $k['nama_kriteria'] ?></td>
          <td><?= round($hasil['bobot'][$i], 4) ?></td>
          <td><?= round($hasil['bobot'][$i] * 100, 2) ?>%</td>
        </tr>
        <?php endforeach; ?>

      </table>

    </div>
  </div>

  <!-- UJI KONSISTENSI -->
  <div class="card shadow-sm">
    <div class="card-header fw-bold">Uji Konsistensi</div>
    <div class="card-body">

      <table class="table table-bordered">
        <tr><td>λ max</td><td><?= round($hasil['cr']['lambda_max'],4) ?></td></tr>
        <tr><td>CI</td><td><?= round($hasil['cr']['CI'],4) ?></td></tr>
        <tr><td>CR</td><td><?= round($hasil['cr']['CR'],4) ?></td></tr>
        <tr>
          <td>Status</td>
          <td>
            <span class="badge <?= $hasil['cr']['konsisten'] ? 'bg-success' : 'bg-danger' ?>">
              <?= $hasil['cr']['konsisten'] ? 'KONSISTEN (CR ≤ 0.1)' : 'TIDAK KONSISTEN' ?>
            </span>
          </td>
        </tr>
      </table>

    </div>
  </div>

</div>