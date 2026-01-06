<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page Moderna - Laravel & Bootstrap</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --secondary-color: #f8fafc;
            --accent-color: #ec4899;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--secondary-color);
            color: #1e293b;
        }

        /* Header Styles */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Hero Section */
        .hero-section {
            padding: 100px 0;
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero-title span {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
            color: white;
        }

        /* Cards Section */
        .card-custom {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            color: white;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        /* Colores dinámicos para Servicios */
        .service-1 {
            border-top: 5px solid #6366f1 !important;
            transition: background 0.3s;
        }

        .service-1 .card-icon {
            background: linear-gradient(135deg, #6366f1 0%, #818cf8 100%);
        }

        .service-1:hover {
            background: #f5f3ff;
        }

        .service-2 {
            border-top: 5px solid #a855f7 !important;
            transition: background 0.3s;
        }

        .service-2 .card-icon {
            background: linear-gradient(135deg, #a855f7 0%, #c084fc 100%);
        }

        .service-2:hover {
            background: #faf5ff;
        }

        .service-3 {
            border-top: 5px solid #ec4899 !important;
            transition: background 0.3s;
        }

        .service-3 .card-icon {
            background: linear-gradient(135deg, #ec4899 0%, #f472b6 100%);
        }

        .service-3:hover {
            background: #fdf2f8;
        }

        .card-custom:hover .card-icon {
            transform: scale(1.1) rotate(10deg);
        }

        /* Animación de entrada suave */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.3s;
        }

        .delay-3 {
            animation-delay: 0.5s;
        }

        /* Form Exercise 2 - UX & Validation */
        .contact-section {
            padding: 80px 0;
            background-color: #f1f5f9;
        }

        .form-control-custom {
            border-radius: 12px;
            padding: 12px 20px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        /* UX Visual Validation */
        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control-custom:not(:placeholder-shown):valid {
            border-color: #10b981;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2310b981'%3E%3Cpath fill-rule='evenodd' d='M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z' clip-rule='evenodd' /%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
        }

        textarea.form-control-custom:not(:placeholder-shown):valid {
            background-position: right 15px top 15px;
            /* Evitar solapamiento con resize handle */
        }

        .form-control-custom:not(:placeholder-shown):invalid {
            border-color: #ef4444;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23ef4444'%3E%3Cpath fill-rule='evenodd' d='M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z' clip-rule='evenodd' /%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
        }

        textarea.form-control-custom:not(:placeholder-shown):invalid {
            background-position: right 15px top 15px;
        }

        .error-message {
            font-size: 0.85rem;
            color: #ef4444;
            margin-top: 5px;
            display: none;
        }

        .form-control-custom:not(:placeholder-shown):invalid+.error-message {
            display: block;
        }

        /* Footer */
        footer {
            padding: 50px 0;
            background: #1e293b;
            color: #94a3b8;
        }

        footer h5 {
            color: white;
            font-weight: 700;
        }

        footer hr {
            border-color: #334155;
        }
    </style>
</head>

<body>

    <!-- Header (Ejercicio 1) -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">MODERN.CORE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#servicios">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#contacto">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section (Ejercicio 1) -->
    <header id="inicio" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Impulsa tu Presencia <span>Digital</span> hoy mismo</h1>
                    <p class="lead mb-4 text-muted">Construimos experiencias web modernas, rápidas y centradas en el
                        usuario. El futuro de tu negocio comienza con un diseño excepcional.</p>
                    <a href="#contacto" class="btn btn-primary-custom">Empezar Ahora</a>
                </div>
                <div class="col-lg-6">
                    <!-- Dynamic Hero Image -->
                    <img src="{{ asset('images/hero.jpg') }}" alt="Hero Image"
                        class="img-fluid rounded-4 shadow-lg mt-5 mt-lg-0">
                </div>
            </div>
        </div>
    </header>

    <!-- Cards Section (Ejercicio 1) -->
    <section id="servicios" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold h1">Nuestros Servicios</h2>
                <p class="text-muted">Soluciones diseñadas para escalar tu negocio</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-custom p-4 service-1 animate-card delay-1">
                        <div class="card-icon">
                            <i class="bi bi-display"></i>
                        </div>
                        <h4 class="fw-bold">Diseño UI/UX</h4>
                        <p class="text-muted">Interfaces intuitivas que enamoran a tus usuarios desde el primer clic.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-custom p-4 service-2 animate-card delay-2">
                        <div class="card-icon">
                            <i class="bi bi-code-slash"></i>
                        </div>
                        <h4 class="fw-bold">Desarrollo Web</h4>
                        <p class="text-muted">Aplicaciones robustas y escalables construidas con las últimas
                            tecnologías.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-custom p-4 service-3 animate-card delay-3">
                        <div class="card-icon">
                            <i class="bi bi-rocket-takeoff"></i>
                        </div>
                        <h4 class="fw-bold">SEO & Marketing</h4>
                        <p class="text-muted">Posicionamos tu marca en los primeros lugares de los buscadores.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section (Ejercicio 2 - UX Focus) -->
    <section id="contacto" class="contact-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold">¿Tienes un proyecto?</h2>
                            <p class="text-muted">Rellena el formulario y te contactaremos en menos de 24h.</p>
                        </div>

                        <form id="ux-form" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label for="nombre" class="form-label fw-bold">Nombre</label>
                                        <input type="text" id="nombre" class="form-control form-control-custom"
                                            placeholder="Tu nombre" required minlength="3">
                                        <div class="error-message">Por favor, introduce al menos 3 caracteres.</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label for="email" class="form-label fw-bold">Correo Electrónico</label>
                                        <input type="email" id="email" class="form-control form-control-custom"
                                            placeholder="ejemplo@correo.com" required>
                                        <div class="error-message">Introduce un correo electrónico válido.</div>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <div class="form-group">
                                        <label for="telefono" class="form-label fw-bold">Teléfono</label>
                                        <input type="tel" id="telefono" class="form-control form-control-custom"
                                            placeholder="+34 600 000 000" pattern="[0-9+ ]{9,15}" required>
                                        <div class="error-message">Introduce un número de teléfono válido.</div>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-4">
                                    <div class="form-group">
                                        <label for="mensaje" class="form-label fw-bold">Mensaje</label>
                                        <textarea id="mensaje" class="form-control form-control-custom" rows="4"
                                            placeholder="Cuéntanos un poco sobre tu idea..." required
                                            minlength="10"></textarea>
                                        <div class="error-message">El mensaje es demasiado corto (mín. 10 caracteres).
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary-custom w-100 py-3">Enviar
                                        Mensaje</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Ejercicio 1) -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">MODERN.CORE</h5>
                    <p>Transformando visiones en realidades digitales desde 2024.</p>
                </div>
                <div class="col-md-4 mb-4 text-md-center">
                    <h5>Enlaces</h5>
                    <ul class="list-unstyled">
                        <li><a href="#inicio" class="text-decoration-none text-muted">Inicio</a></li>
                        <li><a href="#servicios" class="text-decoration-none text-muted">Servicios</a></li>
                        <li><a href="#contacto" class="text-decoration-none text-muted">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 text-md-end">
                    <h5>Contacto</h5>
                    <p class="mb-1">📧 hola@moderncore.io</p>
                    <p>📞 +34 912 345 678</p>
                </div>
            </div>
            <hr>
            <div class="text-center mt-4">
                <p class="mb-0">&copy; 2024 ModernCore Digital. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Icons (for the cards) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Simple UX feedback for form submission
        document.getElementById('ux-form').addEventListener('submit', function (e) {
            e.preventDefault();
            if (this.checkValidity()) {
                alert('¡Gracias! Hemos recibido tu mensaje correctamente.');
                this.reset();
            } else {
                alert('Por favor, revisa los campos marcados en rojo.');
            }
        });
    </script>
</body>

</html>