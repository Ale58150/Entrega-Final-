<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oratorio y Liturgia</title>
    <link rel="shortcut icon" href="../assets/img/logo.jpg">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-church me-2"></i>Oratorio y Liturgia
            </a>

            <!-- Botón menú responsive -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Enlaces -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#servicios">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../cliente/Nosotros.php">Acerca de nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../cliente/Contacto.php">Contacto</a>
                    </li>

                    <li class="nav-item d-lg-none mt-3">
                        <a class="btn d-flex flex-column align-items-center justify-content-center w-100 py-3 mb-2 rounded-3 shadow text-white bg-primary bg-gradient" href="../cliente/IniciarSesion.php">
                            <i class="bi bi-person-circle fs-2 mb-1"></i>
                            <span>Iniciar Sesión</span>
                        </a>
                    </li>

                    <li class="nav-item d-lg-none mb-3">
                        <a class="btn d-flex flex-column align-items-center justify-content-center w-100 py-3 rounded-3 shadow text-dark bg-warning bg-gradient" href="#">
                            <i class="bi bi-calendar-check fs-2 mb-1"></i>
                            <span>Registrar Participación</span>
                        </a>
                    </li>

                    <!-- Botones escritorio -->
                    <li class="nav-item d-none d-lg-block">
                        <a class="btn btn-light btn-sm mx-2" href="../cliente/IniciarSesion.php">
                            <i class="bi bi-person-circle me-1"></i>Iniciar Sesión
                        </a>
                    </li>
                    <li class="nav-item d-none d-lg-block">
                        <a class="btn btn-warning btn-sm text-dark" href="#">
                            <i class="bi bi-calendar-check me-1"></i>Registrar Participación
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Carrusel Mejorado -->
    <section id="inicio" class="mb-5">
        <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
            </div>

            <div class="carousel-inner rounded-bottom">
                <div class="carousel-item active" data-bs-interval="5000">
                    <img src="../assets/img/carousel/img5.1.jpg" class="d-block w-100" alt="Reunión Comunitaria" style="height: 70vh; object-fit: cover;">
                    <div class="d-flex align-items-center justify-content-center min-vh-50 bg-primary bg-opacity-10">
                        <div class="text-center p-4">
                            <h1 class="display-4 fw-bold text-primary mb-4">Bienvenidos a Nuestra Comunidad</h1>
                            <p class="lead mb-4">Un espacio para crecer en fe y espiritualidad</p>
                            <a href="#noticias" class="btn btn-primary btn-lg px-4">Descubre Nuestras Noticias</a>
                        </div>
                    </div>
                </div>

                <div class="carousel-item" data-bs-interval="5000">
                    <img src="../assets/img/carousel/img2.jpg" class="d-block w-100" alt="Reunión Comunitaria" style="height: 70vh; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-4">
                        <h3>Reunión Comunitaria</h3>
                        <p>Únete a nuestras reuniones comunitarias. Un espacio esencial para compartir, dialogar y colaborar en proyectos. Tu voz y participación son clave para el crecimiento y la unidad de nuestra comunidad.</p>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <img src="../assets/img/carousel/img1.jpg" class="d-block w-100" alt="Formación Sacramental" style="height: 70vh; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-4">
                        <h3>Formación Sacramental</h3>
                        <p>Profundiza en tu fe y participa en nuestras actividades de formación espiritual.</p>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <img src="../assets/img/carousel/img3.jpg" class="d-block w-100" alt="Evento Cultural" style="height: 70vh; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-4">
                        <h3>Evento Cultural</h3>
                        <p>Descubre la riqueza de nuestras tradiciones y participa en nuestras actividades culturales.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </section>

    <!-- Sección de Bienvenida -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold border-bottom border-primary pb-2 mb-4">Bienvenidos a nuestra comunidad</h2>
                    <p class="lead">En Oratorio y Liturgia, nos dedicamos a fortalecer la fe y la espiritualidad de nuestra comunidad a través de la oración, la liturgia y el servicio.</p>
                    <p>Nuestra misión es crear un espacio sagrado donde cada persona pueda experimentar el amor de Dios y crecer en su relación con Él. Ofrecemos diversas actividades, celebraciones y servicios para todas las edades.</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="#noticias" class="btn btn-primary">Nuestras Noticias</a>
                        <a href="../cliente/Contacto.php" class="btn btn-outline-primary">Contáctanos</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="../assets/img/img_comunidad.jpeg" alt="Comunidad de fe" class="img-fluid rounded shadow">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1544830287-45c4c0f5d4f8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Celebración" class="img-fluid rounded shadow mb-3">
                            <img src="https://images.unsplash.com/photo-1520106212299-d99c443e4568?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Oración" class="img-fluid rounded shadow">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tarjetas de Servicios -->
    <section id="noticias" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold border-bottom border-primary pb-2 mb-5">Nuestras Noticias</h2>
            <p class="text-center mb-5 lead">Ofrecemos una variedad de servicios espirituales para fortalecer tu fe y conexión con Dios.</p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow border-0">
                        <div class="position-relative overflow-hidden">
                            <img src="../assets/img/img_eucaristía.jpg" class="card-img-top" alt="Misas" style="height: 250px; object-fit: cover;">
                            <span class="position-absolute top-0 start-0 bg-primary text-white px-3 py-1 m-2 rounded">Nuevo</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Celebraciones Eucarísticas</h5>
                            <p class="card-text flex-grow-1">Participa en nuestras misas diarias y dominicales, así como en celebraciones especiales durante el año litúrgico.</p>
                            <div class="mt-auto">
                                <a href="#" class="btn btn-outline-primary">Ver horarios</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow border-0">
                        <div class="position-relative overflow-hidden">
                            <img src="../assets/img/Sacramentos.jpg" class="card-img-top" alt="Sacramentos" style="height: 250px; object-fit: cover;">
                            <span class="position-absolute top-0 start-0 bg-success text-white px-3 py-1 m-2 rounded">Destacado</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Sacramentos</h5>
                            <p class="card-text flex-grow-1">Celebramos todos los sacramentos: bautismo, primera comunión, confirmación, y matrimonio.</p>
                            <div class="mt-auto">
                                <a href="#" class="btn btn-outline-primary">Más información</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow border-0">
                        <img src="https://images.unsplash.com/photo-1520106212299-d99c443e4568?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" class="card-img-top" alt="Grupos de oración" style="height: 250px; object-fit: cover;">
                        <span class="position-absolute top-0 start-0 bg-secondary text-white px-3 py-1 m-2 rounded">Nuevo</span>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Grupos de Oración</h5>
                            <p class="card-text flex-grow-1">Únete a nuestros grupos de oración para compartir y crecer juntos en la fe a través de la oración comunitaria.</p>
                            <div class="mt-auto">
                                <a href="#" class="btn btn-outline-primary">Unirse</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonios -->
    <section id="testimonios" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold border-bottom border-primary pb-2 mb-5">Testimonios</h2>
            <p class="text-center mb-5 lead">Lo que dicen los miembros de nuestra comunidad sobre su experiencia.</p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="María González" class="rounded-circle border border-3 border-primary" width="80">
                            </div>
                            <h5 class="card-title">María González</h5>
                            <p class="text-muted mb-3">Miembro desde 2018</p>
                            <p class="card-text">"Encontré en esta comunidad un hogar espiritual donde puedo crecer en mi fe. Las celebraciones litúrgicas son especialmente significativas para mí y mi familia."</p>
                            <div class="mt-3 text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Carlos Rodríguez" class="rounded-circle border border-3 border-primary" width="80">
                            </div>
                            <h5 class="card-title">Carlos Rodríguez</h5>
                            <p class="text-muted mb-3">Miembro desde 2015</p>
                            <p class="card-text">"Los grupos de oración han transformado mi vida espiritual. La comunidad es acogedora y me ha ayudado a profundizar mi relación con Dios de manera significativa."</p>
                            <div class="mt-3 text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Ana Martínez" class="rounded-circle border border-3 border-primary" width="80">
                            </div>
                            <h5 class="card-title">Ana Martínez</h5>
                            <p class="text-muted mb-3">Miembro desde 2020</p>
                            <p class="card-text">"Las actividades para jóvenes han sido fundamentales para que mis hijos mantengan su fe. Estoy muy agradecida por el trabajo que hacen con las nuevas generaciones."</p>
                            <div class="mt-3 text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eventos Próximos -->
    <section id="eventos" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold border-bottom border-primary pb-2 mb-5">Próximos Eventos</h2>
            <p class="text-center mb-5 lead">No te pierdas nuestras próximas actividades y celebraciones especiales.</p>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Retiro Espiritual</h5>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="card-text"><i class="bi bi-calendar-event me-2"></i>15-17 de Noviembre, 2023</p>
                            <p class="card-text"><i class="bi bi-clock me-2"></i>Viernes 6:00 PM - Domingo 2:00 PM</p>
                            <p class="card-text"><i class="bi bi-geo-alt me-2"></i>Casa de Retiros San José</p>
                            <p class="card-text flex-grow-1">Un fin de semana dedicado a la reflexión, oración y renovación espiritual. Incluye charlas, momentos de silencio y celebración eucarística.</p>
                            <div class="mt-auto">
                                <div class="d-grid">
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#inscripcionModal" data-evento="Retiro Espiritual">Inscribirse</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Concierto de Música Sacra</h5>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="card-text"><i class="bi bi-calendar-event me-2"></i>25 de Noviembre, 2023</p>
                            <p class="card-text"><i class="bi bi-clock me-2"></i>7:00 PM - 9:00 PM</p>
                            <p class="card-text"><i class="bi bi-geo-alt me-2"></i>Iglesia Principal</p>
                            <p class="card-text flex-grow-1">Disfruta de un concierto especial con coros locales interpretando música sacra clásica y contemporánea. Entrada gratuita.</p>
                            <div class="mt-auto">
                                <div class="d-grid">
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#inscripcionModal" data-evento="Concierto de Música Sacra">Confirmar Asistencia</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">Taller de Liturgia</h5>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="card-text"><i class="bi bi-calendar-event me-2"></i>2 de Diciembre, 2023</p>
                            <p class="card-text"><i class="bi bi-clock me-2"></i>9:00 AM - 1:00 PM</p>
                            <p class="card-text"><i class="bi bi-geo-alt me-2"></i>Salón Parroquial</p>
                            <p class="card-text flex-grow-1">Taller formativo para ministros de liturgia, lectores y todos aquellos interesados en profundizar en el significado de la liturgia.</p>
                            <div class="mt-auto">
                                <div class="d-grid">
                                    <button class="btn btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#inscripcionModal" data-evento="Taller de Liturgia">Inscribirse</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Actividades Regulares -->
    <section id="actividades" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold border-bottom border-primary pb-2 mb-5">Actividades Regulares</h2>
            <p class="text-center mb-5 lead">Participa en nuestras actividades semanales diseñadas para todas las edades.</p>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0">Misa Dominical</h5>
                                <span class="badge bg-primary">Todos los Domingos</span>
                            </div>
                            <p class="card-text"><i class="bi bi-clock me-2"></i>8:00 AM, 10:00 AM, 12:00 PM</p>
                            <p class="card-text">Celebración eucarística para toda la comunidad. Incluye música en vivo y homilía especial para niños en el horario de las 10:00 AM.</p>
                            <div class="progress mt-3" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: 85%;" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted">85% de capacidad regular</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0">Grupo de Jóvenes</h5>
                                <span class="badge bg-success">Todos los Viernes</span>
                            </div>
                            <p class="card-text"><i class="bi bi-clock me-2"></i>7:00 PM - 9:00 PM</p>
                            <p class="card-text">Encuentros para jóvenes de 15 a 25 años con dinámicas, charlas, oración y actividades sociales.</p>
                            <div class="progress mt-3" style="height: 8px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 65%;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted">65% de capacidad regular</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0">Catequesis Familiar</h5>
                                <span class="badge bg-info">Todos los Sábados</span>
                            </div>
                            <p class="card-text"><i class="bi bi-clock me-2"></i>10:00 AM - 12:00 PM</p>
                            <p class="card-text">Formación en la fe para niños y sus familias, preparación para los sacramentos.</p>
                            <div class="progress mt-3" style="height: 8px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 90%;" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted">90% de capacidad regular</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0">Adoración Eucarística</h5>
                                <span class="badge bg-purple">Primer Viernes de mes</span>
                            </div>
                            <p class="card-text"><i class="bi bi-clock me-2"></i>7:00 PM - 8:00 PM</p>
                            <p class="card-text">Momento de oración silenciosa ante el Santísimo Sacramento.</p>
                            <div class="progress mt-3" style="height: 8px;">
                                <div class="progress-bar" style="background-color: #6f42c1; width: 75%;" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted">75% de capacidad regular</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulario de Inscripción -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="text-center fw-bold border-bottom border-primary pb-2 mb-5">Inscripción a Actividades</h2>
                    <p class="text-center mb-5 lead">Completa este formulario para inscribirte en nuestras actividades y eventos.</p>

                    <form id="formInscripcion" class="bg-light p-4 rounded shadow-sm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre completo *</label>
                                <input type="text" class="form-control" id="nombre" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Correo electrónico *</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono">
                            </div>
                            <div class="col-md-6">
                                <label for="actividad" class="form-label">Actividad/Evento de interés *</label>
                                <select class="form-select" id="actividad" required>
                                    <option value="" selected disabled>Selecciona una opción</option>
                                    <option value="retiro">Retiro Espiritual (15-17 Nov)</option>
                                    <option value="concierto">Concierto de Música Sacra (25 Nov)</option>
                                    <option value="taller">Taller de Liturgia (2 Dic)</option>
                                    <option value="jovenes">Grupo de Jóvenes (Viernes)</option>
                                    <option value="catequesis">Catequesis Familiar (Sábados)</option>
                                    <option value="adoracion">Adoración Eucarística</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="mensaje" class="form-label">Mensaje adicional (opcional)</label>
                                <textarea class="form-control" id="mensaje" rows="4"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="newsletter">
                                    <label class="form-check-label" for="newsletter">
                                        Deseo recibir información sobre futuros eventos y actividades
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 py-2">Enviar Inscripción</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="py-5 bg-primary text-white">
        <div class="container">
            <h2 class="text-center fw-bold border-bottom border-white pb-2 mb-5">Contáctanos</h2>
            <p class="text-center mb-5 lead">Estamos aquí para responder tus preguntas y ayudarte en tu camino espiritual.</p>

            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="p-4 bg-primary bg-opacity-25 rounded-3 h-100">
                        <i class="bi bi-geo-alt fs-1 mb-3"></i>
                        <h5>Dirección</h5>
                        <p>Calle Principal #123<br>Ciudad, Estado 12345</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4 bg-primary bg-opacity-25 rounded-3 h-100">
                        <i class="bi bi-telephone fs-1 mb-3"></i>
                        <h5>Teléfono</h5>
                        <p>+1 (555) 123-4567<br>Lunes a Viernes: 9AM - 5PM</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4 bg-primary bg-opacity-25 rounded-3 h-100">
                        <i class="bi bi-envelope fs-1 mb-3"></i>
                        <h5>Correo Electrónico</h5>
                        <p>info@oratorioliturgia.org<br>contacto@oratorioliturgia.org</p>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="bg-white text-dark rounded-3 p-4 shadow">
                        <h4 class="text-center mb-4">Envíanos un mensaje</h4>
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Tu nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" class="form-control" placeholder="Tu correo electrónico" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control" placeholder="Asunto">
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control" rows="4" placeholder="Tu mensaje" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-2">Enviar Mensaje</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark py-5 text-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="mb-4"><i class="bi bi-church me-2"></i>Oratorio y Liturgia</h4>
                    <p>Una comunidad dedicada a fortalecer la fe a través de la oración, la liturgia y el servicio comunitario.</p>
                    <div class="d-flex mt-4">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-4"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-youtube fs-4"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5 class="mb-4">Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#inicio" class="text-white text-decoration-none">Inicio</a></li>
                        <li class="mb-2"><a href="#servicios" class="text-white text-decoration-none">Servicios</a></li>
                        <li class="mb-2"><a href="#eventos" class="text-white text-decoration-none">Eventos</a></li>
                        <li class="mb-2"><a href="#actividades" class="text-white text-decoration-none">Actividades</a></li>
                        <li><a href="#contacto" class="text-white text-decoration-none">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="mb-4">Horarios</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">Misas Dominicales: 8AM, 10AM, 12PM</li>
                        <li class="mb-2">Misas Diarias: 7AM, 6PM</li>
                        <li class="mb-2">Confesiones: Sábados 4-5PM</li>
                        <li>Oficina: Lunes-Viernes 9AM-5PM</li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="mb-4">Boletín Informativo</h5>
                    <p>Suscríbete para recibir noticias y actualizaciones.</p>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Tu correo electrónico">
                            <button class="btn btn-warning" type="button">Suscribir</button>
                        </div>
                    </form>
                </div>
            </div>
            <hr class="my-5">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2025 Oratorio y Liturgia. Todos los derechos reservados.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-white text-decoration-none me-3">Política de Privacidad</a>
                    <a href="#" class="text-white text-decoration-none">Términos de Uso</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modal para inscripción rápida -->
    <div class="modal fade" id="inscripcionModal" tabindex="-1" aria-labelledby="inscripcionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="inscripcionModalLabel">Inscripción a Evento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="modalEventoDesc">¿Deseas inscribirte en este evento?</p>
                    <form>
                        <div class="mb-3">
                            <label for="modalNombre" class="form-label">Nombre completo</label>
                            <input type="text" class="form-control" id="modalNombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="modalEmail" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="modalEmail" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Confirmar Inscripción</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script para manejar el modal de inscripción rápida
        const inscripcionModal = document.getElementById('inscripcionModal');
        inscripcionModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const evento = button.getAttribute('data-evento');
            const modalTitle = inscripcionModal.querySelector('.modal-title');
            const modalEventoDesc = inscripcionModal.querySelector('#modalEventoDesc');

            modalTitle.textContent = 'Inscripción: ' + evento;
            modalEventoDesc.textContent = '¿Deseas inscribirte en ' + evento + '?';
        });

        // Manejo del formulario de inscripción
        document.getElementById('formInscripcion').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('¡Gracias por tu inscripción! Te contactaremos pronto con más información.');
            this.reset();
        });

        // Animación para las cards al hacer scroll
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1
            });

            cards.forEach(card => {
                observer.observe(card);
            });
        });
    </script>
    <!--Chatbot-->
    <script>
        (function() {
            if (!window.chatbase || window.chatbase("getState") !== "initialized") {
                window.chatbase = (...arguments) => {
                    if (!window.chatbase.q) {
                        window.chatbase.q = []
                    }
                    window.chatbase.q.push(arguments)
                };
                window.chatbase = new Proxy(window.chatbase, {
                    get(target, prop) {
                        if (prop === "q") {
                            return target.q
                        }
                        return (...args) => target(prop, ...args)
                    }
                })
            }
            const onLoad = function() {
                const script = document.createElement("script");
                script.src = "https://www.chatbase.co/embed.min.js";
                script.id = "0MJJ4vCJqVVjsqSb4KmAi";
                script.domain = "www.chatbase.co";
                document.body.appendChild(script)
            };
            if (document.readyState === "complete") {
                onLoad()
            } else {
                window.addEventListener("load", onLoad)
            }
        })();

        const crypto = require('crypto');
        const secret = 'y37cqdomdrgvbliyfnjgbq83ukgtsw3d'; // Your verification secret key
        const userId = current_user.id // A string UUID to identify your user

        const hash = crypto.createHmac('sha256', secret).update(userId).digest('hex');
    </script>
</body>

</html>