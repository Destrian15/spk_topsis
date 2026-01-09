<?php 
include 'config/database.php';

// 1. SET TIMEZONE & LOGIKA CRUD
date_default_timezone_set('Asia/Jakarta');

// Logika Simpan (Tambah & Update)
if (isset($_POST['simpan'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jab = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $status = $_POST['status'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $tgl_masuk = $_POST['tgl_masuk'];
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);

    if (isset($_POST['id_karyawan']) && !empty($_POST['id_karyawan'])) {
        // Mode Update
        $id = $_POST['id_karyawan'];
        mysqli_query($conn, "UPDATE karyawan SET nik='$nik', nama_karyawan='$nama', jabatan='$jab', status='$status', tgl_lahir='$tgl_lahir', tgl_masuk='$tgl_masuk', no_telp='$no_telp' WHERE id_karyawan='$id'");
    } else {
        // Mode Tambah
        mysqli_query($conn, "INSERT INTO karyawan (nik, nama_karyawan, jabatan, status, tgl_lahir, tgl_masuk, no_telp) VALUES ('$nik', '$nama', '$jab', '$status', '$tgl_lahir', '$tgl_masuk', '$no_telp')");
    }
    header("Location: karyawan.php"); exit;
}

// Logika Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM karyawan WHERE id_karyawan = '$id'");
    header("Location: karyawan.php"); exit;
}

include 'includes/header.php'; 

// 2. CEK MODE EDIT
$edit_mode = false;
$de = [];
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $res_edit = mysqli_query($conn, "SELECT * FROM karyawan WHERE id_karyawan = '$id_edit'");
    if (mysqli_num_rows($res_edit) > 0) {
        $de = mysqli_fetch_assoc($res_edit);
        $edit_mode = true;
    }
}
?>

<div class="container mt-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fas <?= $edit_mode ? 'fa-user-edit text-warning' : 'fa-user-plus text-primary'; ?> me-2"></i>
                <?= $edit_mode ? 'Edit Data Karyawan' : 'Input Data Karyawan Baru'; ?>
            </h5>
        </div>
        <div class="card-body bg-light">
            <form method="POST">
                <?php if($edit_mode): ?>
                    <input type="hidden" name="id_karyawan" value="<?= $de['id_karyawan']; ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">NIK</label>
                        <input type="text" name="nik" class="form-control" placeholder="16 digit NIK" value="<?= $edit_mode ? $de['nik'] : ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama sesuai KTP" value="<?= $edit_mode ? $de['nama_karyawan'] : ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Jabatan</label>
                        <select name="jabatan" class="form-select" required>
                            <option value="">Pilih...</option>
                            <?php 
                            $jabs = ["Manager", "Operator Produksi", "Operator Quality", "Staff Administrasi"];
                            foreach($jabs as $j): ?>
                                <option value="<?= $j; ?>" <?= ($edit_mode && $de['jabatan'] == $j) ? 'selected' : ''; ?>><?= $j; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Status Kerja</label>
                        <select name="status" class="form-select" required>
                            <option value="Tetap" <?= ($edit_mode && $de['status'] == 'Tetap') ? 'selected' : ''; ?>>Tetap</option>
                            <option value="Kontrak" <?= ($edit_mode && $de['status'] == 'Kontrak') ? 'selected' : ''; ?>>Kontrak</option>
                            <option value="Magang" <?= ($edit_mode && $de['status'] == 'Magang') ? 'selected' : ''; ?>>Magang</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control" value="<?= $edit_mode ? $de['tgl_lahir'] : ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tanggal Masuk</label>
                        <input type="date" name="tgl_masuk" class="form-control" value="<?= $edit_mode ? $de['tgl_masuk'] : ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Nomor Telepon</label>
                        <input type="tel" name="no_telp" class="form-control" placeholder="08xxx" value="<?= $edit_mode ? $de['no_telp'] : ''; ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button name="simpan" class="btn <?= $edit_mode ? 'btn-warning' : 'btn-primary'; ?> w-100 fw-bold shadow-sm">
                            <i class="fas fa-save me-2"></i><?= $edit_mode ? 'Update' : 'Simpan'; ?>
                        </button>
                        <?php if($edit_mode): ?>
                            <a href="karyawan.php" class="btn btn-secondary shadow-sm"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Biodata & NIK</th>
                            <th>Usia & Tgl Lahir</th>
                            <th>Jabatan & Status</th>
                            <th>Masa Kerja</th>
                            <th>Kontak</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $n = 1; 
                        $sekarang = date_create(); 
                        $q = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY id_karyawan DESC"); 
                        while($d = mysqli_fetch_assoc($q)): 
                            
                            $tgl_masuk = date_create($d['tgl_masuk']);
                            $diff_kerja = date_diff($tgl_masuk, $sekarang);
                            $masa_kerja = ($tgl_masuk > $sekarang) ? "Belum Mulai" : ($diff_kerja->y == 0 && $diff_kerja->m == 0 ? $diff_kerja->d . " Hari" : $diff_kerja->y . " Thn, " . $diff_kerja->m . " Bln");

                            $tgl_lahir = date_create($d['tgl_lahir']);
                            $diff_usia = date_diff($tgl_lahir, $sekarang);
                            $usia = $diff_usia->y . " Tahun";

                            $is_editing = ($edit_mode && $id_edit == $d['id_karyawan']) ? 'table-warning' : '';
                        ?>
                        <tr class="<?= $is_editing; ?>">
                            <td class="ps-3 text-muted"><?= $n++; ?></td>
                            <td>
                                <div class="fw-bold text-primary"><?= htmlspecialchars($d['nama_karyawan']); ?></div>
                                <div class="small text-muted">NIK: <?= htmlspecialchars($d['nik']); ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= $usia; ?></div>
                                <small class="text-muted">Lahir: <?= date('d/m/Y', strtotime($d['tgl_lahir'])); ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark mb-1"><?= $d['jabatan']; ?></span><br>
                                <small class="fw-bold text-muted text-uppercase"><?= $d['status']; ?></small>
                            </td>
                            <td>
                                <div class="fw-bold text-primary"><?= $masa_kerja; ?></div>
                                <small class="text-muted small">Mulai: <?= date('d/m/Y', strtotime($d['tgl_masuk'])); ?></small>
                            </td>
                            <td>
                                <div class="small"><i class="fas fa-phone me-1 text-success"></i> <?= htmlspecialchars($d['no_telp']); ?></div>
                            </td>
                            <td class="text-center">
                                <a href="karyawan.php?edit=<?= $d['id_karyawan']; ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">Edit</a>
                                <a href="karyawan.php?hapus=<?= $d['id_karyawan']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>