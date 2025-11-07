<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Página de Inicio</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <!-- AOS Animations -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Google Fonts: Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }

    /* 🔹 Navbar */
    .navbar {
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .navbar-brand img {
      height: 70px;
      border-radius: 50%;
      object-fit: cover;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .nav-link {
      color: #000 !important;
      font-weight: 500;
      text-transform: uppercase;
      margin: 0 10px;
    }

    .nav-link:hover {
      color: #ff6b6b !important;
    }

    /* 🔹 Carrusel */
    .carousel-item {
      height: 85vh;
      position: relative;
    }

    .carousel-item img {
      height: 85vh;
      width: 100%;
      object-fit: cover;
      filter: brightness(0.7);
    }

    .carousel-caption {
      position: absolute;
      bottom: 4rem;
      left: 50%;
      transform: translateX(-50%);
      text-align: center;
      background: rgba(0, 0, 0, 0.6);
      border-radius: 15px;
      padding: 2rem;
      max-width: 80%;
      color: white;
    }

    .carousel-caption h2 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .carousel-caption p {
      font-size: 1.1rem;
      margin-bottom: 1.5rem;
    }

    .btn-ingresar {
      background-color: #ff6b6b;
      color: white;
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 600;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-ingresar:hover {
      background-color: #ff8787;
      color: white;
    }

    /* 🔹 Indicadores del carrusel */
    .carousel-indicators [data-bs-target] {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background-color: rgba(255, 107, 107, 0.5);
    }

    .carousel-indicators .active {
      background-color: #ff6b6b;
    }

    /* 🔹 Controles */
    .carousel-control-prev,
    .carousel-control-next {
      width: 5%;
      opacity: 0.8;
      transition: opacity 0.3s;
    }

    .carousel-control-prev:hover,
    .carousel-control-next:hover {
      opacity: 1;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(0,0,0,0.4);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      background-size: 50% 50%;
      background-position: center;
    }

    /* 🔹 Cards de información */
    section.info {
      padding: 80px 0;
      background: #f8f9fa;
    }

    .card-custom {
      text-align: center;
      padding: 30px;
      border-radius: 15px;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      transition: transform 0.3s;
    }

    .card-custom:hover {
      transform: translateY(-5px);
    }

    .card-custom i {
      font-size: 40px;
      color: #ff6b6b;
      margin-bottom: 15px;
    }

    .card-custom h4 {
      font-weight: 600;
      margin-bottom: 10px;
    }

    /* 🔹 Botón flotante WhatsApp */
    .whatsapp-float {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: #25D366;
      color: white;
      border-radius: 50%;
      padding: 15px;
      font-size: 30px;
      z-index: 1000;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
      transition: 0.3s;
    }

    .whatsapp-float:hover {
      background: #1ebe5d;
      color: white;
    }

    /* 🔹 Footer */
    footer {
      background-color: #343a40;
      color: white;
      text-align: center;
      padding: 15px 0;
      margin-top: 50px;
    }

    /* ========================================
       🔹 RESPONSIVE DESIGN - MEDIA QUERIES
       ======================================== */

    /* 📱 Móviles (max-width: 576px) */
    @media (max-width: 576px) {
      /* Navbar */
      .navbar-brand img {
        height: 50px;
        border-radius: 50%;
      }
      
      .navbar-brand span {
        font-size: 0.9rem;
      }

      .nav-link {
        margin: 5px 0;
        padding: 10px 0;
        text-align: center;
      }

      /* Carrusel */
      .carousel-item {
        height: 60vh;
        min-height: 400px;
      }

      .carousel-item img {
        height: 60vh;
        min-height: 400px;
        object-position: center;
      }

      .carousel-caption {
        bottom: 2rem;
        padding: 1.5rem 1rem;
        max-width: 90%;
        border-radius: 10px;
      }

      .carousel-caption h2 {
        font-size: 1.75rem;
        margin-bottom: 0.75rem;
      }

      .carousel-caption p {
        font-size: 0.95rem;
        margin-bottom: 1rem;
      }

      .btn-ingresar {
        padding: 10px 20px;
        font-size: 0.95rem;
      }

      /* Controles del carrusel */
      .carousel-control-prev,
      .carousel-control-next {
        width: 10%;
      }

      .carousel-control-prev-icon,
      .carousel-control-next-icon {
        width: 35px;
        height: 35px;
      }

      /* Indicadores */
      .carousel-indicators [data-bs-target] {
        width: 8px;
        height: 8px;
      }

      /* Cards de información */
      section.info {
        padding: 40px 0;
      }

      .card-custom {
        padding: 20px;
        margin-bottom: 20px;
      }

      .card-custom i {
        font-size: 30px;
      }

      .card-custom h4 {
        font-size: 1.1rem;
      }

      .card-custom p {
        font-size: 0.9rem;
      }

      /* WhatsApp flotante */
      .whatsapp-float {
        bottom: 20px;
        right: 20px;
        padding: 12px;
        font-size: 24px;
      }

      /* Footer */
      footer {
        padding: 20px 10px;
        font-size: 0.9rem;
      }
    }

    /* 📱 Tablets (577px - 768px) */
    @media (min-width: 577px) and (max-width: 768px) {
      .navbar-brand img {
        height: 60px;
        border-radius: 50%;
      }
      
      .navbar-brand span {
        font-size: 1rem;
      }

      .carousel-item {
        height: 70vh;
      }

      .carousel-item img {
        height: 70vh;
      }

      .carousel-caption {
        padding: 1.75rem;
        max-width: 85%;
      }

      .carousel-caption h2 {
        font-size: 2.25rem;
      }

      .carousel-caption p {
        font-size: 1rem;
      }

      .card-custom {
        padding: 25px;
      }

      section.info {
        padding: 60px 0;
      }
    }

    /* 📱 Tablets Grandes (769px - 992px) */
    @media (min-width: 769px) and (max-width: 992px) {
      .carousel-item {
        height: 75vh;
      }

      .carousel-item img {
        height: 75vh;
      }

      .carousel-caption h2 {
        font-size: 2.5rem;
      }

      .carousel-caption p {
        font-size: 1.05rem;
      }
    }

    /* 📱 Landscape Móvil (max-height: 500px) */
    @media (max-height: 500px) and (orientation: landscape) {
      .carousel-item {
        height: 100vh;
      }

      .carousel-item img {
        height: 100vh;
      }

      .carousel-caption {
        bottom: 1rem;
        padding: 1rem;
        max-width: 60%;
      }

      .carousel-caption h2 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
      }

      .carousel-caption p {
        font-size: 0.85rem;
        margin-bottom: 0.75rem;
      }

      .btn-ingresar {
        padding: 8px 15px;
        font-size: 0.85rem;
      }

      .navbar-brand img {
        height: 40px;
        border-radius: 50%;
      }
      
      .navbar-brand span {
        font-size: 0.75rem;
      }

      section.info {
        padding: 30px 0;
      }
    }

    /* 🖥️ Desktop Pequeño (993px - 1200px) */
    @media (min-width: 993px) and (max-width: 1200px) {
      .carousel-caption h2 {
        font-size: 2.75rem;
      }

      .carousel-caption p {
        font-size: 1.05rem;
      }
    }

    /* 🖥️ Desktop Grande (>1200px) */
    @media (min-width: 1201px) {
      .carousel-caption {
        max-width: 70%;
      }
    }

    /* 📱 iPhone SE y dispositivos pequeños (max-width: 375px) */
    @media (max-width: 375px) {
      .navbar-brand img {
        height: 45px;
        border-radius: 50%;
      }
      
      .navbar-brand span {
        font-size: 0.8rem;
      }

      .carousel-item {
        height: 55vh;
        min-height: 350px;
      }

      .carousel-item img {
        height: 55vh;
        min-height: 350px;
      }

      .carousel-caption {
        padding: 1rem 0.75rem;
        bottom: 1.5rem;
      }

      .carousel-caption h2 {
        font-size: 1.5rem;
      }

      .carousel-caption p {
        font-size: 0.85rem;
      }

      .btn-ingresar {
        padding: 8px 16px;
        font-size: 0.85rem;
      }

      .whatsapp-float {
        bottom: 15px;
        right: 15px;
        padding: 10px;
        font-size: 20px;
      }
    }
  </style>
</head>

<body>
  <!-- 🔹 Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="<?= base_url('img/horacios02.jpg') ?>" alt="Escudo I.E. Horacio Zeballos Gámez">
        <span class="ms-2 fw-bold text-dark">I.E. "H. Zeballos G."</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
        </ul>
      </div>
    </div>
  </nav>

  <!-- 🔹 Carrusel -->
  <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-indicators">
      <?php if(!empty($slides)): ?>
        <?php foreach($slides as $index => $slide): ?>
          <button type="button" data-bs-target="#carouselExampleIndicators" 
                  data-bs-slide-to="<?= $index ?>" 
                  class="<?= $index === 0 ? 'active' : '' ?>"></button>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="carousel-inner">
      <?php if(!empty($slides)): ?>
        <?php foreach($slides as $index => $slide): ?>
          <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
            <img src="<?= base_url($slide['imagen']) ?>" alt="<?= esc($slide['titulo']) ?>">
            <div class="carousel-caption">
              <h2><?= esc($slide['titulo']) ?></h2>
              <p><?= esc($slide['descripcion']) ?></p>
              <a href="<?= base_url('index.php/login?rol=' . $slide['tipo_rol']) ?>" 
                 class="btn-ingresar <?= $slide['tipo_rol'] == 'ADMIN' ? 'btn btn-primary' : '' ?>">
                Ingresar
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- Slides por defecto si no hay datos en la BD -->
        <div class="carousel-item active">
          <img src="<?= base_url('assets/img/estudiante.png') ?>" alt="Estudiante">
          <div class="carousel-caption">
            <h2>Estudiante</h2>
            <p>Accede a tus cursos, materiales y progreso académico.</p>
            <a href="<?= base_url('index.php/login?rol=ESTUDIANTE') ?>" class="btn-ingresar">Ingresar</a>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- 🔹 Sección informativa -->
  <section class="info">
    <div class="container">
      <div class="row text-center">
        <div class="col-md-4" data-aos="fade-up">
          <div class="card-custom">
            <i class="bi bi-eye"></i>
            <h4>Visión</h4>
            <p>Ser una institución educativa líder en innovación y calidad académica a nivel nacional.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div class="card-custom">
            <i class="bi bi-bullseye"></i>
            <h4>Misión</h4>
            <p>Formar estudiantes competentes, con valores y compromiso con la sociedad.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
          <div class="card-custom">
            <i class="bi bi-heart"></i>
            <h4>Valores</h4>
            <p>Responsabilidad, respeto, honestidad y trabajo en equipo son los pilares que nos definen.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 🔹 Botón flotante WhatsApp -->
  <a href="https://wa.me/51999999999" class="whatsapp-float" target="_blank" title="Contáctanos por WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <!-- 🔹 Footer -->
  <footer>
    © <?= date('Y') ?> Portal Educativo - Todos los derechos reservados.
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <script>
    AOS.init();
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      new bootstrap.Carousel('#carouselExampleIndicators', {
        interval: 6000,
        ride: 'carousel',
        touch: true,
        pause: 'hover'
      });
    });
  </script>
</body>
</html>
