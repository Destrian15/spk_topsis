<?php 
include 'config/database.php';

// 1. LOGIKA CRUD
if (isset($_POST['tambah'])) {
    $kode = mysqli_real_escape_string($conn, $_POST['kode_kriteria']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kriteria']);
    $bobot = $_POST['bobot'];
    $sifat = $_POST['sifat'];
    mysqli_query($conn, "INSERT INTO kriteria (kode_kriteria, nama_kriteria, bobot, sifat) VALUES ('$kode', '$nama', '$bobot', '$sifat')");
    header("Location: kriteria.php"); exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id_kriteria'];
    $kode = mysqli_real_escape_string($conn, $_POST['kode_kriteria']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kriteria']);
    $bobot = $_POST['bobot'];
    $sifat = $_POST['sifat'];
    mysqli_query($conn, "UPDATE kriteria SET kode_kriteria='$kode', nama_kriteria='$nama', bobot='$bobot', sifat='$sifat' WHERE id_kriteria='$id'");
    header("Location: kriteria.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kriteria WHERE id_kriteria = '$id'");
    header("Location: kriteria.php"); exit;
}

include 'includes/header.php'; 

// Cek mode edit
$edit_mode = false;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $res_edit = mysqli_query($conn, "SELECT * FROM kriteria WHERE id_kriteria = '$id_edit'");
    $de = mysqli_fetch_assoc($res_edit);
    $edit_mode = true;
}

// Hitung Total Bobot untuk Validasi TOPSIS
$check_bobot = mysqli_query($conn, "SELECT SUM(bobot) as total FROM kriteria");
$row_bobot = mysqli_fetch_assoc($check_bobot);
$total_bobot = $row_bobot['total'] ?? 0;
?>

<div class="container mt-4">
    <?php if ($total_bobot != 100 && $total_bobot > 0): ?>
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle me-3 fa-lg"></i>
            <div>
                <strong>Perhatian!</strong> Total bobot saat ini adalah <b><?= $total_bobot; ?>%</b>. Untuk hasil TOPSIS yang akurat, pastikan total bobot seluruh kriteria berjumlah <b>100%</b>.
            </div>
        </div>
    <?php elseif ($total_bobot == 100): ?>
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-3 fa-lg"></i>
            <div>
                <strong>Bagus!</strong> Total bobot sudah mencapai <b>100%</b>. Perhitungan TOPSIS siap dilakukan.
            </div>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fas <?= $edit_mode ? 'fa-edit text-warning' : 'fa-plus-circle text-primary'; ?> me-2"></i>
                <?= $edit_mode ? 'Edit Data Kriteria' : 'Tambah Kriteria Baru'; ?>
            </h5>
        </div>
        <div class="card-body bg-light">
            <form method="POST">
                <?php if($edit_mode): ?>
                    <input type="hidden" name="id_kriteria" value="<?= $de['id_kriteria']; ?>">
                <?php endif; ?>
                
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Kode Kriteria</label>
                        <input type="text" name="kode_kriteria" class="form-control" placeholder="C1" value="<?= $edit_mode ? $de['kode_kriteria'] : ''; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" class="form-control" placeholder="Contoh: Kedisiplinan" value="<?= $edit_mode ? $de['nama_kriteria'] : ''; ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Bobot (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="bobot" class="form-control" placeholder="0" value="<?= $edit_mode ? $de['bobot'] : ''; ?>" required>
                            <span class="input-group-text bg-white">%</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Sifat</label>
                        <select name="sifat" class="form-select" required>
                            <option value="Benefit" <?= ($edit_mode && $de['sifat'] == 'Benefit') ? 'selected' : ''; ?>>Benefit</option>
                            <option value="Cost" <?= ($edit_mode && $de['sifat'] == 'Cost') ? 'selected' : ''; ?>>Cost</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button name="<?= $edit_mode ? 'update' : 'tambah'; ?>" class="btn <?= $edit_mode ? 'btn-warning' : 'btn-primary'; ?> w-100 fw-bold">
                            <i class="fas fa-save me-1"></i> <?= $edit_mode ? 'Update' : 'Simpan'; ?>
                        </button>
                        <?php if($edit_mode): ?>
                            <a href="kriteria.php" class="btn btn-secondary"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="ps-3 text-center" width="70">No</th>
                            <th width="150">Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Bobot</th>
                            <th>Sifat / Atribut</th>
                            <th class="text-center" width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
    <?php 
    $n = 1;
    $q = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY kode_kriteria ASC");
    while($d = mysqli_fetch_assoc($q)):
        $is_editing = ($edit_mode && $id_edit == $d['id_kriteria']) ? 'table-warning' : '';
    ?>
    <tr class="<?= $is_editing; ?>">
        <td class="text-center ps-3"><?= $n++; ?></td>
        <td><span class="badge bg-primary px-3 py-2"><?= $d['kode_kriteria']; ?></span></td>
        <td class="fw-bold"><?= $d['nama_kriteria']; ?></td>
        <td class="fw-bold text-dark"><?= $d['bobot']; ?> %</td>
        <td>
            <?php 
            // PASTIKAN PEMERIKSAAN STRING SESUAI DENGAN ISI DATABASE
            if (strtolower($d['sifat']) == 'benefit'): 
            ?>
                <span class="badge bg-success-soft text-success border border-success px-2">
                    <i class="fas fa-arrow-up me-1 small"></i> Benefit
                </span>
            <?php else: ?>
                <span class="badge bg-danger-soft text-danger border border-danger px-2">
                    <i class="fas fa-arrow-down me-1 small"></i> Cost
                </span>
            <?php endif; ?>
        </td>
        <td class="text-center">
            <a href="kriteria.php?edit=<?= $d['id_kriteria']; ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                <i class="fas fa-edit"></i>
            </a>
            <a href="kriteria.php?hapus=<?= $d['id_kriteria']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus kriteria ini?')">
                <i class="fas fa-trash"></i>
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tambahan Style agar lebih cantik */
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .table-hover tbody tr:hover { background-color: rgba(0,0,0,.02); }
</style>

<?php include 'includes/footer.php'; ?>