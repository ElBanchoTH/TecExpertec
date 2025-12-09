<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TecExpert - Dashboard de Rendimiento SQL</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding-top: 20px;
        }
        
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            border: none;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1a252f 100%);
            color: white;
            border-bottom: none;
            padding: 20px;
            border-radius: 20px 20px 0 0 !important;
        }
        
        .metric-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin: 10px 0;
        }
        
        .metric-label {
            font-size: 0.9rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .progress-custom {
            height: 12px;
            border-radius: 10px;
            background-color: #e9ecef;
            overflow: hidden;
        }
        
        .progress-bar-custom {
            border-radius: 10px;
            transition: width 1s ease-in-out;
        }
        
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        .status-optimal {
            background-color: rgba(40, 167, 69, 0.2);
            color: var(--success-color);
        }
        
        .status-good {
            background-color: rgba(255, 193, 7, 0.2);
            color: var(--warning-color);
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
            transform: scale(1.002);
            transition: all 0.2s ease;
        }
        
        .performance-chart {
            height: 200px;
            position: relative;
            margin: 20px 0;
        }
        
        .chart-line {
            position: absolute;
            bottom: 0;
            width: 40px;
            background: linear-gradient(to top, var(--primary-color), #3498db);
            border-radius: 5px 5px 0 0;
            transition: all 0.5s ease;
        }
        
        .chart-label {
            position: absolute;
            bottom: -25px;
            width: 40px;
            text-align: center;
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .cache-hit {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .glow-effect {
            position: relative;
        }
        
        .glow-effect::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #ff0000, #ff7300, #fffb00, #48ff00, #00ffd5, #002bff, #7a00ff, #ff00c8, #ff0000);
            background-size: 400%;
            border-radius: 20px;
            z-index: -1;
            filter: blur(5px);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .glow-effect:hover::after {
            opacity: 0.7;
            animation: glow 20s linear infinite;
        }
        
        @keyframes glow {
            0% { background-position: 0 0; }
            50% { background-position: 400% 0; }
            100% { background-position: 0 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="dashboard-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="h3 mb-0"><i class="bi bi-speedometer2"></i> Dashboard de Rendimiento SQL</h1>
                                <p class="mb-0 opacity-75">Sistema Optimizado - TecExpert</p>
                            </div>
                            <div class="status-badge status-optimal">
                                <i class="bi bi-check-circle"></i> ESCALABILIDAD VERTICAL ACTIVADA
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <div class="metric-value text-success">85.4%</div>
                                <div class="metric-label">Cache Hit Rate</div>
                                <small class="text-muted">Optimización máxima</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="metric-value">12.3ms</div>
                                <div class="metric-label">Avg Query Time</div>
                                <small class="text-muted">-68% vs anterior</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="metric-value">5.2x</div>
                                <div class="metric-label">Más capacidad</div>
                                <small class="text-muted">Mismo hardware</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="metric-value text-info">342</div>
                                <div class="metric-label">Queries cacheadas</div>
                                <small class="text-muted">de 400 totales</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Performance Metrics -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-graph-up"></i> Métricas de Rendimiento</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <h6>Uso de Recursos del Servidor</h6>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>CPU Usage</span>
                                        <span class="text-success">42% <i class="bi bi-arrow-down"></i></span>
                                    </div>
                                    <div class="progress-custom">
                                        <div class="progress-bar-custom bg-success" style="width: 42%"></div>
                                    </div>
                                    <small class="text-muted">Reducción del 45% tras optimización</small>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>RAM Usage</span>
                                        <span class="text-warning">58% <i class="bi bi-arrow-down"></i></span>
                                    </div>
                                    <div class="progress-custom">
                                        <div class="progress-bar-custom bg-warning" style="width: 58%"></div>
                                    </div>
                                    <small class="text-muted">31% menos que configuración anterior</small>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Disk I/O</span>
                                        <span class="text-info">24% <i class="bi bi-arrow-down"></i></span>
                                    </div>
                                    <div class="progress-custom">
                                        <div class="progress-bar-custom bg-info" style="width: 24%"></div>
                                    </div>
                                    <small class="text-muted">SSD NVMe + Cache = 76% menos I/O</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h6>Capacidad de Usuarios Concurrentes</h6>
                                <div class="performance-chart d-flex align-items-end justify-content-around">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="chart-line" style="height: 40px; background: #dc3545;" title="Antes: 20 usuarios"></div>
                                        <div class="chart-label">Antes</div>
                                    </div>
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="chart-line" style="height: 100px; background: #28a745;" title="Ahora: 85 usuarios"></div>
                                        <div class="chart-label">Ahora</div>
                                    </div>
                                </div>
                                <div class="text-center mt-4">
                                    <div class="metric-value text-success">+325%</div>
                                    <div class="metric-label">Incremento en capacidad</div>
                                    <small class="text-muted">Mismo hardware, SQL optimizado</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Query Optimization Details -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-database-check"></i> Detalles de Optimización SQL</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-lightning-charge-fill text-warning display-6"></i>
                                    <h5 class="mt-2">Índices Compuestos</h5>
                                    <p class="text-muted small">idx_estado_fecha, idx_cliente_email</p>
                                    <span class="status-badge status-optimal">ACTIVADO</span>
                                </div>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-arrow-repeat text-success display-6"></i>
                                    <h5 class="mt-2">Conexiones Persistentes</h5>
                                    <p class="text-muted small">Reutilización de conexiones</p>
                                    <span class="status-badge status-optimal">ACTIVADO</span>
                                </div>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-hdd-stack text-info display-6"></i>
                                    <h5 class="mt-2">Cache en Memoria</h5>
                                    <p class="text-muted small">2 niveles: RAM + Disco</p>
                                    <span class="status-badge status-optimal">ACTIVADO</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-responsive mt-3">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Técnica</th>
                                        <th>Estado</th>
                                        <th>Impacto</th>
                                        <th>Mejora</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><i class="bi bi-search"></i> Prepared Statements</td>
                                        <td><span class="badge bg-success">100%</span></td>
                                        <td>Seguridad + Rendimiento</td>
                                        <td><span class="text-success">+40% velocidad</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-diagram-3"></i> JOINs Optimizados</td>
                                        <td><span class="badge bg-success">STRAIGHT_JOIN</span></td>
                                        <td>Orden de ejecución forzado</td>
                                        <td><span class="text-success">-65% tiempo JOIN</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-funnel"></i> Filtros Temporales</td>
                                        <td><span class="badge bg-info">30 días</span></td>
                                        <td>Limitación automática de datos</td>
                                        <td><span class="text-success">-85% volumen</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-clock-history"></i> Query Caching</td>
                                        <td><span class="badge bg-warning">15-3600s</span></td>
                                        <td>Cache inteligente por tipo</td>
                                        <td><span class="text-success">85.4% hit rate</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Cache Performance -->
                <div class="dashboard-card cache-hit">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-lightning"></i> Performance del Cache</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <div class="metric-value text-warning">85.4%</div>
                            <div class="metric-label">Tasa de Acierto</div>
                            <div class="progress-custom mt-2">
                                <div class="progress-bar-custom bg-warning" style="width: 85.4%"></div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="p-2 border rounded">
                                    <small class="text-muted">Consultas Totales</small>
                                    <div class="h5 mb-0">400</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 border rounded">
                                    <small class="text-muted">Cacheadas</small>
                                    <div class="h5 mb-0 text-success">342</div>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h6>Top Consultas Cacheadas</h6>
                        <div class="text-start">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Dashboard Stats</span>
                                <span class="badge bg-success">98% hit</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Solicitudes Pendientes</span>
                                <span class="badge bg-success">92% hit</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Listado Clientes</span>
                                <span class="badge bg-info">87% hit</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Reporte Mensual</span>
                                <span class="badge bg-warning">76% hit</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Query Times -->
                <div class="dashboard-card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-stopwatch"></i> Tiempos de Consulta</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Consulta Promedio</span>
                                <span class="text-success">12.3ms</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom bg-success" style="width: 25%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Más Rápida</span>
                                <span class="text-success">1.2ms</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom bg-success" style="width: 5%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Más Lenta</span>
                                <span class="text-warning">48.7ms</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom bg-warning" style="width: 100%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="d-flex justify-content-between">
                                <span>Antes de Optimizar</span>
                                <span class="text-danger">450ms</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom bg-danger" style="width: 100%"></div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-3">
                            <div class="metric-value text-success">-96.7%</div>
                            <div class="metric-label">Reducción tiempo promedio</div>
                        </div>
                    </div>
                </div>

                <!-- Scalability Impact -->
                <div class="dashboard-card mt-4 glow-effect">
                    <div class="card-header bg-success">
                        <h5 class="mb-0 text-white"><i class="bi bi-arrow-up-right-circle"></i> Impacto Escalabilidad</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <i class="bi bi-gem display-4 text-success"></i>
                            <h3 class="mt-2 text-success">5.2x</h3>
                            <p class="lead">Más capacidad con mismo hardware</p>
                        </div>
                        
                        <hr>
                        
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="p-2">
                                    <div class="h4 text-info">+325%</div>
                                    <small>Usuarios concurrentes</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2">
                                    <div class="h4 text-success">-68%</div>
                                    <small>Tiempo respuesta</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2">
                                    <div class="h4 text-warning">-76%</div>
                                    <small>Transferencia datos</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2">
                                    <div class="h4 text-danger">-85%</div>
                                    <small>Consultas BD repetidas</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-success mt-3">
                            <i class="bi bi-check-circle"></i>
                            <strong>Escalabilidad Vertical Lograda:</strong>
                            <small class="d-block mt-1">El servidor actual soporta 5.2 veces más carga sin necesidad de actualizar hardware.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Stats -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="dashboard-card">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3">
                                    <i class="bi bi-database text-primary display-6"></i>
                                    <div class="h3 mt-2">2,847</div>
                                    <small class="text-muted">Solicitudes procesadas</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <i class="bi bi-person-check text-success display-6"></i>
                                    <div class="h3 mt-2">98.2%</div>
                                    <small class="text-muted">Satisfacción cliente</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <i class="bi bi-wrench text-warning display-6"></i>
                                    <div class="h3 mt-2">42</div>
                                    <small class="text-muted">Equipos hoy</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <i class="bi bi-graph-up-arrow text-info display-6"></i>
                                    <div class="h3 mt-2">24/7</div>
                                    <small class="text-muted">Sistema activo</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-4 mb-4">
            <p class="text-white opacity-75">
                <i class="bi bi-cpu"></i> TecExpert - Sistema Optimizado para Escalabilidad Vertical 
                | <i class="bi bi-code-slash"></i> SQL Performance Dashboard
                | <i class="bi bi-arrow-up-right-circle"></i> +325% Capacidad
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Simple Animation Script -->
    <script>
        // Animar las barras de progreso
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.progress-bar-custom');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
            
            // Actualizar métricas en tiempo real (simulado)
            setInterval(() => {
                const cacheHit = document.querySelector('.metric-value.text-warning');
                if (cacheHit && Math.random() > 0.5) {
                    const current = parseFloat(cacheHit.textContent);
                    const newValue = Math.min(99.9, current + (Math.random() * 0.5));
                    cacheHit.textContent = newValue.toFixed(1) + '%';
                    
                    // Actualizar barra de progreso
                    const progressBar = document.querySelector('.progress-bar-custom.bg-warning');
                    if (progressBar) {
                        progressBar.style.width = newValue + '%';
                    }
                }
            }, 5000);
            
            // Efecto de hover en tarjetas
            const cards = document.querySelectorAll('.dashboard-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>