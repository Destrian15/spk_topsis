<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK TOPSIS - Penilaian Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top" style="background-color: #1e1b4b; border-bottom: 1px solid rgba(255,255,255,0.1);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
        <i class="fas fa-bolt me-2 text-warning"></i>SPK-TOPSIS
    </a>
    
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <?php 
        // 1. Ambil nama file saat ini (contoh: index.php)
        $current_page = basename($_SERVER['PHP_SELF']); 

        $nav_items = [
            'Dashboard' => 'index.php', 
            'Karyawan' => 'karyawan.php', 
            'Kriteria' => 'kriteria.php', 
            'Input Nilai' => 'input_nilai.php'
        ];
        
        foreach($nav_items as $name => $url): 
            // 2. Jika nama file cocok dengan URL, tambahkan class 'nav-active'
            $active_class = ($current_page == $url) ? 'nav-active' : '';
        ?>
            <li class="nav-item">
                <a class="nav-link px-3 mx-1 fw-medium <?= $active_class ?>" href="<?= $url ?>"><?= $name ?></a>
            </li>
        <?php endforeach; ?>
        
        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <a class="btn btn-warning fw-bold rounded-pill px-4 shadow" href="hitung.php">Hitung</a>
        </li>
      </ul>
    </div>
  </div>
</nav>