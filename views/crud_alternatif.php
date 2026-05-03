<?php
// ==============================
// HANDLE FORM ACTIONS
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah') {
        $nama = mysqli_real_escape_string($conn, trim($_POST['nama_alternatif']));
        $ket  = mysqli_real_escape_string($conn, trim($_POST['keterangan'] ?? ''));
        mysqli_query($conn, "INSERT INTO alternatif (nama_alternatif, keterangan) VALUES ('$nama', '$ket')");

    } elseif ($action === 'edit') {
        $id   = (int) $_POST['id_alternatif'];
        $nama = mysqli_real_escape_string($conn, trim($_POST['nama_alternatif']));
        $ket  = mysqli_real_escape_string($conn, trim($_POST['keterangan'] ?? ''));
        mysqli_query($conn, "UPDATE alternatif SET nama_alternatif='$nama', keterangan='$ket' WHERE id_alternatif=$id");

    } elseif ($action === 'hapus') {
        $id = (int) $_POST['id_alternatif'];
        // Hapus nilai dulu (foreign key)
        mysqli_query($conn, "DELETE FROM nilai_alternatif WHERE id_alternatif=$id");
        mysqli_query($conn, "DELETE FROM alternatif WHERE id_alternatif=$id");
    }

    header('Location: ?page=alternatif');
    exit;
}

// Ambil semua alternatif
$result      = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id_alternatif");
$alternatifs = [];
while ($row = mysqli_fetch_assoc($result)) $alternatifs[] = $row;

// Edit mode
$editData = null;
if (isset($_GET['edit'])) {
    $eid = (int) $_GET['edit'];
    $r   = mysqli_query($conn, "SELECT * FROM alternatif WHERE id_alternatif=$eid");
    $editData = mysqli_fetch_assoc($r);
}
?>

<style>
  .crud-wrap { max-width: 860px; margin: 2rem auto; padding: 0 1rem; font-family: 'Segoe UI', sans-serif; }
  .crud-wrap h2 { font-size: 1.5rem; margin-bottom: 1.2rem; color: #1e293b; border-left: 4px solid #10b981; padding-left: .75rem; }
  .form-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
  .form-card h3 { margin: 0 0 1rem; font-size: 1rem; color: #475569; }
  .form-row { display: flex; gap: 1rem; flex-wrap: wrap; }
  .form-row input { flex: 1; min-width: 180px; padding: .55rem .85rem; border: 1px solid #cbd5e1; border-radius: 7px; font-size: .92rem; outline: none; transition: border .2s; }
  .form-row input:focus { border-color: #10b981; }
  .btn { padding: .55rem 1.2rem; border: none; border-radius: 7px; font-size: .9rem; cursor: pointer; font-weight: 600; transition: opacity .15s; }
  .btn:hover { opacity: .85; }
  .btn-primary   { background: #10b981; color: #fff; }
  .btn-warning   { background: #f59e0b; color: #fff; }
  .btn-danger    { background: #ef4444; color: #fff; }
  .btn-secondary { background: #94a3b8; color: #fff; }
  .btn-info      { background: #3b82f6; color: #fff; }
  table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
  thead { background: #10b981; color: #fff; }
  th, td { padding: .7rem 1rem; text-align: left; font-size: .9rem; }
  tbody tr:nth-child(even) { background: #f8fafc; }
  tbody tr:hover { background: #ecfdf5; }
  .td-action { display: flex; gap: .5rem; flex-wrap: wrap; }
</style>

<div class="crud-wrap">
  <h2>👥 Manajemen Alternatif</h2>

  <!-- FORM TAMBAH / EDIT -->
  <div class="form-card">
    <h3><?= $editData ? '✏️ Edit Alternatif' : '➕ Tambah Alternatif' ?></h3>
    <form method="POST" action="?page=alternatif">
      <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'tambah' ?>">
      <?php if ($editData): ?>
        <input type="hidden" name="id_alternatif" value="<?= $editData['id_alternatif'] ?>">
      <?php endif; ?>
      <div class="form-row">
        <input type="text" name="nama_alternatif" placeholder="Nama Alternatif" required
               value="<?= htmlspecialchars($editData['nama_alternatif'] ?? '') ?>">
        <input type="text" name="keterangan" placeholder="Keterangan (opsional)"
               value="<?= htmlspecialchars($editData['keterangan'] ?? '') ?>">
        <button type="submit" class="btn btn-primary"><?= $editData ? 'Simpan Perubahan' : 'Tambah' ?></button>
        <?php if ($editData): ?>
          <a href="?page=alternatif" class="btn btn-secondary" style="text-decoration:none;line-height:2">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- TABEL DATA -->
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Alternatif</th>
        <th>Keterangan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($alternatifs)): ?>
        <tr><td colspan="4" style="text-align:center;color:#94a3b8;">Belum ada data alternatif.</td></tr>
      <?php endif; ?>
      <?php foreach ($alternatifs as $i => $a): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($a['nama_alternatif']) ?></td>
        <td><?= htmlspecialchars($a['keterangan'] ?? '—') ?></td>
        <td>
          <div class="td-action">
            <a href="?page=alternatif&edit=<?= $a['id_alternatif'] ?>" class="btn btn-warning" style="text-decoration:none;font-size:.8rem">Edit</a>
            <a href="?page=nilai&alt=<?= $a['id_alternatif'] ?>" class="btn btn-info" style="text-decoration:none;font-size:.8rem">Input Nilai</a>
            <form method="POST" action="?page=alternatif" onsubmit="return confirm('Hapus alternatif ini beserta semua nilainya?')">
              <input type="hidden" name="action" value="hapus">
              <input type="hidden" name="id_alternatif" value="<?= $a['id_alternatif'] ?>">
              <button type="submit" class="btn btn-danger" style="font-size:.8rem">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>