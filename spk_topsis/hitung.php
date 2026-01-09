<?php
include 'config/database.php';
include 'includes/header.php';

// 1. Ambil data kriteria
$kriteria = [];
$q_kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY kode_kriteria ASC");
while ($row = mysqli_fetch_assoc($q_kriteria)) {
    $kriteria[$row['id_kriteria']] = $row;
}

// 2. Ambil data karyawan
$karyawan = [];
$q_karyawan = mysqli_query($conn, "SELECT * FROM karyawan");
while ($row = mysqli_fetch_assoc($q_karyawan)) {
    $karyawan[$row['id_karyawan']] = $row;
}

// 3. Ambil data nilai
$nilai = [];
$q_nilai = mysqli_query($conn, "SELECT * FROM penilaian");
while ($row = mysqli_fetch_assoc($q_nilai)) {
    $nilai[$row['id_karyawan']][$row['id_kriteria']] = $row['nilai'];
}

// JIKA DATA MASIH KOSONG
if (empty($nilai)) {
    echo "<div class='container mt-5'><div class='card border-0 shadow-sm p-5 text-center'><i class='fas fa-clipboard-list fa-3x text-muted mb-3'></i><h4 class='text-muted'>Data penilaian belum tersedia.</h4><p>Silakan isi nilai karyawan terlebih dahulu di menu Input Nilai.</p></div></div>";
    include 'includes/footer.php';
    exit;
}

// --- LANGKAH 1: MENGHITUNG MATRIKS TERNORMALISASI (R) ---
$pembagi = [];
foreach ($kriteria as $id_k => $k) {
    $sum_sq = 0;
    foreach ($karyawan as $id_kar => $kar) {
        $val = isset($nilai[$id_kar][$id_k]) ? $nilai[$id_kar][$id_k] : 0;
        $sum_sq += pow($val, 2);
    }
    $pembagi[$id_k] = sqrt($sum_sq);
}

$matriks_r = [];
foreach ($karyawan as $id_kar => $kar) {
    foreach ($kriteria as $id_k => $k) {
        $val = isset($nilai[$id_kar][$id_k]) ? $nilai[$id_kar][$id_k] : 0;
        $matriks_r[$id_kar][$id_k] = ($pembagi[$id_k] == 0) ? 0 : $val / $pembagi[$id_k];
    }
}

// --- LANGKAH 2: MATRIKS TERNORMALISASI TERBOBOT (Y) ---
$matriks_y = [];
foreach ($karyawan as $id_kar => $kar) {
    foreach ($kriteria as $id_k => $k) {
        // Gunakan bobot / 100 jika inputan Anda adalah persen (misal: 25)
        $bobot_desimal = $k['bobot'] / 100;
        $matriks_y[$id_kar][$id_k] = $matriks_r[$id_kar][$id_k] * $bobot_desimal;
    }
}

// --- LANGKAH 3: SOLUSI IDEAL POSITIF (A+) & NEGATIF (A-) ---
$ideal_p = [];
$ideal_n = [];
foreach ($kriteria as $id_k => $k) {
    $column = array_column($matriks_y, $id_k);
    if (strtolower($k['sifat']) == 'benefit') {
        $ideal_p[$id_k] = !empty($column) ? max($column) : 0;
        $ideal_n[$id_k] = !empty($column) ? min($column) : 0;
    } else {
        $ideal_p[$id_k] = !empty($column) ? min($column) : 0;
        $ideal_n[$id_k] = !empty($column) ? max($column) : 0;
    }
}

// --- LANGKAH 4 & 5: JARAK IDEAL & NILAI PREFERENSI (V) ---
$preferensi = [];
foreach ($karyawan as $id_kar => $kar) {
    $d_plus = 0;
    $d_min = 0;
    foreach ($kriteria as $id_k => $k) {
        $d_plus += pow($matriks_y[$id_kar][$id_k] - $ideal_p[$id_k], 2);
        $d_min += pow($matriks_y[$id_kar][$id_k] - $ideal_n[$id_k], 2);
    }
    $d_plus = sqrt($d_plus);
    $d_min = sqrt($d_min);
    
    $v = ($d_min + $d_plus == 0) ? 0 : $d_min / ($d_min + $d_plus);
    $preferensi[] = [
        'nama' => $kar['nama_karyawan'],
        'nik' => $kar['nik'],
        'jabatan' => $kar['jabatan'],
        'skor' => $v
    ];
}

// URUTKAN BERDASARKAN SKOR TERTINGGI
usort($preferensi, function($a, $b) {
    return $b['skor'] <=> $a['skor'];
});

$pemenang = $preferensi[0]; // Karyawan terbaik
?>

<div class="container mt-4 mb-5">
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm bg-gradient-primary text-white overflow-hidden" style="background: linear-gradient(45deg, #4e73df, #224abe);">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 fw-bold mb-1">REKOMENDASI KARYAWAN TERBAIK</h6>
                        <h2 class="fw-bold mb-0"><?= $pemenang['nama'] ?></h2>
                        <p class="mb-0 small text-white-50">NIK: <?= $pemenang['nik'] ?> | <?= $pemenang['jabatan'] ?></p>
                    </div>
                    <div class="text-end">
                        <i class="fas fa-trophy fa-4x text-warning opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ol me-2 text-primary"></i>Daftar Peringkat</h5>
                    <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="fas fa-print"></i> Cetak</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="small fw-bold text-muted">
                                    <th class="ps-3 text-center" width="80">RANK</th>
                                    <th>KARYAWAN</th>
                                    <th width="300">VISUALISASI SKOR</th>
                                    <th class="text-end pe-3">NILAI (V)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach($preferensi as $p): 
                                    $persen_skor = $p['skor'] * 100;
                                    $bg_color = ($no == 1) ? 'bg-warning' : 'bg-primary';
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <?php if($no == 1): ?>
                                            <div class="badge-rank gold"><i class="fas fa-medal"></i></div>
                                        <?php elseif($no == 2): ?>
                                            <div class="badge-rank silver">2</div>
                                        <?php elseif($no == 3): ?>
                                            <div class="badge-rank bronze">3</div>
                                        <?php else: ?>
                                            <span class="text-muted fw-bold"><?= $no ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= $p['nama'] ?></div>
                                        <small class="text-muted"><?= $p['jabatan'] ?></small>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar <?= $bg_color ?>" role="progressbar" style="width: <?= $persen_skor ?>%"></div>
                                        </div>
                                    </td>
                                    <td class="text-end pe-3 fw-bold text-primary">
                                        <?= number_format($p['skor'], 4) ?>
                                    </td>
                                </tr>
                                <?php $no++; endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body py-4 text-center">
                    <div class="icon-circle bg-light-primary mb-3">
                        <i class="fas fa-calculator text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Metode TOPSIS</h5>
                    <p class="text-muted small">Perankingan ini didasarkan pada kedekatan relatif setiap alternatif dengan solusi ideal positif.</p>
                    <hr>
                    <div class="row text-start small">
                        <div class="col-6 mb-2 text-muted">Total Kriteria:</div>
                        <div class="col-6 mb-2 fw-bold text-end"><?= count($kriteria) ?></div>
                        <div class="col-6 text-muted">Total Karyawan:</div>
                        <div class="col-6 fw-bold text-end"><?= count($karyawan) ?></div>
                    </div>
                </div>
            </div>

            <div class="alert alert-light border-0 shadow-sm small">
                <h6 class="fw-bold text-dark mb-2"><i class="fas fa-info-circle me-1 text-info"></i> Info Skala</h6>
                Nilai <b>1.0000</b> menunjukkan kesempurnaan (identik dengan ideal positif), sedangkan <b>0.0000</b> identik dengan ideal negatif.
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-primary { background-color: #eef2ff; }
    .icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 24px; }
    
    .badge-rank {
        width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin: 0 auto;
    }
    .gold { background: #ffc107; color: #fff; box-shadow: 0 3px 10px rgba(255,193,7,0.3); }
    .silver { background: #adb5bd; color: #fff; }
    .bronze { background: #8d6e63; color: #fff; }
    
    .table-hover tbody tr:hover { background-color: rgba(78, 115, 223, 0.03); }
    
    @media print {
        .navbar, .btn, .alert, .icon-circle { display: none !important; }
        .card { border: 1px solid #ddd !important; shadow: none !important; }
    }
</style>

<?php include 'includes/footer.php'; ?>