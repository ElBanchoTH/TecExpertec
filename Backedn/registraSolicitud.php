<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Solicitud - TecExpert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
   


</head>
<body>
<style>
    /* ===== FONDO GENERAL ===== */
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* ===== CONTENEDOR PRINCIPAL ===== */
.container {
    animation: fadeIn 1s ease-in-out;
}

/* ===== TARJETA DEL FORMULARIO ===== */
.card {
    border-radius: 18px;
    overflow: hidden;
    backdrop-filter: blur(10px);
    background: rgba(18, 18, 18, 0.95);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6);
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-6px);
}

/* ===== ENCABEZADO ===== */
.card-header {
    font-size: 1.4rem;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ===== INPUTS Y SELECT ===== */
.form-control,
.form-select,
textarea {
    border-radius: 12px;
    padding: 12px;
    transition: all 0.3s ease-in-out;
}

.form-control:focus,
.form-select:focus,
textarea:focus {
    border-color: #0dcaf0;
    box-shadow: 0 0 12px rgba(13, 202, 240, 0.7);
    background-color: #343a40;
    color: #fff;
}

/* ===== PLACEHOLDER ===== */
::placeholder {
    color: #cfcfcf;
    opacity: 0.7;
}

/* ===== BOTÓN ===== */
.btn-info {
    border-radius: 30px;
    font-weight: bold;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(13, 202, 240, 0.4);
}

.btn-info:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 30px rgba(13, 202, 240, 0.7);
}

/* ===== MENSAJES ALERTA ===== */
.alert {
    border-radius: 14px;
    font-weight: 600;
    text-align: center;
    animation: fadeIn 0.7s ease-in-out;
}

/* ===== VALIDACIÓN ===== */
.was-validated .form-control:valid,
.was-validated .form-select:valid {
    border-color: #198754;
    box-shadow: 0 0 8px rgba(25, 135, 84, 0.6);
}

.was-validated .form-control:invalid,
.was-validated .form-select:invalid {
    border-color: #dc3545;
    box-shadow: 0 0 8px rgba(220, 53, 69, 0.6);
}

/* ===== ANIMACIONES ===== */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
/* ===== HERO DEL REGISTRO ===== */
.hero-registro {
    position: relative;
    height: 300px;
    width: 100%;
    background: url("https://images.unsplash.com/photo-1581092334391-96f3c1ae90ef") center/cover no-repeat;
    margin-bottom: 40px;
}

.hero-overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.75);
    top: 0;
    left: 0;
}

.hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    animation: fadeIn 1.2s ease-in-out;
}

.hero-content h1 {
    text-shadow: 0 5px 15px rgba(0,0,0,0.8);
}

.hero-content p {
    opacity: 0.9;
}


</style>

<header class="hero-registro d-flex align-items-center justify-content-center text-center">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="display-4 fw-bold">Registro de Solicitud</h1>
        <p class="lead">Completa el formulario y nos pondremos en contacto contigo</p>
        <span class="badge bg-info text-dark px-4 py-2 fs-6 mt-3">Soporte Técnico Profesional</span>
    </div>
</header>



<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card bg-dark text-light border-info shadow-lg">
                <div class="card-header bg-info text-dark text-center">
                    <h3><i class="fas fa-tools me-2"></i>Registrar Solicitud</h3>
                </div>
                <div class="card-body">
                    <form action="" method="post" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label fw-bold">Nombre del Cliente</label>
                                <input type="text" class="form-control bg-secondary text-light border-info" name="nombre" id="nombre" placeholder="Nombre completo" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]{2,}" required>
                                <div class="invalid-feedback">Ingresa un nombre válido (solo letras, mínimo 2 caracteres).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="correo" class="form-label fw-bold">Correo Electrónico</label>
                                <input type="email" class="form-control bg-secondary text-light border-info" name="correo" id="correo" placeholder="Correo del cliente" required>
                                <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label fw-bold">Teléfono</label>
                                <input type="tel" class="form-control bg-secondary text-light border-info" name="telefono" id="telefono" placeholder="Número de teléfono (10 dígitos)" pattern="[0-9]{10}" required>
                                <div class="invalid-feedback">Ingresa un número de teléfono válido (10 dígitos).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="tipo_equipo" class="form-label fw-bold">Tipo de Equipo</label>
                                <select class="form-select bg-secondary text-light border-info" name="tipo_equipo" id="tipo_equipo" required>
                                    <option value="" disabled selected>Selecciona el tipo de equipo</option>
                                    <option value="PC de escritorio">PC de escritorio</option>
                                    <option value="Laptop">Laptop</option>
                                    <option value="Impresora">Impresora</option>
                                </select>
                                <div class="invalid-feedback">Selecciona un tipo de equipo.</div>
                            </div>

                            <div class="col-12">
                                <label for="descripcion" class="form-label fw-bold">Descripción del Problema</label>
                                <textarea class="form-control bg-secondary text-light border-info" name="descripcion" id="descripcion" rows="4" placeholder="Describe el problema del equipo" required></textarea>
                                <div class="invalid-feedback">La descripción es obligatoria.</div>
                            </div>

                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-info btn-lg mt-2"><i class="fas fa-paper-plane me-2"></i>Registrar Solicitud</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FontAwesome para iconos -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>



            <?php
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                require_once('conexion.php');
                $c = new Conexion();

                $nombre = $_POST['nombre'] ?? '';
                $correo = $_POST['correo'] ?? '';
                $telefono = $_POST['telefono'] ?? '';
                $tipo_equipo = $_POST['tipo_equipo'] ?? '';
                $descripcion = $_POST['descripcion'] ?? '';

                if (empty($nombre) || empty($correo) || empty($telefono) || empty($tipo_equipo) || empty($descripcion)) {
                    echo '<div class="alert alert-danger mt-3">Todos los campos son obligatorios.</div>';
                } else {
                    // Insertar solicitud usando la función de tu clase
                    $res = $c->insertarSolicitud($nombre, $correo, $telefono, $tipo_equipo, $descripcion);

                    if ($res) {
                        echo '<div class="alert alert-success mt-3">Solicitud registrada correctamente.</div>';
                    } else {
                        echo '<div class="alert alert-danger mt-3">Error al registrar la solicitud.</div>';
                    }
                }
            }
            ?>
        



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})();
</script>

</body>
</html>
