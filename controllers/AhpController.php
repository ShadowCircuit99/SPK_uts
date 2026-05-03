<?php
require_once __DIR__ . '/../config/koneksi.php';

// ======================================
// FUNGSI 1: Hitung jumlah tiap kolom
// ======================================
function hitungJumlahKolom($matriks) {
    $n = count($matriks);
    $jumlah = array_fill(0, $n, 0);

    for ($j = 0; $j < $n; $j++) {
        for ($i = 0; $i < $n; $i++) {
            $jumlah[$j] += $matriks[$i][$j];
        }
    }
    return $jumlah;
}

// ======================================
// FUNGSI 2: Normalisasi matriks
// ======================================
function normalisasiMatriks($matriks, $jumlahKolom) {
    $n = count($matriks);
    $normal = [];

    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            $normal[$i][$j] = $matriks[$i][$j] / $jumlahKolom[$j];
        }
    }
    return $normal;
}

// ======================================
// FUNGSI 3: Hitung bobot prioritas
// ======================================
function hitungBobot($matriksNormal) {
    $n = count($matriksNormal);
    $bobot = [];

    for ($i = 0; $i < $n; $i++) {
        $bobot[$i] = array_sum($matriksNormal[$i]) / $n;
    }
    return $bobot;
}

// ======================================
// FUNGSI 4: Hitung Consistency Ratio
// ======================================
function hitungCR($matriks, $bobot) {
    $n = count($matriks);
    $RI = [0, 0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];

    $lambdaMax = 0;
    for ($i = 0; $i < $n; $i++) {
        $jumlahBaris = 0;
        for ($j = 0; $j < $n; $j++) {
            $jumlahBaris += $matriks[$i][$j] * $bobot[$j];
        }
        $lambdaMax += $jumlahBaris / $bobot[$i];
    }
    $lambdaMax = $lambdaMax / $n;

    $CI = ($lambdaMax - $n) / ($n - 1);
    $CR = ($RI[$n] > 0) ? $CI / $RI[$n] : 0;

    return [
        'lambda_max' => $lambdaMax,
        'CI'         => $CI,
        'CR'         => $CR,
        'konsisten'  => $CR <= 0.1
    ];
}

// ======================================
// FUNGSI UTAMA: Jalankan semua AHP
// ======================================
function hitungAHP($matriks) {
    $jumlahKolom   = hitungJumlahKolom($matriks);
    $matriksNormal = normalisasiMatriks($matriks, $jumlahKolom);
    $bobot         = hitungBobot($matriksNormal);
    $cr            = hitungCR($matriks, $bobot);

    return [
        'matriks'        => $matriks,
        'jumlah_kolom'   => $jumlahKolom,
        'matriks_normal' => $matriksNormal,
        'bobot'          => $bobot,
        'cr'             => $cr
    ];
}

// ======================================
// FUNGSI BARU: Baca matriks dari DB
// ======================================
function bacaMatriksDariDB($conn, $kriteria) {
    $n = count($kriteria);

    // Buat matriks default isi 1 semua
    $matriks = array_fill(0, $n, array_fill(0, $n, 1));

    // Ambil semua data dari tabel perbandingan_ahp
    $q = mysqli_query($conn, "SELECT * FROM perbandingan_ahp");
    $dbData = [];
    while ($row = mysqli_fetch_assoc($q)) {
        $dbData[$row['id_kriteria_1']][$row['id_kriteria_2']] = $row['nilai_perbandingan'];
    }

    // Susun ke array 2D berurutan sesuai index kriteria
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            $id_i = $kriteria[$i]['id_kriteria'];
            $id_j = $kriteria[$j]['id_kriteria'];
            if (isset($dbData[$id_i][$id_j])) {
                $matriks[$i][$j] = floatval($dbData[$id_i][$id_j]);
            }
        }
    }

    return $matriks;
}

// ======================================
// AMBIL DATA KRITERIA DARI DATABASE
// ======================================
$query = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria");
$kriteria = [];
while ($row = mysqli_fetch_assoc($query)) {
    $kriteria[] = $row;
}
$n = count($kriteria);

// ======================================
// TENTUKAN SUMBER MATRIKS
// Cek apakah sudah ada data di DB
// ======================================
$cekDB = mysqli_query($conn, "SELECT COUNT(*) as total FROM perbandingan_ahp");
$total = mysqli_fetch_assoc($cekDB)['total'];

if ($total > 0) {
    // Ada data dari form — pakai dari database
    $matriks = bacaMatriksDariDB($conn, $kriteria);
} else {
    // Belum ada input — pakai data default sementara
    $matriks = [
        [1,   1/3, 1/2, 2  ],
        [3,   1,   2,   4  ],
        [2,   1/2, 1,   3  ],
        [1/2, 1/4, 1/3, 1  ],
    ];
}

// ======================================
// JALANKAN PERHITUNGAN AHP
// ======================================
$hasil = hitungAHP($matriks);

// Simpan bobot hasil AHP ke tabel kriteria
for ($i = 0; $i < $n; $i++) {
    $bobot = round($hasil['bobot'][$i], 6);
    $id    = $kriteria[$i]['id_kriteria'];
    mysqli_query($conn, "UPDATE kriteria SET bobot_ahp = $bobot WHERE id_kriteria = $id");
}
?>