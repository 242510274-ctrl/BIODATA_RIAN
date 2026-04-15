<?php
// Aktifkan session jika butuh login atau autentikasi di navbar
session_start();

// Halaman saat ini untuk menu aktif
$current_page = basename($_SERVER['PHP_SELF']);

// Data jurusan
$jurusan = [
  ["img" => "images/pplg.png", "alt" => "Rekayasa Perangkat Lunak", "name" => "Rekayasa Perangkat Lunak"],
  ["img" => "images/tjkt.png", "alt" => "Teknik Komputer Jaringan", "name" => "Teknik Komputer Jaringan"],
  ["img" => "images/dkv.png", "alt" => "Desain Komunikasi Visual", "name" => "Desain Komunikasi Visual"],
  ["img" => "images/toi.png", "alt" => "Teknik Otomasi Industri", "name" => "Teknik Otomasi Industri"],
  ["img" => "images/tbsm.png", "alt" => "Teknik Sepeda Motor", "name" => "Teknik Sepeda Motor"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jurusan | SMKN 4 Tasikmalaya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="images/logo.png" alt="Logo" width="40" class="me-2">
      <span>SMK NEGERI 4 TASIKMALAYA</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav ms-auto">
        <?php
        // Menu utama
        $menu = [
          'beranda.php' => 'Beranda',
          'profil.php' => 'Profil',
          'jurusan.php' => 'Jurusan',
          'eskul.php' => 'Ekstrakurikuler',
          'galeri.php' => 'Galeri',
        ];

        foreach ($menu as $file => $label) {
          $active = ($current_page === $file) ? 'active' : '';
          echo "<li class='nav-item'><a class='nav-link $active' href='$file'>$label</a></li>";
        }
        ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Judul Section -->
<div class="card bg-success text-dark my-4">
  <div class="card-body">
    <h5 class="card-title text-center">Jurusan</h5>
    <p class="card-text text-center">Berbagai Jurusan Yang Ada Di SMK NEGERI 4 TASIKMALAYA</p>
  </div>
</div>

<!-- Daftar Jurusan -->
<div class="container my-5">
  <div class="row g-3">
    <?php foreach ($jurusan as $j): ?>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($j['img']) ?>" 
               alt="<?= htmlspecialchars($j['alt']) ?>" 
               class="card-img-top" 
               style="height: 150px; object-fit: contain;">
          <div class="card-body text-center">
            <p class="card-text"><?= htmlspecialchars($j['name']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Footer -->
<footer style="background:#111; color:white; padding:30px 50px;">
  <div style="display:flex; justify-content:space-between; flex-wrap:wrap;">
    <div>
      <h3>Hubungi Kami</h3>
      <p>SMKN 4 Tasikmalaya</p>
      <p>Jl Depok Kel. Sukamenak Kec. Purbaratu<br>Kota Tasikmalaya 46196.</p>
      <p>Email: info@smkn4-tsm.sch.id</p>
      <p>Telp: 021-123456</p>
    </div>

    <div>
      <h3>Media Sosial</h3>
      <p><i class="fab fa-facebook"></i> <a href="https://www.facebook.com/SMKN4Admin" target="_blank">Facebook</a></p>
      <p><i class="fab fa-square-twitter"></i> <a href="https://twitter.com/4smkn" target="_blank">Twitter</a></p>
      <p><i class="fab fa-instagram"></i> <a href="https://www.instagram.com/smkn4tasikmalaya" target="_blank">Instagram</a></p>
      <p><i class="fab fa-youtube"></i> <a href="https://www.youtube.com/@SMKN4Tasikmalaya" target="_blank">YouTube</a></p>
    </div>

    <div>
      <h3>Link Eksternal</h3>
      <p><a href="#">Kemdikbud</a></p>
      <p><a href="#">BPS</a></p>
      <p><a href="#">Pemkot</a></p>
      <p><a href="#">Provinsi</a></p>
    </div>
  </div>
  <p style="text-align:center; margin-top:20px; font-size:14px;">© 2025 SMK Negeri 4 Tasikmalaya</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
