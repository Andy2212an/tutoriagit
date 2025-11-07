<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Login <?= isset($rol) ? esc($rol) : ''; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 15px;
    }
    
    .login-container {
      width: 100%;
      max-width: 400px;
      margin: 0 auto;
    }
    
    .card {
      border: none;
      border-radius: 20px;
      backdrop-filter: blur(10px);
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }
    
    .card-body {
      padding: 1.5rem;
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
      border: none;
      padding: 12px;
      font-weight: 600;
      border-radius: 10px;
      transition: all 0.3s ease;
      font-size: 0.95rem;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(153, 27, 27, 0.4);
    }
    
    .btn-primary:active {
      transform: translateY(0);
    }
    
    .form-control {
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #e0e0e0;
      font-size: 0.95rem;
    }
    
    .form-control:focus {
      border-color: #991B1B;
      box-shadow: 0 0 0 0.25rem rgba(153, 27, 27, 0.15);
    }
    
    .form-label {
      font-weight: 500;
      color: #333;
      margin-bottom: 8px;
    }
    
    .alert {
      border-radius: 12px;
      border: none;
      padding: 12px 15px;
      font-size: 0.95rem;
    }
    
    .rol-badge {
      display: inline-block;
      padding: 6px 16px;
      background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
      color: white;
      border-radius: 25px;
      font-size: 0.8rem;
      font-weight: 600;
      margin-bottom: 10px;
    }
    
    h4 {
      font-size: 1.5rem;
      font-weight: 700;
      color: #333;
      margin-bottom: 0.5rem;
    }
    
    .text-muted {
      font-size: 0.95rem;
    }
    
    .volver-link {
      color: #991B1B;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s;
    }
    
    .volver-link:hover {
      color: #DC2626;
      text-decoration: underline;
    }
    
    .logo-colegio {
      width: 80px;
      height: 80px;
      margin: 10px auto 15px;
      display: block;
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
      border-radius: 50%;
      object-fit: cover;
    }
    
    /* Responsive para móviles */
    @media (max-width: 576px) {
      body {
        padding: 10px;
      }
      
      .card-body {
        padding: 1.5rem 1.25rem;
      }
      
      h4 {
        font-size: 1.5rem;
      }
      
      .text-muted {
        font-size: 0.9rem;
      }
      
      .form-control {
        padding: 12px;
        font-size: 16px; /* Evita zoom automático en iOS */
      }
      
      .btn-primary {
        padding: 13px;
        font-size: 1rem;
      }
      
      .rol-badge {
        padding: 7px 18px;
        font-size: 0.85rem;
      }
      
      .logo-colegio {
        width: 70px;
        height: 70px;
        margin: 8px auto 12px;
      }
      
      .alert {
        font-size: 0.9rem;
        padding: 10px 12px;
      }
    }
    
    /* Responsive para tablets */
    @media (min-width: 577px) and (max-width: 768px) {
      .login-container {
        max-width: 500px;
      }
      
      .card-body {
        padding: 2.5rem;
      }
    }
    
    /* Responsive para landscape móvil */
    @media (max-height: 600px) and (orientation: landscape) {
      body {
        align-items: flex-start;
        padding-top: 20px;
      }
      
      .card-body {
        padding: 1.5rem;
      }
      
      h4 {
        font-size: 1.4rem;
        margin-bottom: 5px;
      }
      
      .text-muted {
        font-size: 0.85rem;
      }
      
      .mb-3 {
        margin-bottom: 0.75rem !important;
      }
      
      .mb-4 {
        margin-bottom: 1rem !important;
      }
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="card shadow">
    <div class="card-body">
      <div class="text-center mb-3">
        <?php if(isset($rol) && $rol): ?>
          <span class="rol-badge"><i class="bi bi-person-badge"></i> <?= esc($rol) ?></span>
        <?php endif; ?>
        <img src="<?= base_url('img/horacios02.jpg') ?>" alt="Escudo I.E. Horacio Zeballos Gámez" class="logo-colegio">
        <h4 class="mt-2">Iniciar Sesión</h4>
        <p class="text-muted">Ingrese sus credenciales para acceder</p>
      </div>

      <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger d-flex align-items-center">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>
          <div><?= session()->getFlashdata('error') ?></div>
        </div>
      <?php endif; ?>

      <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success d-flex align-items-center">
          <i class="bi bi-check-circle-fill me-2"></i>
          <div><?= session()->getFlashdata('success') ?></div>
        </div>
      <?php endif; ?>

      <form action="<?= base_url('index.php/login/auth') ?>" method="post">
        <div class="mb-3">
          <label for="nomusuario" class="form-label">Usuario</label>
          <input type="text" name="nomusuario" id="nomusuario" class="form-control" required autocomplete="username">
        </div>

        <div class="mb-3">
          <label for="claveacceso" class="form-label">Contraseña</label>
          <input type="password" name="claveacceso" id="claveacceso" class="form-control" required autocomplete="current-password">
        </div>

        <!-- Pasamos el rol seleccionado al controlador -->
        <input type="hidden" name="rol" value="<?= isset($rol) ? esc($rol) : '' ?>">

        <div class="d-grid">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-box-arrow-in-right"></i> Ingresar
          </button>
        </div>
      </form>

      <div class="text-center mt-3">
        <a href="<?= base_url('/') ?>" class="volver-link">
          <i class="bi bi-arrow-left-circle"></i> Volver al inicio
        </a>
      </div>

    </div>
  </div>
</div>

</body>
</html>
