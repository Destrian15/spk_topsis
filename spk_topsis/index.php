<?php 
include 'config/database.php';
include 'includes/header.php'; 

$query_kar = mysqli_query($conn, "SELECT * FROM karyawan");
$jml_karyawan = mysqli_num_rows($query_kar);

$query_krit = mysqli_query($conn, "SELECT * FROM kriteria");
$jml_kriteria = mysqli_num_rows($query_krit);
?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="hero-section p-5 text-white shadow-lg" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border-radius: 20px;">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="fw-bold" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">Selamat Datang di SPK TOPSIS</h1>
                        <p class="lead" style="color: #cbd5e1 !important; font-weight: 500;">Sistem Penilaian Karyawan Terbaik Akhir Tahun Secara Objektif dan Transparan.</p>
                    </div>
                    <div class="col-md-4 text-end d-none d-md-block">
                        <i class="fas fa-award fa-5x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card card-stat shadow-sm" style="background: #0284c7; border: none; border-radius: 15px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div style="background: rgba(255,255,255,0.2); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-users text-white fs-4"></i>
                        </div>
                        <span class="badge rounded-pill bg-white text-info fw-bold">Data Aktif</span>
                    </div>
                    <h5 class="text-white-50 fw-semibold mb-1">Total Karyawan</h5>
                    <h2 class="text-white fw-bold mb-4" style="font-size: 2.5rem;"><?php echo $jml_karyawan; ?> <span style="font-size: 1rem; opacity: 0.7;">Orang</span></h2>
                    <a href="karyawan.php" class="btn btn-light btn-sm fw-bold rounded-pill px-4 shadow-sm" style="color: #0284c7;">Kelola Data &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card card-stat shadow-sm" style="background: #059669; border: none; border-radius: 15px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div style="background: rgba(255,255,255,0.2); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-list-check text-white fs-4"></i>
                        </div>
                        <span class="badge rounded-pill bg-white text-success fw-bold">Parameter</span>
                    </div>
                    <h5 class="text-white-50 fw-semibold mb-1">Total Kriteria</h5>
                    <h2 class="text-white fw-bold mb-4" style="font-size: 2.5rem;"><?php echo $jml_kriteria; ?> <span style="font-size: 1rem; opacity: 0.7;">Kriteria</span></h2>
                    <a href="kriteria.php" class="btn btn-light btn-sm fw-bold rounded-pill px-4 shadow-sm" style="color: #059669;">Lihat Rincian &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-5" style="background-color: #ffffff;">
        <h4 class="fw-bold mb-5 text-center text-dark">Alur Proses Penilaian</h4>
        <div class="row text-center gy-4">
            <?php 
            $steps = [
                ['1', 'Input Data', 'Karyawan', 'bg-dark'],
                ['2', 'Input Nilai', 'Kriteria', 'bg-dark'],
                ['3', 'Proses', 'TOPSIS', 'bg-dark'],
                ['4', 'Hasil Akhir', 'Ranking', 'bg-primary']
            ];
            foreach($steps as $step): ?>
            <div class="col-6 col-md-3">
                <div class="step-item">
                    <div class="step-badge <?php echo $step[3]; ?> text-white shadow-sm mx-auto mb-3" style="width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        <?php echo $step[0]; ?>
                    </div>
                    <h6 class="fw-bold mb-1 text-dark"><?php echo $step[1]; ?></h6>
                    <p class="small text-muted mb-0"><?php echo $step[2]; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>