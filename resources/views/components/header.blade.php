<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/style/bs/bs.min.css">
  <link rel="stylesheet" href="./assets/script/js/bootstrap.bundle.min.js">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <title>SMK NEGERI 4 TASIKMALAYA</title>

  <style>
  .navbar-nav .nav-link {
    color: #fd7c7c; /* Warna teks awal */
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-block;
  }

  .navbar-nav .nav-link:hover {
    color: #fa0404; /* Tetap merah saat hover */
    border-radius: 5px;
    padding: 6px 12px;
  }

  .card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .card-hover:hover {
    transform: translateY(-5px); /* Kartu naik sedikit */
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25); /* Bayangan lebih dalam */
  }

  .gallery-img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .gallery-img:hover {
    transform: scale(1.05); /* Membesarkan foto sedikit */
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3); /* Efek bayangan */
  }
</style>

</head>
<body>
  
  <!-- SECTION NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-danger bg-danger-subtle mt-5 shadow-lg sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">
          <img width="50px" src="https://lh6.googleusercontent.com/proxy/J0uUgN9rljxwFf9UmlAP1z5COJfb0t5Y5DMSdr5AhvayemVcRVMF8PAbUOEM-4nwGnCZsNm6Vy4X2ppOnx0SKyU" alt=""> SMK NEGERI 4 TASIKMALAYA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="/">Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/profil">Profil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/ekstrakurikuler">Ekstrakurikuler</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/galeri">Galeri</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/Berita">Berita</a>
            </li>

        </div>
      </div>
    </nav>
  <!-- TUTUP SECTION NAVBAR -->