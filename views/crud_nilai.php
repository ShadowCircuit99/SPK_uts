<?php
// ==============================
// HANDLE SAVE NILAI
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'hapus_satu') {
    $id     = (int) $_POST['id'];
    $id_alt = (int) $_POST['id_alternatif'];
    mysqli_query($conn, "DELETE FROM nilai_alternatif WHERE id=$id");
    header('Location: ?page=nilai&alt=' . $id_alt);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'simpan_nilai') {
    $id_alt = (int) $_POST['id_alternatif'];

    foreach ($_POST['nilai'] as $id_krit => $val) {
        $id_krit = (int) $id_krit;
        $val     = floatval($val);

        // Cek apakah sudah ada
        $cek = mysqli_query($conn, "SELECT id FROM nilai_alternatif WHERE id_alternatif=$id_alt AND id_kriteria=$id_krit");
        if (mysqli_num_rows($cek) > 0) {
            mysqli_query($conn, "UPDATE nilai_alternatif SET nilai=$val WHERE id_alternatif=$id_alt AND id_kriteria=$id_krit");
        } else {
            mysqli_query($conn, "INSERT INTO nilai_alternatif (id_alternatif, id_kriteria, nilai) VALUES ($id_alt, $id_krit, $val)");
        }
    }

    header('Location: ?page=nilai&alt=' . $id_alt . '&saved=1');
    exit;
}

// ==============================
// AMBIL DATA
// ==============================
$kriterias   = [];
$qk = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria");
while ($row = mysqli_fetch_assoc($qk)) $kriterias[] = $row;

$alternatifs = [];
$qa = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id_alternatif");
while ($row = mysqli_fetch_assoc($qa)) $alternatifs[] = $row;

// Alternatif yang sedang dipilih (dari ?alt=id)
$selectedAlt = isset($_GET['alt']) ? (int) $_GET['alt'] : ($alternatifs[0]['id_alternatif'] ?? null);

// Nilai yang sudah tersimpan untuk alternatif terpilih
$existingNilai = [];
if ($selectedAlt) {
    $qn = mysqli_query($conn, "SELECT * FROM nilai_alternatif WHERE id_alternatif=$selectedAlt");
    while ($row = mysqli_fetch_assoc($qn)) {
        $existingNilai[$row['id_kriteria']] = $row['nilai'];
    }
}

// Nama alternatif terpilih
$namaAltTerpilih = '';
foreach ($alternatifs as $a) {
    if ($a['id_alternatif'] == $selectedAlt) {
        $namaAltTerpilih = $a['nama_alternatif'];
    }
}

// Ringkasan semua nilai (tabel bawah)
$semuaNilai = [];
$qall = mysqli_query($conn, "SELECT na.*, a.nama_alternatif, k.nama_kriteria, k.jenis 
                              FROM nilai_alternatif na
                              JOIN alternatif a ON a.id_alternatif = na.id_alternatif
                              JOIN kriteria k ON k.id_kriteria = na.id_kriteria
                              ORDER BY a.id_alternatif, k.id_kriteria");
while ($row = mysqli_fetch_assoc($qall)) $semuaNilai[] = $row;
?>

<style>
  .crud-wrap { max-width: 960px; margin: 2rem auto; padding: 0 1rem; font-family: 'Segoe UI', sans-serif; }
  .crud-wrap h2 { font-size: 1.5rem; margin-bottom: 1.2rem; color: #1e293b; border-left: 4px solid #f59e0b; padding-left: .75rem; }
  .form-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
  .form-card h3 { margin: 0 0 1.2rem; font-size: 1rem; color: #475569; }
  .alt-tabs { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1.5rem; }
  .alt-tab { padding: .45rem 1rem; border-radius: 20px; border: 1px solid #cbd5e1; text-decoration: none; color: #475569; font-size: .85rem; transition: all .15s; }
  .alt-tab:hover { background: #fef3c7; border-color: #f59e0b; }
  .alt-tab.active { background: #f59e0b; color: #fff; border-color: #f59e0b; font-weight: 600; }
  .nilai-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
  @media(max-width:600px){ .nilai-grid { grid-template-columns: 1fr; } }
  .nilai-item label { display: block; font-size: .85rem; color: #64748b; margin-bottom: .3rem; }
  .nilai-item input { width: 100%; box-sizing: border-box; padding: .55rem .85rem; border: 1px solid #cbd5e1; border-radius: 7px; font-size: .95rem; outline: none; transition: border .2s; }
  .nilai-item input:focus { border-color: #f59e0b; }
  .badge-jenis { font-size: .72rem; padding: .15rem .5rem; border-radius: 10px; margin-left: .4rem; vertical-align: middle; }
  .badge-benefit { background: #d1fae5; color: #065f46; }
  .badge-cost    { background: #fee2e2; color: #991b1b; }
  .btn { padding: .6rem 1.4rem; border: none; border-radius: 7px; font-size: .9rem; cursor: pointer; font-weight: 600; transition: opacity .15s; }
  .btn:hover { opacity: .85; }
  .btn-primary { background: #f59e0b; color: #fff; }
  .btn-danger  { background: #ef4444; color: #fff; }
  .alert-success { background: #d1fae5; color: #065f46; border-radius: 8px; padding: .7rem 1rem; margin-bottom: 1rem; font-size: .9rem; }

  /* Ringkasan tabel */
  .section-title { font-size: 1.1rem; font-weight: 600; color: #1e293b; margin: 2rem 0 .8rem; border-left: 4px solid #94a3b8; padding-left: .7rem; }
  table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.06); font-size: .88rem; }
  thead { background: #f59e0b; color: #fff; }
  th, td { padding: .65rem 1rem; text-align: left; }
  tbody tr:nth-child(even) { background: #fafafa; }
  tbody tr:hover { background: #fffbeb; }
  .hapus-form { display: inline; }
</style>

<div class="crud-wrap">
  <h2>🔢 Input Nilai Alternatif</h2>

  <?php if (isset($_GET['saved'])): ?>
    <div class="alert-success">✅ Nilai berhasil disimpan!</div>
  <?php endif; ?>

  <?php if (empty($alternatifs)): ?>
    <div style="color:#94a3b8;padding:1rem;">Tambah alternatif terlebih dahulu.</div>
  <?php else: ?>

  <div class="form-card">
    <h3>Pilih Alternatif:</h3>

    <!-- Tab pilih alternatif -->
    <div class="alt-tabs">
      <?php foreach ($alternatifs as $a): ?>
        <a href="?page=nilai&alt=<?= $a['id_alternatif'] ?>"
           class="alt-tab <?= $a['id_alternatif'] == $selectedAlt ? 'active' : '' ?>">
          <?= htmlspecialchars($a['nama_alternatif']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Form input nilai -->
    <?php if ($selectedAlt): ?>
    <h3>Nilai untuk: <strong><?= htmlspecialchars($namaAltTerpilih) ?></strong></h3>
    <form method="POST" action="?page=nilai">
      <input type="hidden" name="action" value="simpan_nilai">
      <input type="hidden" name="id_alternatif" value="<?= $selectedAlt ?>">
      <div class="nilai-grid">
        <?php foreach ($kriterias as $k): ?>
        <div class="nilai-item">
          <label>
            <?= htmlspecialchars($k['nama_kriteria']) ?>
            <span class="badge-jenis badge-<?= $k['jenis'] ?>"><?= strtoupper($k['jenis']) ?></span>
          </label>
          <input type="number" step="any" name="nilai[<?= $k['id_kriteria'] ?>]"
                 value="<?= $existingNilai[$k['id_kriteria']] ?? '' ?>"
                 placeholder="Masukkan nilai..." required>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="margin-top:1.2rem;">
        <button type="submit" class="btn btn-primary">💾 Simpan Nilai</button>
      </div>
    </form>
    <?php endif; ?>
  </div>

  <?php endif; ?>

  <!-- ================================ -->
  <!-- RINGKASAN SEMUA NILAI            -->
  <!-- ================================ -->
  <div class="section-title">📊 Ringkasan Semua Nilai</div>

  <?php if (empty($semuaNilai)): ?>
    <p style="color:#94a3b8;">Belum ada nilai yang diinput.</p>
  <?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Alternatif</th>
        <th>Kriteria</th>
        <th>Jenis</th>
        <th>Nilai</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($semuaNilai as $n): ?>
      <tr>
        <td><?= htmlspecialchars($n['nama_alternatif']) ?></td>
        <td><?= htmlspecialchars($n['nama_kriteria']) ?></td>
        <td><span class="badge-jenis badge-<?= $n['jenis'] ?>"><?= strtoupper($n['jenis']) ?></span></td>
        <td><?= $n['nilai'] ?></td>
        <td>
          <form method="POST" action="?page=nilai" class="hapus-form"
                onsubmit="return confirm('Hapus nilai ini?')">
            <input type="hidden" name="action" value="hapus_satu">
            <input type="hidden" name="id" value="<?= $n['id'] ?>">
            <input type="hidden" name="id_alternatif" value="<?= $n['id_alternatif'] ?>">
            <button type="submit" class="btn btn-danger" style="font-size:.78rem;padding:.3rem .8rem">Hapus</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>