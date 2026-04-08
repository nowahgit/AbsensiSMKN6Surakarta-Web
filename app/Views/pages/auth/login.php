<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | SMK Negeri 6 Surakarta</title>

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="<?=base_url()?>images/logo-smkn6.png">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/fontawesome-free/css/all.min.css">
  
  <style>
    :root {
      --primary-color: #1A56DB;
      --accent-color: #F5A623;
      --border-color: #E5E7EB;
      --text-main: #111827;
      --text-muted: #6B7280;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: #FFFFFF;
      color: var(--text-main);
      overflow-x: hidden;
    }

    .login-container {
      display: flex;
      min-height: 100vh;
      width: 100vw;
    }

    /* Kiri - Hero Panel */
    .login-left {
      position: relative;
      width: 50%;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      overflow: hidden;
      background-color: #111;
    }

    .hero-slideshow {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
    }

    .hero-slide {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  transition: opacity 1.2s ease-in-out;
  overflow: hidden;
}

.hero-slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;        /* bikin kepotong */
  object-position: center;  /* fokus tengah */
}

    .hero-slide.active {
      opacity: 1;
    }

    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(180deg, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.7) 100%);
      z-index: 2;
    }

    .hero-content {
      position: relative;
      z-index: 3;
      padding: 60px;
      color: #FFFFFF;
      max-width: 650px;
    }

    .hero-content h2 {
      font-size: 2.25rem;
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 20px;
      border-bottom: 4px solid var(--accent-color);
      display: inline-block;
      padding-bottom: 10px;
    }

    .hero-content p {
      font-size: 1rem;
      font-weight: 300;
      line-height: 1.6;
      margin-bottom: 30px;
      color: rgba(255, 255, 255, 0.9);
    }

    .slide-dots {
      display: flex;
      gap: 8px;
    }

    .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transition: background 0.3s ease;
    }

    .dot.active {
      background: var(--accent-color);
    }

    /* Kanan - Login Form */
    .login-right {
      width: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
      background-color: #FFFFFF;
    }

    .login-box {
      width: 100%;
      max-width: 420px;
    }

    .card {
      border: none;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
      padding: 24px;
      background: #FFFFFF;
    }

    .card-header {
      background: transparent;
      border: none;
      padding: 0 0 32px 0;
    }

    .card-header h3 {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-main);
      line-height: 1.2;
    }

    .card-body {
      padding: 0;
    }

    .input-group {
      position: relative;
      display: flex;
      flex-wrap: wrap;
      align-items: stretch;
      width: 100%;
      margin-bottom: 24px !important;
    }

    .form-control {
      flex: 1 1 auto;
      width: 1%;
      min-width: 0;
      height: 48px;
      padding: 12px 16px;
      background-color: #FFFFFF;
      border: 1px solid var(--border-color);
      border-radius: 6px 0 0 6px !important;
      font-family: inherit;
      font-size: 1rem;
      color: var(--text-main);
      transition: border-color 0.2s;
    }

    .form-control:focus {
      outline: 2px solid var(--primary-color);
      outline-offset: -1px;
      z-index: 5;
    }

    .input-group-append {
      display: flex;
      margin-left: -1px;
    }

    .input-group-text {
      display: flex;
      align-items: center;
      padding: 0 16px;
      font-size: 1rem;
      font-weight: 400;
      line-height: 1;
      color: var(--text-muted);
      text-align: center;
      white-space: nowrap;
      background-color: #FFFFFF;
      border: 1px solid var(--border-color);
      border-left: none;
      border-radius: 0 6px 6px 0 !important;
    }

    .btn-primary {
      display: block;
      width: 100%;
      height: 50px;
      background-color: var(--primary-color);
      color: #FFFFFF;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .btn-primary:hover {
      background-color: #164ACD;
    }

    .text-danger {
      color: #DC2626;
      font-size: 0.875rem;
      margin-top: -10px;
      margin-bottom: 20px;
      display: block;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .hero-content {
        padding: 40px;
      }
      .hero-content h2 {
        font-size: 1.75rem;
      }
    }

    @media (max-width: 768px) {
      .login-left {
        display: none;
      }
      .login-right {
        width: 100%;
        padding: 24px;
      }
      .login-box {
        max-width: 100%;
      }
    }
    .watermark {
      text-align: center;
      margin-top: 24px;
      font-size: 0.8rem;
      color: var(--text-muted);
    }
    .watermark a {
      color: var(--text-muted);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.2s;
    }
    .watermark a:hover {
      color: var(--primary-color);
    }
  </style>
</head>
<body>

<div class="login-container">
  <!-- Kiri - Hero Panel -->
  <div class="login-left">
    <div class="hero-slideshow">
     <div class="hero-slide active">
  <img src="<?=base_url()?>images/DSC03144.jpg" alt="slide 1">
</div>

<div class="hero-slide">
  <img src="<?=base_url()?>images/DSC03150.jpg" alt="slide 2">
</div>

<div class="hero-slide">
  <img src="<?=base_url()?>images/DSC03179.jpg" alt="slide 3">
</div>

<div class="hero-slide">
  <img src="<?=base_url()?>images/DSC03216.jpg" alt="slide 4">
</div>
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h2>Kelola Kehadiran dengan Lebih Mudah dan Efisien di SMKN 6 Surakarta</h2>
      <p>Sistem absensi digital yang dirancang untuk mempermudah pencatatan kehadiran siswa secara cepat, akurat, dan real-time. Dengan fitur modern dan tampilan yang user-friendly, proses absensi menjadi lebih praktis, transparan, dan terintegrasi untuk mendukung kegiatan belajar yang lebih tertib dan produktif.</p>
      <div class="slide-dots">
        <div class="dot active"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
      </div>
    </div>
  </div>

  <!-- Kanan - Form Login -->
  <div class="login-right">
    <div class="login-box">
      <div class="card">
        <div class="card-header">
          <div class="text-center mb-4">
            <img src="<?=base_url()?>images/logo-smkn6.png" alt="Logo SMK N 6" style="height: 80px; width: auto;">
          </div>
          <h3>Selamat Datang<br>Silakan Login</h3>
        </div>
        <div class="card-body">
          <?php if(session()->getFlashdata('error')): ?>
            <div class="text-center mt-0 mb-2 text-danger">
              <?= session()->getFlashdata('error'); ?>
            </div>
          <?php endif; ?>
          <form action="<?=base_url()?>login" method="post">
            <?=csrf_field();?>
            <div class="input-group mb-3">
              <input type="text" class="form-control" placeholder="Masukkan Username" name="username" autocomplete="off">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-user"></span>
                </div>
              </div>
            </div>
            <div class="input-group mb-3">
              <input type="password" class="form-control" id="password" placeholder="Masukkan Password" name="password">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-eye" id="togglePassword" style="cursor:pointer;"></span>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="watermark">
        &copy; <?=date('Y')?> SMK Negeri 6 Surakarta. Develop by PT. Enuma Lumina Nusantara x <a href="https://mejaluarid.web.app" target="_blank">MejaLuar</a>
      </div>
    </div>
  </div>
</div>

<script>
  // Slideshow Logic
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.dot');
  let currentSlide = 0;

  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    slides[index].classList.add('active');
    dots[index].classList.add('active');
  }

  function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
  }

  setInterval(nextSlide, 5000);

  // Toggle Password Logic
  const togglePassword = document.querySelector('#togglePassword');
  const passwordInput = document.querySelector('#password');

  togglePassword.addEventListener('click', function() {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    
    // Toggle the eye icon
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
  });
</script>

</body>
</html>

