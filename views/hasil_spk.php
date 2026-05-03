<?php
require_once __DIR__ . '/../controllers/AhpController.php';
require_once __DIR__ . '/../controllers/SawController.php';
?>

<div style="padding: 2rem; max-width: 960px; margin: auto;">

    <!-- ===== HASIL AHP ===== -->
    <h2>Hasil Perhitungan AHP</h2>

    <h3>Bobot Prioritas Kriteria</h3>
    <table border="1" cellpadding="8" style="border-collapse:collapse; width:100%;">
        <tr style="background:#f0f0f0;">
            <th>No</th>
            <th>Kriteria</th>
            <th>Jenis</th>
            <th>Bobot</th>
            <th>Persentase</th>
        </tr>
        <?php foreach ($kriteria as $i => $k): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $k['nama_kriteria'] ?></td>
            <td><?= $k['jenis'] ?></td>
            <td><?= round($hasil['bobot'][$i], 4) ?></td>
            <td><?= round($hasil['bobot'][$i] * 100, 2) ?>%</td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3 style="margin-top: 2rem;">Uji Konsistensi</h3>
    <table border="1" cellpadding="8" style="border-collapse:collapse;">
        <tr><td>λ max</td><td><?= round($hasil['cr']['lambda_max'], 4) ?></td></tr>
        <tr><td>CI</td><td><?= round($hasil['cr']['CI'], 4) ?></td></tr>
        <tr><td>CR</td><td><?= round($hasil['cr']['CR'], 4) ?></td></tr>
        <tr>
            <td>Status</td>
            <td style="color: <?= $hasil['cr']['konsisten'] ? 'green' : 'red' ?>; font-weight: bold;">
                <?= $hasil['cr']['konsisten'] ? 'KONSISTEN (CR <= 0.1)' : 'TIDAK KONSISTEN (CR > 0.1)' ?>
            </td>
        </tr>
    </table>

    <!-- ===== MATRIKS NORMALISASI SAW ===== -->
    <h2 style="margin-top: 2rem;">Matriks Normalisasi SAW</h2>
    <table border="1" cellpadding="8" style="border-collapse:collapse; width:100%;">
        <tr style="background:#f0f0f0;">
            <th>Alternatif</th>
            <?php foreach ($hasilSAW['kriteria'] as $k): ?>
                <th><?= $k['nama_kriteria'] ?><br><small>(<?= $k['jenis'] ?>)</small></th>
            <?php endforeach; ?>
        </tr>
        <?php foreach ($hasilSAW['alternatif'] as $a): ?>
        <tr>
            <td><strong><?= $a['nama_alternatif'] ?></strong></td>
            <?php foreach ($hasilSAW['kriteria'] as $k): ?>
                <td><?= round($hasilSAW['normal'][$a['id_alternatif']][$k['id_kriteria']], 4) ?></td>
            <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- ===== RANKING AKHIR ===== -->
<h2 style="margin-top: 2rem;">Ranking Akhir SPK</h2>
<table border="1" cellpadding="8" style="border-collapse:collapse; width:100%;">
    <tr style="background:#f0f0f0;">
        <th>Ranking</th>
        <th>Alternatif</th>
        <th>Nilai Preferensi</th>
        <th>Status</th>
    </tr>
    <?php foreach ($hasilSAW['ranking'] as $r): ?>
    <tr style="<?= $r['ranking'] == 1 ? 'background:#d4edda; font-weight:bold;' : '' ?>">
        <td style="text-align:center;"><?= $r['ranking'] ?></td>
        <td><?= $r['nama'] ?></td>
        <td style="text-align:center;"><?= $r['nilai'] ?></td>
        <td><?= $r['ranking'] == 1 ? '★ TERBAIK' : '-' ?></td>
    </tr>
    <?php endforeach; ?>
</table>