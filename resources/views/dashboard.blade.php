<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ModernCore</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-bg: #f8fafc;
            --sidebar-bg: #1e293b;
            --accent-color: #6366f1;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--primary-bg);
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: var(--sidebar-bg);
            color: #fff;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 2rem;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link-custom {
            color: #94a3b8;
            padding: 12px 2rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: white;
            background: rgba(255, 255, 255, 0.05);
            border-left-color: var(--accent-color);
        }

        .nav-link-custom i {
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Top Navbar */
        .top-nav {
            background: white;
            padding: 1rem 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Metric Cards */
        .card-metric {
            border: none;
            border-radius: 20px;
            padding: 1.5rem;
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .card-metric:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        /* Table Style */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            border-top: none;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            padding: 1rem;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .toggle-sidebar {
                display: block !important;
            }

            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(2px);
                z-index: 999;
                display: none;
                transition: opacity 0.3s ease;
            }

            .sidebar-overlay.active {
                display: block;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar-overlay" id="overlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            MODERN.ADMIN
        </div>
        <nav class="mt-4">
            <a href="#" class="nav-link-custom active">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="#" class="nav-link-custom">
                <i class="bi bi-people"></i> Usuarios
            </a>
            <a href="#" class="nav-link-custom">
                <i class="bi bi-cart3"></i> Ventas
            </a>
            <a href="#" class="nav-link-custom">
                <i class="bi bi-graph-up-arrow"></i> Reportes
            </a>
            <a href="#" class="nav-link-custom">
                <i class="bi bi-gear"></i> Configuración
            </a>
            <div class="mt-5 px-4 text-muted small">ACCESOS RÁPIDOS</div>
            <a href="/landing" class="nav-link-custom">
                <i class="bi bi-house"></i> Ir a la Web
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Nav -->
        <div class="top-nav">
            <button class="btn btn-light toggle-sidebar d-none" id="toggleBtn">
                <i class="bi bi-list"></i>
            </button>
            <h4 class="mb-0 fw-bold">Panel de Control</h4>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-light rounded-circle shadow-sm" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg">
                        <li><a class="dropdown-item" href="#">Nueva venta hoy</a></li>
                        <li><a class="dropdown-item" href="#">Usuario registrado</a></li>
                    </ul>
                </div>
                <div class="ms-3 d-flex align-items-center">
                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=6366f1&color=fff"
                        class="rounded-circle me-2" width="35" alt="Avatar">
                    <span class="fw-semibold d-none d-md-inline">Administrador</span>
                </div>
            </div>
        </div>

        <!-- Metric Cards Grid -->
        <div class="row g-4 mb-4">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card-metric">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                    <h6 class="text-muted mb-1">Total Usuarios</h6>
                    <h3 class="fw-bold mb-0">1,254</h3>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> 12% vs mes anterior</small>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card-metric">
                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <h6 class="text-muted mb-1">Ventas Hoy</h6>
                    <h3 class="fw-bold mb-0">$8,450</h3>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> 5.4% vs ayer</small>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card-metric">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <h6 class="text-muted mb-1">Pedidos Pendientes</h6>
                    <h3 class="fw-bold mb-0">24</h3>
                    <small class="text-danger"><i class="bi bi-arrow-down"></i> 2 pedidos nuevos</small>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card-metric">
                    <div class="icon-box bg-info bg-opacity-10 text-info">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h6 class="text-muted mb-1">Rendimiento</h6>
                    <h3 class="fw-bold mb-0">98.2%</h3>
                    <small class="text-muted">Tiempo de actividad</small>
                </div>
            </div>
        </div>

        <!-- Table Grid Section -->
        <div class="row g-4">
            <div class="col-12 col-xl-8">
                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Últimos Pedidos</h5>
                        <button class="btn btn-primary btn-sm rounded-pill px-3">Ver todos</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID Pedido</th>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ORD-7742</td>
                                    <td><img src="https://ui-avatars.com/api/?name=Juan+P&background=random"
                                            class="rounded-circle me-2" width="25"> Juan Pérez</td>
                                    <td>23 Dic, 2024</td>
                                    <td class="fw-bold">$120.00</td>
                                    <td><span
                                            class="badge-status bg-success bg-opacity-10 text-success">Completado</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#ORD-7741</td>
                                    <td><img src="https://ui-avatars.com/api/?name=Maria+L&background=random"
                                            class="rounded-circle me-2" width="25"> Maria Lopez</td>
                                    <td>22 Dic, 2024</td>
                                    <td class="fw-bold">$450.50</td>
                                    <td><span
                                            class="badge-status bg-warning bg-opacity-10 text-warning">Pendiente</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#ORD-7740</td>
                                    <td><img src="https://ui-avatars.com/api/?name=Carlos+R&background=random"
                                            class="rounded-circle me-2" width="25"> Carlos Ruiz</td>
                                    <td>22 Dic, 2024</td>
                                    <td class="fw-bold">$89.00</td>
                                    <td><span class="badge-status bg-info bg-opacity-10 text-info">Enviado</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-4">
                <div class="table-container">
                    <h5 class="fw-bold mb-4">Actividad Reciente</h5>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="bi bi-circle-fill text-primary" style="font-size: 8px;"></i>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 fw-semibold h6">Nuevo registro: Ana García</p>
                            <small class="text-muted">Hace 5 minutos</small>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="bi bi-circle-fill text-success" style="font-size: 8px;"></i>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 fw-semibold h6">Venta realizada #7742</p>
                            <small class="text-muted">Hace 15 minutos</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar en móvil
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleBtn');
        const overlay = document.getElementById('overlay');

        const toggleSidebar = () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        };

        toggleBtn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        // Cerrar sidebar al hacer clic en un link en móvil
        sidebar.querySelectorAll('.nav-link-custom').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) toggleSidebar();
            });
        });
    </script>
</body>

</html>