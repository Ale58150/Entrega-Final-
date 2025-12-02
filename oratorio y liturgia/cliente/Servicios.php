<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios</title>
    <link rel="shortcut icon" href="../assets/img/logo.jpg">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --dark-blue: #003366;
            /* Azul oscuro profesional */
            --medium-blue: #0056b3;
            /* Azul intermedio */
            --gold: #FFD700;
            /* Amarillo dorado profesional */
            --light-gold: #FFED4E;
            /* Amarillo claro */
            --white: #FFFFFF;
            /* Blanco puro */
            --light-gray: #F5F5F5;
            /* Gris muy claro para fondos */
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--white);
            color: #333;
            line-height: 1.6;
        }

        /* Header y Navegación */
        .navbar {
            background-color: var(--dark-blue);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--white) !important;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background-color: var(--medium-blue);
            transform: translateY(-2px);
        }

        .navbar-nav .nav-link.active {
            background-color: var(--gold);
            color: var(--dark-blue) !important;
        }

        .dropdown-menu {
            background-color: var(--white);
            border: 1px solid var(--medium-blue);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
            overflow: hidden;
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.2s ease;
            color: var(--dark-blue);
            font-weight: 500;
        }

        .dropdown-item:hover {
            background-color: rgba(255, 215, 0, 0.2);
            color: var(--dark-blue);
            padding-left: 25px;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0, 51, 102, 0.85), rgba(0, 51, 102, 0.9)), url('https://images.unsplash.com/photo-1544830287-5a58576799b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: var(--white);
            padding: 120px 0;
            text-align: center;
            margin-bottom: 50px;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-section p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }

        .btn-hero {
            background-color: var(--gold);
            color: var(--dark-blue);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-hero:hover {
            background-color: var(--light-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            color: var(--dark-blue);
        }

        /* Sección de Servicios */
        .services-section {
            padding: 80px 0;
            background-color: var(--light-gray);
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .section-title h2 {
            color: var(--dark-blue);
            font-weight: 700;
            margin-bottom: 15px;
            display: inline-block;
        }

        .section-title h2:after {
            content: '';
            position: absolute;
            width: 70px;
            height: 4px;
            background-color: var(--gold);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .service-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            overflow: hidden;
            height: 100%;
            border: none;
            margin-bottom: 25px;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .service-icon {
            background: linear-gradient(135deg, var(--gold), var(--light-gold));
            color: var(--dark-blue);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto;
            font-size: 2rem;
        }

        .service-card-body {
            padding: 0 25px 25px;
            text-align: center;
        }

        .service-card-title {
            color: var(--dark-blue);
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }

        .service-card-text {
            color: #555;
            line-height: 1.6;
        }

        .service-btn {
            background: linear-gradient(135deg, var(--dark-blue), var(--medium-blue));
            border: none;
            color: var(--white);
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 15px;
            display: inline-block;
            text-decoration: none;
        }

        .service-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            color: var(--white);
        }

        /* Sección Evento Cultural */
        .event-section {
            padding: 80px 0;
            background-color: var(--white);
        }

        .event-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: var(--white);
            border: 1px solid rgba(0, 51, 102, 0.1);
        }

        .event-image {
            height: 300px;
            background-image: url('https://images.unsplash.com/photo-1544830287-5a58576799b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
        }

        .event-content {
            padding: 30px;
        }

        .event-content h3 {
            color: #ffffff;
            /* blanco */
            font-weight: 700;
            margin-bottom: 15px;
        }


        .event-content p {
            color: #fffdfdf3;
            margin-bottom: 20px;
        }

        .event-btn {
            background-color: var(--gold);
            color: var(--dark-blue);
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .event-btn:hover {
            background-color: var(--light-gold);
            transform: scale(1.05);
        }

        /* Footer */
        .footer {
            background-color: var(--dark-blue);
            color: var(--white);
            padding: 50px 0 20px;
        }

        .footer h5 {
            color: var(--gold);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            margin-bottom: 10px;
        }

        .footer ul li a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer ul li a:hover {
            color: var(--gold);
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .service-card,
        .event-card {
            animation: fadeInUp 0.5s ease forwards;
            opacity: 0;
        }

        .service-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .service-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .service-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .service-card:nth-child(4) {
            animation-delay: 0.4s;
        }

        .service-card:nth-child(5) {
            animation-delay: 0.5s;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.2rem;
            }

            .service-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Barra de Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-church me-2"></i>Oratorio y Liturgia
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="../cliente/PaginaInicio.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Nuestro Equipo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Galería</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Actividades</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Servicios
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                            <li><a class="dropdown-item" href="#formacion"><i class="fas fa-bible me-2"></i>Formación Sacramental</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#voluntariado"><i class="fas fa-hands-helping me-2"></i>Voluntariado Social</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#musical"><i class="fas fa-music me-2"></i>Musical</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#talleres"><i class="fas fa-user-graduate me-2"></i>Talleres para Universitarios</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#asociacionismo"><i class="fas fa-users me-2"></i>Asociacionismo</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>BIENVENIDO AL ORATORIO Y LITURGIA</h1>
            <p>Un espacio de crecimiento espiritual, comunidad y servicio. Descubre nuestra misión y únete a nuestras actividades.</p>
            <button class="btn btn-hero">Conoce Más</button>
        </div>
    </section>

    <!-- Sección de Servicios -->
    <section class="services-section" id="servicios">
        <div class="container">
            <div class="section-title">
                <h2>Nuestros Servicios</h2>
                <p>Descubre todas las actividades y programas que ofrecemos para el crecimiento espiritual y comunitario</p>
            </div>

            <div class="row">
                <!-- Formación Sacramental -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card" id="formacion">
                        <div class="service-icon">
                            <i class="fas fa-bible"></i>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-card-title">Formación Sacramental</h3>
                            <p class="service-card-text">
                                Programas de preparación para los sacramentos: Bautismo, Primera Comunión, Confirmación y Matrimonio.
                                Formación espiritual continua para todas las edades.
                            </p>
                            <a href="#" class="service-btn">Más información</a>
                        </div>
                    </div>
                </div>

                <!-- Voluntariado Social -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card" id="voluntariado">
                        <div class="service-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-card-title">Voluntariado Social</h3>
                            <p class="service-card-text">
                                Participa en nuestras iniciativas de servicio comunitario. Ayuda a quienes más lo necesitan
                                y forma parte de un equipo comprometido con el bienestar social.
                            </p>
                            <a href="#" class="service-btn">Más información</a>
                        </div>
                    </div>
                </div>

                <!-- Musical -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card" id="musical">
                        <div class="service-icon">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-card-title">Musical</h3>
                            <p class="service-card-text">
                                Coros, grupos instrumentales y talleres de música sacra. Desarrolla tu talento musical
                                mientras contribuyes a la liturgia y celebraciones de nuestra comunidad.
                            </p>
                            <a href="#" class="service-btn">Más información</a>
                        </div>
                    </div>
                </div>

                <!-- Talleres para Universitarios -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card" id="talleres">
                        <div class="service-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-card-title">Talleres para Universitarios</h3>
                            <p class="service-card-text">
                                Espacios de reflexión, crecimiento personal y formación en valores para estudiantes universitarios.
                                Encuentra apoyo espiritual durante tu etapa académica.
                            </p>
                            <a href="#" class="service-btn">Más información</a>
                        </div>
                    </div>
                </div>

                <!-- Asociacionismo -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card" id="asociacionismo">
                        <div class="service-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-card-title">Asociacionismo</h3>
                            <p class="service-card-text">
                                Únete a nuestros grupos y asociaciones. Desarrolla liderazgo, participa en actividades
                                y construye relaciones significativas dentro de nuestra comunidad.
                            </p>
                            <a href="#" class="service-btn">Más información</a>
                        </div>
                    </div>
                </div>

                <!-- Próximamente -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-card-title">Próximamente</h3>
                            <p class="service-card-text">
                                Estamos trabajando en nuevos servicios y programas para nuestra comunidad.
                                ¡Mantente atento a nuestras novedades!
                            </p>
                            <a href="#" class="service-btn">Suscríbete</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Evento Cultural -->
    <section class="event-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="event-card">
                        <div class="event-image">
                            <img src="../assets/img/IMG3.1.jpg" alt="Evento cultural Mes de Don Bosco" class="img-fluid rounded">
                        </div>
                        <div class="event-content">
                            <h3>Mes de Don Bosco</h3>
                            <p>Una noche especial dedicada a la música sacra, con interpretaciones del coro parroquial y músicos invitados. Una experiencia espiritual a través de la belleza musical.</p>
                            <a href="#" class="service-btn">Ver más</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h2 class="mb-4">Nuestros Eventos Culturales</h2>
                    <p>Organizamos regularmente eventos culturales que reflejan la riqueza de nuestra tradición espiritual y comunitaria. Estos eventos son espacios de encuentro, celebración y aprendizaje para todas las edades.</p>
                    <p>Desde conciertos de música sacra hasta representaciones teatrales con temas espirituales, nuestras actividades culturales buscan enriquecer la vida de nuestra comunidad.</p>
                    <div class="mt-4">
                        <div class="d-flex mb-3">
                            <div class="me-3">
                                <i class="fas fa-calendar-alt fa-lg" style="color: var(--gold);"></i>
                            </div>
                            <div>
                                <h5>Próximo Evento</h5>
                                <p>Concierto de Música Sacra - 15 de Diciembre, 2025</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-map-marker-alt fa-lg" style="color: var(--gold);"></i>
                            </div>
                            <div>
                                <h5>Ubicación</h5>
                                <p>Universidad Salesiana de Bolvia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <h5>Oratorio y Liturgia</h5>
                    <p>Un espacio dedicado al crecimiento espiritual, la comunidad y el servicio. Únete a nosotros en este camino de fe y solidaridad.</p>
                    <div class="social-links mt-4">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5>Enlaces Rápidos</h5>
                    <ul>
                        <li><a href="#">Inicio</a></li>
                        <li><a href="#">Nuestro Equipo</a></li>
                        <li><a href="#">Galería</a></li>
                        <li><a href="#">Actividades</a></li>
                        <li><a href="#">Contacto</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5>Servicios</h5>
                    <ul>
                        <li><a href="#formacion">Formación Sacramental</a></li>
                        <li><a href="#voluntariado">Voluntariado Social</a></li>
                        <li><a href="#musical">Musical</a></li>
                        <li><a href="#talleres">Talleres Universitarios</a></li>
                        <li><a href="#asociacionismo">Asociacionismo</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Contacto</h5>
                    <ul>
                        <li><i class="fas fa-map-marker-alt me-2"></i> Dirección Ejemplo 123</li>
                        <li><i class="fas fa-phone me-2"></i> (123) 456-7890</li>
                        <li><i class="fas fa-envelope me-2"></i> info@oratorio.com</li>
                        <li><i class="fas fa-clock me-2"></i> Lun-Vie: 9:00 - 18:00</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Oratorio y Liturgia. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
        // Script para mejorar la interacción
        document.addEventListener('DOMContentLoaded', function() {
            // Suavizar el desplazamiento al hacer clic en los enlaces del menú
            document.querySelectorAll('.dropdown-item, .nav-link').forEach(item => {
                item.addEventListener('click', function(e) {
                    if (this.getAttribute('href') && this.getAttribute('href').startsWith('#')) {
                        e.preventDefault();
                        const targetId = this.getAttribute('href').substring(1);
                        const targetElement = document.getElementById(targetId);

                        if (targetElement) {
                            window.scrollTo({
                                top: targetElement.offsetTop - 100,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });

            // Efecto de aparición al hacer scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.service-card, .event-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
        });
    </script>
</body>

</html>