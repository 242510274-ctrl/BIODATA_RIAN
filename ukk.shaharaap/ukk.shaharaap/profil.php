<?php
session_start();

// Halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);

// Data untuk Sejarah
$sejarah = [
  "img" => "https://smkn4tsm-frida.vercel.app/_nuxt/sejarahsmkn4.L2FuXsGa.jpg",
  "alt" => "Sejarah SMKN 4 Tasikmalaya",
  "title" => "Latar Belakang",
  "text" => "Sejalan dengan Program Pemerintah dibidang pendidikan Menengah Kejuruan pada saat itu yakni pemerataan akses ditambah pula dengan banyaknya keinginan masyarakat yang mengharapkan adanya SMK Negeri di daerah Kecamatan Purbaratu Kota Tasikmalaya, terutama untuk menampung tamatan dari SLTP yang ingin melanjutkan ke SMK maka beberapa tokoh masyarakat, unsur pejabat pemerintah di Kecamatan Purbaratu Kota Tasikmalaya mengusulkan kepada pemerintah Kota Tasikmalaya dan Pemerintah Provinsi Jawa Barat, agar berdirinya SMK Negeri di Kecamatan Purbaratu Kota Tasikmalaya."
];

// Data untuk Visi
$visi = "Terwujudnya lulusan yang Cerdas, Aktif, Kompetitif, Adaptif dan Produktif berlandaskan Iman dan Takwa (CAKAP BERIMTAK).";

// Data untuk Misi
$misi = [
  "Menyiapkan Sumber Daya Manusia yang cerdas dan kompeten baik hardskill maupun softskill.",
  "Meningkatkan dan mengembangkan aktifitas serta kreatifitas seluruh warga sekolah dalam berbagai kegiatan positif.",
  "Mewujudkan manajemen pengelolaan yang efektif, efesien, transparan, akuntabel dan layanan prima.",
  "Menumbuhkan dan mengembangkan potensi dan kemampuan Sumber Daya Manusia yang berdaya saing tinggi melalui berbagai kegiatan akademik maupun non akademik.",
  "Menyelenggarakan berbagai program kegiatan dalam upaya meningkatkan Sumber Daya Manusia yang mampu menyesuaikan dengan perkembangan.",
  "Mengembangkan sarana prasarana dan lingkungan sekolah yang menyenangkan sebagai wadah menumbuhkembangkan daya kreasi dan inovasi untuk menghasilkan produk teknologi tepat guna.",
  "Membangun jiwa wirausaha yang handal melalui pembelajaran Teaching Factory (TEFA) dan Kelas Industri.",
  "Menjalin dan mengembangkan kemitraan dengan Industri dan Dunia Kerja (IDUKA) serta lembaga lainnya yang relevan.",
  "Menanamkan dan membudayakan sikap dan perilaku yang baik pada aktivitas di sekolah maupun dalam kehidupan sehari-hari."
];

// Data Identitas
$identitas = [
  ["label" => "Nama Sekolah", "value" => "SMKN 4 Tasikmalaya"],
  ["label" => "NPSN", "value" => "20276063"],
  ["label" => "Alamat", "value" => "Jl Depok RT 02 RW 05, Kelurahan Sukamenak, Kecamatan Purbaratu, Kota Tasikmalaya, Provinsi Jawabarat"],
  ["label" => "Telp/faks", "value" => "(0265) 7528981"],
  ["label" => "Email", "value" => "info@smkn4-tsm.sch.id"],
  ["label" => "Tahun Berdiri/Beroperasi", "value" => "2010"],
  ["label" => "Nomor SK Pendirian", "value" => "420/9/SK-BPPT/2012"],
  ["label" => "Tanggal SK Pendirian", "value" => "06 Februari 2012"],
  ["label" => "Kepemilikan", "value" => "Pemerintah Daerah"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SMK NEGERI 4 TASIKMALAYA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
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
          $menu = [
            'beranda.php' => 'Beranda',
            'profil.php' => 'Profil',
            'jurusan.php' => 'Jurusan',
            'eskul.php' => 'Ekstrakurikuler',
            'galeri.php' => 'Galeri',
          ];

          foreach ($menu as $file => $name) {
            $active = ($current_page === $file) ? 'active' : '';
            echo "<li class='nav-item'><a class='nav-link $active' href='$file'>$name</a></li>";
          }

          if (isset($_SESSION['user'])) {
            echo "<li class='nav-item'><a class='nav-link' href='logout.php'>Logout</a></li>";
          } else {
            $active = ($current_page === 'login.php') ? 'active' : '';
            echo "<li class='nav-item'><a class='nav-link $active' href='login.php'>Login</a></li>";
          }
          ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Identitas -->
  <div class="container my-5">
    <h2>Identitas Sekolah</h2>
    <div class="text-center">
      <img src="https://smkn4tsm-frida.vercel.app/_nuxt/LOGO-SMK4.Ba-Cc_BE.png" class="rounded" width="300" height="300" alt="Logo SMKN 4 Tasikmalaya">
      <div class="card my-4">
        <div class="card-body">
          <table class="table my-4">
            <tbody>
              <?php foreach ($identitas as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item['label']) ?></td>
                <td>:</td>
                <td><?= htmlspecialchars($item['value']) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Sejarah, Visi, Misi -->
  <div class="container my-5">
    <h2>Sejarah</h2>
    <div class="card mb-3">
      <img src="<?= htmlspecialchars($sejarah['img']) ?>" class="card-img-top" alt="<?= htmlspecialchars($sejarah['alt']) ?>">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($sejarah['title']) ?></h5>
        <p class="card-text"><?= htmlspecialchars($sejarah['text']) ?></p>
      </div>
    </div>

    <!-- Visi -->
    <div class="card bg-success text-dark my-4">
      <div class="card-body">
        <h5 class="card-title text-center">Visi</h5>
        <p class="card-text text-center"><?= htmlspecialchars($visi) ?></p>
      </div>
    </div>

    <!-- Misi -->
    <div class="card bg-success text-dark my-4">
      <div class="card-body">
        <h5 class="card-title text-center">Misi</h5>
        <p class="card-text">
          <?php foreach ($misi as $i => $point): ?>
            <?= ($i + 1) . ". " . htmlspecialchars($point) ?><br>
          <?php endforeach; ?>
        </p>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer style="background:#111; color:white; padding:30px 50px;">
    <div style="display:flex; justify-content:space-between; flex-wrap:wrap;">
      <div>
        <h3>Hubungi Kami</h3>
        <p>SMKN 4 Tasikmalaya</p>
        <p>Jl Depok Kel. Sukamenak
        Kec. Purbaratu
        Kota Tasikmalaya 46196.</p>
        <p>Email:  info@smkn4-tsm.sch.id</p>
        <p>Telp: 021-123456</p>
      </div>
      <div>
        <h3>Media Sosial</h3>
        <p> <i class="fa-brands fa-facebook"></i> <a href="https://www.facebook.com/SMKN4Admin?rdid=7JxlWRpAmKFbyumX&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F1ADrCBYuM3%2F#">Facebook</a></p>
        <p> <i class="fa-brands fa-square-twitter"></i> <a href="https://twitter.com/4smkn">Twitter</a></p>
        <p> <i class="fa-brands fa-instagram"></i> <a href="https://www.instagram.com/smkn4tasikmalaya">Instagram</a></p> 
        <p> <i class="fa-brands fa-youtube"></i> <a href="https://www.youtube.com/@SMKN4Tasikmalaya">YouTube</a></p>
      </div>
      <div>
        <h3>Link Eksternal</h3>
        <p><a href="#">Kemdikbud</a></p>
        <p><a href="#">BPS</a></p>
        <p><a href="#">Pemkot</a></p>
        <p><a href="#">Provinsi</a></p>
      </div>
    </div>
    <p style="text-align:center; margin-top:20px; font-size:14px;">
      © 2025. SMK Negeri 4 Tasikmalaya.
    </p>
  </footer>