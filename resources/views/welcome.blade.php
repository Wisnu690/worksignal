<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WorkSignal</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <div class="bg-white rounded-circle p-1 me-2">
          
        </div>
        <span class="fw-semibold">WorkSignal</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div id="navmenu" class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto mb-2 mb-md-0">
          <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Lowongan</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
        </ul>

        <div class="d-flex ms-md-3">
          @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-light text-primary fw-semibold ms-2">Dashboard</a>
          @else
            <a href="{{ route('login') }}" class="btn btn-link text-white text-decoration-none">Login</a>
            <a href="{{ route('register') }}" class="btn btn-light text-primary fw-semibold ms-2">Daftar</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="container py-5 d-flex flex-column flex-md-row align-items-center justify-content-between">
    <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
      <h1 class="fw-bold text-dark">Dapatkan Sinyal Kerja Terbaru Langsung ke Kamu!</h1>
      <p class="text-muted">
        WorkSignal bantu kamu temukan pekerjaan cepat, mudah, dan sesuai passion.
      </p>
      <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-md-start gap-2 mt-3">
        @auth
          <a href="{{ url('/dashboard') }}" class="btn btn-primary">Ke Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="btn btn-primary">Temukan Pekerjaan</a>
          <a href="{{ route('register') }}" class="btn btn-outline-primary">Pasang Lowongan</a>
        @endauth
      </div>
    </div>

    <div class="col-md-6 text-center">
      
    </div>
  </section>


  <footer class="bg-primary text-white mt-5 pt-5 pb-3">
    <div class="container">
      <div class="row gy-4">
       
        <div class="col-md-4">
          <div class="d-flex align-items-center mb-2">
            <div class="bg-white rounded-circle p-1 me-2">
              
            </div>
            <span class="fw-semibold fs-5">WorkSignal</span>
          </div>
          <p class="small text-light">
            Sinyal kariermu dimulai di sini.<br>
            Temukan peluang kerja dengan cepat dan mudah.
          </p>
        </div>

        
        <div class="col-md-4">
          <h6 class="fw-semibold mb-2">Quick Links</h6>
          <ul class="list-unstyled small">
            <li><a href="#" class="text-white text-decoration-none">Beranda</a></li>
            <li><a href="#" class="text-white text-decoration-none">Lowongan</a></li>
            <li><a href="#" class="text-white text-decoration-none">Tentang</a></li>
            <li><a href="#" class="text-white text-decoration-none">Kontak</a></li>
          </ul>
        </div>

        
        <div class="col-md-4">
          <h6 class="fw-semibold mb-2">Kontak</h6>
          <ul class="list-unstyled small">
            <li>📧 Email: <a href="mailto:support@worksignal.id" class="text-white fw-semibold text-decoration-none">support@worksignal.id</a></li>
            <li>📍 Alamat: Politeknik Negeri Bali</li>
            <li>🔗 
              <a href="#" class="text-white text-decoration-none">Instagram</a> | 
              <a href="#" class="text-white text-decoration-none">LinkedIn</a> | 
              <a href="#" class="text-white text-decoration-none">Facebook</a>
            </li>
          </ul>
        </div>
      </div>

      <hr class="border-light my-3">
      <div class="text-center small text-light">
        © {{ date('Y') }} WorkSignal. All rights reserved.
      </div>
    </div>
  </footer>

  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
