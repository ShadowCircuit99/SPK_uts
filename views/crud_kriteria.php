<?php
// ==============================
// HANDLE FORM ACTIONS
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah') {
        $nama  = mysqli_real_escape_string($conn, trim($_POST['nama_kriteria']));
        $jenis = $_POST['jenis'] === 'cost' ? 'cost' : 'benefit';
        mysqli_query($conn, "INSERT INTO kriteria (nama_kriteria, jenis) VALUES ('$nama', '$jenis')");

    } elseif ($action === 'edit') {
        $id    = (int) $_POST['id_kriteria'];
        $nama  = mysqli_real_escape_string($conn, trim($_POST['nama_kriteria']));
        $jenis = $_POST['jenis'] === 'cost' ? 'cost' : 'benefit';
        mysqli_query($conn, "UPDATE kriteria SET nama_kriteria='$nama', jenis='$jenis' WHERE id_kriteria=$id");

    } elseif ($action === 'hapus') {
        $id = (int) $_POST['id_kriteria'];
        mysqli_query($conn, "DELETE FROM kriteria WHERE id_kriteria=$id");
    }

    header('Location: ?page=kriteria');
    exit;
}

// Ambil semua kriteria
$result  = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria");
$kriterias = [];
while ($row = mysqli_fetch_assoc($result)) $kriterias[] = $row;

// Edit mode — cek apakah ada ?edit=id
$editData = null;
if (isset($_GET['edit'])) {
    $eid = (int) $_GET['edit'];
    $r   = mysqli_query($conn, "SELECT * FROM kriteria WHERE id_kriteria=$eid");
    $editData = mysqli_fetch_assoc($r);
}
?>

<style>
  .crud-wrap { max-width: 860px; margin: 2rem auto; padding: 0 1rem; font-family: 'Segoe UI', sans-serif; }
  .crud-wrap h2 { font-size: 1.5rem; margin-bottom: 1.2rem; color: #1e293b; border-left: 4px solid #6366f1; padding-left: .75rem; }

  /* Form */
  .form-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
  .form-card h3 { margin: 0 0 1rem; font-size: 1rem; color: #475569; }
  .form-row { display: flex; gap: 1rem; flex-wrap: wrap; }
  .form-row input, .form-row select { flex: 1; min-width: 180px; padding: .55rem .85rem; border: 1px solid #cbd5e1; border-radius: 7px; font-size: .92rem; outline: none; transition: border .2s; }
  .form-row input:focus, .form-row select:focus { border-color: #6366f1; }
  .btn { padding: .55rem 1.2rem; border: none; border-radius: 7px; font-size: .9rem; cursor: pointer; font-weight: 600; transition: opacity .15s; }
  .btn:hover { opacity: .85; }
  .btn-primary { background: #6366f1; color: #fff; }
  .btn-warning { background: #f59e0b; color: #fff; }
  .btn-danger  { background: #ef4444; color: #fff; }
  .btn-secondary { background: #94a3b8; color: #fff; }

  /* Table */
  table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
  thead { background: #6366f1; color: #fff; }
  th, td { padding: .7rem 1rem; text-align: left; font-size: .9rem; }
  tbody tr:nth-child(even) { background: #f8fafc; }
  tbody tr:hover { background: #eef2ff; }
  .badge { display: inline-block; padding: .2rem .6rem; border-radius: 20px; font-size: .78rem; font-weight: 600; }
  .badge-benefit { background: #d1fae5; color: #065f46; }
  .badge-cost    { background: #fee2e2; color: #991b1b; }
  .td-action { display: flex; gap: .5rem; }
</style>

<div class="crud-wrap">
  <h2>📋 Manajemen Kriteria</h2>

  <!-- FORM TAMBAH / EDIT -->
  <div class="form-card">
    <h3><?= $editData ? '✏️ Edit Kriteria' : '➕ Tambah Kriteria' ?></h3>
    <form method="POST" action="?page=kriteria">
      <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'tambah' ?>">
      <?php if ($editData): ?>
        <input type="hidden" name="id_kriteria" value="<?= $editData['id_kriteria'] ?>">
      <?php endif; ?>
      <div class="form-row">
        <input type="text" name="nama_kriteria" placeholder="Nama Kriteria" required
               value="<?= htmlspecialchars($editData['nama_kriteria'] ?? '') ?>">
        <select name="jenis">
          <option value="benefit" <?= ($editData['jenis'] ?? '') === 'benefit' ? 'selected' : '' ?>>Benefit</option>
          <option value="cost"    <?= ($editData['jenis'] ?? '') === 'cost'    ? 'selected' : '' ?>>Cost</option>
        </select>
        <button type="submit" class="btn btn-primary"><?= $editData ? 'Simpan Perubahan' : 'Tambah' ?></button>
        <?php if ($editData): ?>
          <a href="?page=kriteria" class="btn btn-secondary" style="text-decoration:none;line-height:2">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- TABEL DATA -->
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Kriteria</th>
        <th>Jenis</th>
        <th>Bobot AHP</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($kriterias)): ?>
        <tr><td colspan="5" style="text-align:center;color:#94a3b8;">Belum ada data kriteria.</td></tr>
      <?php endif; ?>
      <?php foreach ($kriterias as $i => $k): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
        <td>
          <span class="badge badge-<?= $k['jenis'] ?>"><?= strtoupper($k['jenis']) ?></span>
        </td>
        <td><?= $k['bobot_ahp'] ? number_format($k['bobot_ahp'], 4) : '<span style="color:#94a3b8">—</span>' ?></td>
        <td>
          <div class="td-action">
            <a href="?page=kriteria&edit=<?= $k['id_kriteria'] ?>" class="btn btn-warning" style="text-decoration:none;font-size:.8rem">Edit</a>
            <form method="POST" action="?page=kriteria" onsubmit="return confirm('Hapus kriteria ini?')">
              <input type="hidden" name="action" value="hapus">
              <input type="hidden" name="id_kriteria" value="<?= $k['id_kriteria'] ?>">
              <button type="submit" class="btn btn-danger" style="font-size:.8rem">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>