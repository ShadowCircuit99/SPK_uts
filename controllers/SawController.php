<?php
require_once __DIR__ . '/../config/koneksi.php';

// ======================================
// FUNGSI 1: Ambil data dari database
// ======================================
function ambilDataSAW($conn) {
    // Ambil kriteria + bobotnya dari AHP
    $qKriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria");
    $kriteria = [];
    while ($row = mysqli_fetch_assoc($qKriteria)) {
        $kriteria[] = $row;
    }

    // Ambil semua alternatif
    $qAlternatif = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id_alternatif");
    $alternatif = [];
    while ($row = mysqli_fetch_assoc($qAlternatif)) {
        $alternatif[] = $row;
    }

    // Ambil nilai tiap alternatif per kriteria
    $nilai = [];
    $qNilai = mysqli_query($conn, "SELECT * FROM nilai_alternatif");
    while ($row = mysqli_fetch_assoc($qNilai)) {
        // Susun: nilai[id_alternatif][id_kriteria] = nilai
        $nilai[$row['id_alternatif']][$row['id_kriteria']] = $row['nilai'];
    }

    return [$kriteria, $alternatif, $nilai];
}

// ======================================
// FUNGSI 2: Normalisasi matriks SAW
// Benefit: Xij / max(kolom)
// Cost:    min(kolom) / Xij
// ======================================
function normalisasiSAW($kriteria, $alternatif, $nilai) {
    $normal = [];

    foreach ($kriteria as $k) {
        $kid = $k['id_kriteria'];

        // Kumpulkan semua nilai untuk kriteria ini
        $kolomNilai = [];
        foreach ($alternatif as $a) {
            $aid = $a['id_alternatif'];
            $kolomNilai[] = $nilai[$aid][$kid] ?? 0;
        }

        $maxNilai = max($kolomNilai);
        $minNilai = min($kolomNilai);

        // Normalisasi tiap alternatif
        foreach ($alternatif as $a) {
            $aid = $a['id_alternatif'];
            $x   = $nilai[$aid][$kid] ?? 0;

            if ($k['jenis'] == 'benefit') {
                // Benefit: bagi dengan nilai maksimum
                $normal[$aid][$kid] = ($maxNilai > 0) ? $x / $maxNilai : 0;
            } else {
                // Cost: bagi minimum dengan nilai sekarang
                $normal[$aid][$kid] = ($x > 0) ? $minNilai / $x : 0;
            }
        }
    }

    return $normal;
}

// ======================================
// FUNGSI 3: Hitung nilai preferensi Vi
// Vi = jumlah (bobot_j × normalisasi_ij)
// ======================================
function hitungPreferensi($kriteria, $alternatif, $normal) {
    $preferensi = [];

    foreach ($alternatif as $a) {
        $aid = $a['id_alternatif'];
        $vi  = 0;

        foreach ($kriteria as $k) {
            $kid    = $k['id_kriteria'];
            $bobot  = $k['bobot_ahp'];       // Bobot dari hasil AHP
            $rij    = $normal[$aid][$kid] ?? 0;
            $vi    += $bobot * $rij;
        }

        $preferensi[$aid] = round($vi, 4);
    }

    return $preferensi;
}

// ======================================
// FUNGSI 4: Buat ranking
// Urutkan dari nilai Vi terbesar
// ======================================
function buatRanking($alternatif, $preferensi) {
    $ranking = [];

    foreach ($alternatif as $a) {
        $aid = $a['id_alternatif'];
        $ranking[] = [
            'id'    => $aid,
            'nama'  => $a['nama_alternatif'],
            'nilai' => $preferensi[$aid]
        ];
    }

    // Urutkan descending (terbesar = terbaik)
    usort($ranking, fn($a, $b) => $b['nilai'] <=> $a['nilai']);

    // Tambahkan nomor ranking
    foreach ($ranking as $i => &$r) {
        $r['ranking'] = $i + 1;
    }

    return $ranking;
}

// JALANKAN SEMUA FUNGSI SAW
[$kriteria, $alternatif, $nilai] = ambilDataSAW($conn);
$normal     = normalisasiSAW($kriteria, $alternatif, $nilai);
$preferensi = hitungPreferensi($kriteria, $alternatif, $normal);
$ranking    = buatRanking($alternatif, $preferensi);

// Kemas semua ke satu variabel agar mudah dipakai di view
$hasilSAW = [
    'kriteria'   => $kriteria,
    'alternatif' => $alternatif,
    'nilai'      => $nilai,
    'normal'     => $normal,
    'preferensi' => $preferensi,
    'ranking'    => $ranking,
];