<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TecExpert - Soluciones Técnicas Profesionales</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <!-- Archivo CSS personalizado -->
  <link rel="stylesheet" href="Frontend/styles.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">
        <i class="bi bi-cpu-fill"></i> TecExpert
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
        aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="registraSolicitud.php">Solicitudes</a></li>
          <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
          <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
          <li class="nav-item"><a class="nav-link" href="#nosotros">Nosotros</a></li>
        </ul>
        <a href="registraSolicitud.php" class="btn btn-primary ms-lg-3 mt-2 mt-lg-0">
          Nueva Solicitud
        </a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="titulosCha">Expertos en Reparación de Equipos</h1>
          <p class="lead">Soluciones técnicas integrales para computadoras, laptops e impresoras. Más de 10 años brindando servicio confiable y garantizado.</p>
          <div class="mt-4">
            <a href="registraSolicitud.php" class="btn btn-primary btn-lg me-3">
              <i class="bi bi-wrench me-2"></i>Solicitar Reparación
            </a>
            <a href="#contacto" class="btn btn-outline-primary btn-lg">
              <i class="bi bi-telephone me-2"></i>Contactar Soporte
            </a>
          </div>
        </div>
        <div class="col-lg-6 mt-4 mt-lg-0">
          <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
               alt="Reparación de equipos" class="img-fluid rounded">
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="py-5">
    <div class="container">
      <div class="row text-center">
        <div class="col-md-3 col-6 mb-4">
          <div class="stat-number">2,500+</div>
          <p>Equipos Reparados</p>
        </div>
        <div class="col-md-3 col-6 mb-4">
          <div class="stat-number">98%</div>
          <p>Satisfacción del Cliente</p>
        </div>
        <div class="col-md-3 col-6 mb-4">
          <div class="stat-number">24/7</div>
          <p>Soporte Disponible</p>
        </div>
        <div class="col-md-3 col-6 mb-4">
          <div class="stat-number">10+</div>
          <p>Años de Experiencia</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Servicios Section -->
  <section id="servicios" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2>Nuestros Servicios Especializados</h2>
        <p class="text-muted">Soluciones técnicas completas para todas tus necesidades</p>
      </div>

      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="card h-100">
            <div class="service-icon">
              <i class="bi bi-laptop"></i>
            </div>
            <div class="card-body text-center">
              <h4 class="card-title">Reparación de PCs y Laptops</h4>
              <p class="card-text">
                Diagnóstico y reparación de hardware y software. Reemplazo de componentes, 
                eliminación de virus, recuperación de datos y optimización del sistema.
              </p>
              <div class="tech-image-container mt-3">
                <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                     alt="Reparación de computadoras" class="tech-image img-fluid rounded">
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card h-100">
            <div class="service-icon">
              <i class="bi bi-printer"></i>
            </div>
            <div class="card-body text-center">
              <h4 class="card-title">Mantenimiento de Impresoras</h4>
              <p class="card-text">
                Reparación y mantenimiento de impresoras láser, inkjet y multifuncionales. 
                Limpieza de cabezales, calibración y solución de problemas de conectividad.
              </p>
              <div class="tech-image-container mt-3">
                <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                     alt="Reparación de impresoras" class="tech-image img-fluid rounded">
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card h-100">
            <div class="service-icon">
              <i class="bi bi-shield-check"></i>
            </div>
            <div class="card-body text-center">
              <h4 class="card-title">Mantenimiento Preventivo</h4>
              <p class="card-text">
                Limpieza interna, actualización de software, respaldo de datos y optimización 
                para extender la vida útil de tus equipos y prevenir fallas futuras.
              </p>
              <div class="tech-image-container mt-3">
                <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                     alt="Mantenimiento preventivo" class="tech-image img-fluid rounded">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonios -->
  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-5">Lo que Dicen Nuestros Clientes</h2>
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="testimonial-card">
            <div class="testimonial-text">
              "Excelente servicio, repararon mi laptop en menos de 24 horas. El equipo es muy profesional y los precios justos."
            </div>
            <div class="client-name">- Carlos Mendoza</div>
            <div class="text-warning">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="testimonial-card">
            <div class="testimonial-text">
              "Mi impresora no funcionaba hace meses, TecExpert la dejó como nueva. Muy recomendados."
            </div>
            <div class="client-name">- Ana Rodríguez</div>
            <div class="text-warning">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-half"></i>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="testimonial-card">
            <div class="testimonial-text">
              "Servicio rápido y eficiente. Solucionaron problemas de mi PC que otros no pudieron. Definitivamente volveré."
            </div>
            <div class="client-name">- Luis González</div>
            <div class="text-warning">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-5 bg-primary text-white">
    <div class="container text-center">
      <h2>¿Necesitas Reparar tu Equipo?</h2>
      <p class="lead mb-4">Contáctanos ahora y recibe un diagnóstico gratuito</p>
      <a href="registraSolicitud.php" class="btn btn-light btn-lg">
        <i class="bi bi-wrench-adjustable-circle me-2"></i>Solicitar Servicio
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contacto" class="bg-dark text-white py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4">
          <h4><i class="bi bi-cpu-fill me-2"></i>TecExpert</h4>
          <p>Especialistas en reparación y mantenimiento de equipos tecnológicos con más de 10 años de experiencia en el mercado.</p>
          <div class="social-icons mt-4">
            <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-white me-3"><i class="bi bi-whatsapp"></i></a>
            <a href="#" class="text-white"><i class="bi bi-envelope"></i></a>
          </div>
        </div>
        <div class="col-lg-4 mb-4">
          <h5>Contacto</h5>
          <ul class="list-unstyled mt-3">
            <li><i class="bi bi-geo-alt me-2"></i> Av. Tecnología #123, Ciudad</li>
            <li><i class="bi bi-telephone me-2"></i> (555) 123-4567</li>
            <li><i class="bi bi-whatsapp me-2"></i> +52 555 987 6543</li>
            <li><i class="bi bi-envelope me-2"></i> info@tecexpert.com</li>
          </ul>
        </div>
        <div class="col-lg-4 mb-4">
          <h5>Horarios</h5>
          <ul class="list-unstyled mt-3">
            <li>Lunes a Viernes: 9:00 AM - 7:00 PM</li>
            <li>Sábados: 9:00 AM - 2:00 PM</li>
            <li>Emergencias: 24/7</li>
          </ul>
        </div>
      </div>
      <hr class="mt-4 mb-3">
      <div class="text-center">
        <p class="mb-0">© 2025 TecExpert - Todos los derechos reservados</p>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Smooth scrolling para enlaces internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>
</body>
</html>