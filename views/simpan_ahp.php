<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../controllers/AhpController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ?page=input_ahp');
    exit;
}

// Ambil kriteria dari DB
$qKriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria");
$kriteria = [];
while ($row = mysqli_fetch_assoc($qKriteria)) {
    $kriteria[] = $row;
}
$n = count($kriteria);

// ======================================
// Bangun matriks dari input form
// ======================================
$inputMatriks = $_POST['matriks'];
$matriks = [];

for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n; $j++) {
        $id_i = $kriteria[$i]['id_kriteria'];
        $id_j = $kriteria[$j]['id_kriteria'];
        $val  = $inputMatriks[$id_i][$id_j];

        if ($i === $j) {
            $matriks[$i][$j] = 1;

        } elseif ($i < $j) {
            // Konversi string pecahan seperti "1/3" ke desimal
            if (strpos($val, '/') !== false) {
                [$num, $den] = explode('/', $val);
                $matriks[$i][$j] = floatval($num) / floatval($den);
            } else {
                $matriks[$i][$j] = floatval($val);
            }

        } else {
            // Segitiga bawah = kebalikan dari segitiga atas
            $matriks[$i][$j] = 1 / $matriks[$j][$i];
        }
    }
}

// ======================================
// Simpan ke tabel perbandingan_ahp
// ======================================
// Hapus data lama dulu
mysqli_query($conn, "DELETE FROM perbandingan_ahp");

for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n; $j++) {
        $id_i = $kriteria[$i]['id_kriteria'];
        $id_j = $kriteria[$j]['id_kriteria'];
        $val  = $matriks[$i][$j];

        mysqli_query($conn, "
            INSERT INTO perbandingan_ahp
                (id_kriteria_1, id_kriteria_2, nilai_perbandingan)
            VALUES
                ($id_i, $id_j, $val)
        ");
    }
}

// ======================================
// Jalankan AHP dengan matriks baru
// ======================================
$hasil = hitungAHP($matriks);

// Simpan bobot ke tabel kriteria
for ($i = 0; $i < $n; $i++) {
    $bobot = round($hasil['bobot'][$i], 6);
    $id    = $kriteria[$i]['id_kriteria'];
    mysqli_query($conn, "UPDATE kriteria SET bobot_ahp = $bobot WHERE id_kriteria = $id");
}

// Redirect ke hasil SPK
header('Location: ?page=hasil_spk&ahp=updated');
exit;
?>