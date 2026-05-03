<?php
require_once __DIR__ . '/../config/koneksi.php';

// Ambil semua kriteria dari database
$qKriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria");
$kriteria = [];
while ($row = mysqli_fetch_assoc($qKriteria)) {
    $kriteria[] = $row;
}
$n = count($kriteria);
?>

<div style="padding: 2rem; max-width: 900px; margin: auto;">
    <h2>Input Matriks Perbandingan AHP</h2>
    <p style="color:#666;">Isi nilai perbandingan antar kriteria menggunakan skala Saaty (1-9).<br>
    Diagonal otomatis bernilai 1. Nilai bawah diagonal otomatis diisi kebalikannya.</p>

    <!-- Panduan skala -->
    <table border="1" cellpadding="6" style="border-collapse:collapse; margin-bottom:1.5rem; font-size:13px;">
        <tr style="background:#f0f0f0;">
            <th>Nilai</th><th>Arti</th>
        </tr>
        <tr><td style="text-align:center;">1</td><td>Sama penting</td></tr>
        <tr><td style="text-align:center;">3</td><td>Sedikit lebih penting</td></tr>
        <tr><td style="text-align:center;">5</td><td>Lebih penting</td></tr>
        <tr><td style="text-align:center;">7</td><td>Sangat lebih penting</td></tr>
        <tr><td style="text-align:center;">9</td><td>Mutlak lebih penting</td></tr>
        <tr><td style="text-align:center;">2,4,6,8</td><td>Nilai antara</td></tr>
    </table>

    <!-- Form matriks -->
    <form method="POST" action="?page=simpan_ahp">
        <table border="1" cellpadding="8" style="border-collapse:collapse; width:100%;">
            <tr style="background:#f0f0f0;">
                <th>Kriteria</th>
                <?php foreach ($kriteria as $k): ?>
                    <th><?= $k['nama_kriteria'] ?></th>
                <?php endforeach; ?>
            </tr>

            <?php foreach ($kriteria as $i => $baris): ?>
            <tr>
                <td><strong><?= $baris['nama_kriteria'] ?></strong></td>
                <?php foreach ($kriteria as $j => $kolom): ?>
                <td style="text-align:center; background:<?= $i === $j ? '#e8f4f8' : '' ?>">
                    <?php if ($i === $j): ?>
                        <!-- Diagonal = 1, tidak bisa diubah -->
                        <input type="hidden"
                               name="matriks[<?= $baris['id_kriteria'] ?>][<?= $kolom['id_kriteria'] ?>]"
                               value="1">
                        <strong>1</strong>

                    <?php elseif ($i < $j): ?>
                        <!-- Segitiga atas: user isi -->
                        <select name="matriks[<?= $baris['id_kriteria'] ?>][<?= $kolom['id_kriteria'] ?>]"
                                style="width:60px;">
                            <?php
                            $skala = [
                                '1/9','1/8','1/7','1/6','1/5',
                                '1/4','1/3','1/2',
                                '1','2','3','4','5','6','7','8','9'
                            ];
                            foreach ($skala as $s):
                            ?>
                                <option value="<?= $s ?>" <?= $s=='1' ? 'selected' : '' ?>>
                                    <?= $s ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    <?php else: ?>
                        <!-- Segitiga bawah: otomatis kebalikan, tampil saja -->
                        <span style="color:#999; font-size:12px;">otomatis</span>
                        <input type="hidden"
                               name="matriks[<?= $baris['id_kriteria'] ?>][<?= $kolom['id_kriteria'] ?>]"
                               value="auto">
                    <?php endif; ?>
                </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </table>

        <br>
        <button type="submit"
                style="padding:10px 30px; background:#007bff; color:white;
                       border:none; border-radius:6px; font-size:16px; cursor:pointer;">
            Hitung AHP & Simpan
        </button>
    </form>
</div>