<?php 
include 'config/database.php';
include 'includes/header.php'; 

// Proses Simpan Nilai ke Database
if (isset($_POST['simpan_nilai'])) {
    $id_karyawan = $_POST['id_karyawan'];
    $nilai = $_POST['nilai']; // Array nilai kriteria

    // 1. Hapus nilai lama jika sudah pernah diinput agar tidak duplikat
    mysqli_query($conn, "DELETE FROM penilaian WHERE id_karyawan = '$id_karyawan'");

    // 2. Loop untuk simpan setiap nilai kriteria
    foreach ($nilai as $id_kriteria => $skor) {
        mysqli_query($conn, "INSERT INTO penilaian (id_karyawan, id_kriteria, nilai) 
                            VALUES ('$id_karyawan', '$id_kriteria', '$skor')");
    }
    
    echo "<script>alert('Data Nilai Berhasil Disimpan!'); window.location='input_nilai.php';</script>";
}
?>

<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-primary fw-bold">Input Penilaian Karyawan</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Pilih Karyawan (Alternative)</label>
                    <select name="id_karyawan" class="form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php 
                        $karyawan = mysqli_query($conn, "SELECT * FROM karyawan");
                        while($k = mysqli_fetch_assoc($karyawan)) {
                            echo "<option value='{$k['id_karyawan']}'>{$k['nama_karyawan']} - {$k['jabatan']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <hr>
                <h6 class="mb-3">Masukkan Skor Kriteria (1 - 100)</h6>
                
                <div class="row">
                    <?php 
                    $kriteria = mysqli_query($conn, "SELECT * FROM kriteria");
                    while($kr = mysqli_fetch_assoc($kriteria)) {
                    ?>
                    <div class="col-md-6 mb-3">
                        <div class="p-3 border rounded bg-light">
                            <label class="form-label">
                                <strong><?php echo $kr['nama_kriteria']; ?></strong> 
                                <small class="text-muted">(<?php echo $kr['kode_kriteria']; ?>)</small>
                            </label>
                            <input type="number" name="nilai[<?php echo $kr['id_kriteria']; ?>]" 
                                   class="form-control" placeholder="0 - 100" min="0" max="100" required>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <div class="mt-4">
                    <button type="submit" name="simpan_nilai" class="btn btn-primary px-5 shadow-sm">
                        Simpan Penilaian
                    </button>
                    <a href="index.php" class="btn btn-light ms-2">Batal</a>
                </div>

            </form>
            </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>