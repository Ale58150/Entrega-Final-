<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oratorio - Universidad Salesiana de Bolivia</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --salesiana-blue: #0d6efd;
            --salesiana-gold: #ffc107;
        }
        
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1515168833906-d2a3b82b3026?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        
        .section-title {
            border-bottom: 3px solid var(--salesiana-blue);
            padding-bottom: 10px;
            margin-bottom: 30px;
            display: inline-block;
        }
        
        .oratorio-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .oratorio-card:hover {
            transform: translateY(-5px);
        }
        
        .oratorio-img {
            height: 200px;
            object-fit: cover;
        }
        
        .map-container {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .schedule-item {
            border-left: 4px solid var(--salesiana-blue);
            padding-left: 15px;
            margin-bottom: 20px;
        }
        
        .btn-salesiana {
            background-color: var(--salesiana-blue);
            color: white;
        }
        
        .btn-salesiana:hover {
            background-color: #0b5ed7;
            color: white;
        }
        
        .navbar-brand {
            font-weight: bold;
        }
        
        footer {
            background-color: #343a40;
            color: white;
        }
        
        .bg-light-blue {
            background-color: #e9f2ff;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-house-heart"></i> Oratorio Salesiano
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#actividades">Actividades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#horarios">Horarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#ubicacion">Ubicación</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">Oratorio Salesiano</h1>
            <p class="lead">Un espacio de encuentro, formación y espiritualidad en la Universidad Salesiana de Bolivia</p>
            <a href="#actividades" class="btn btn-salesiana btn-lg mt-3">Conoce nuestras actividades</a>
        </div>
    </section>

    <!-- Actividades Section -->
    <section id="actividades" class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Nuestras Actividades</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card oratorio-card h-100">
                        <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" class="card-img-top oratorio-img" alt="Celebraciones Eucarísticas">
                        <div class="card-body">
                            <h5 class="card-title">Celebraciones Eucarísticas</h5>
                            <p class="card-text">Participa en nuestras misas y celebraciones especiales a lo largo del año académico.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card oratorio-card h-100">
                        <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" class="card-img-top oratorio-img" alt="Grupos Juveniles">
                        <div class="card-body">
                            <h5 class="card-title">Grupos Juveniles</h5>
                            <p class="card-text">Forma parte de nuestros grupos de jóvenes para compartir, crecer y servir juntos.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card oratorio-card h-100">
                        <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" class="card-img-top oratorio-img" alt="Retiros Espirituales">
                        <div class="card-body">
                            <h5 class="card-title">Retiros Espirituales</h5>
                            <p class="card-text">Vive experiencias de profundización espiritual en nuestros retiros mensuales.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Horarios Section -->
    <section id="horarios" class="py-5 bg-light-blue">
        <div class="container">
            <h2 class="text-center section-title">Horarios de Actividades</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="schedule-item">
                        <h5><i class="bi bi-sun text-warning"></i> Misas Dominicales</h5>
                        <p>Domingos - 10:00 AM y 12:00 PM</p>
                    </div>
                    <div class="schedule-item">
                        <h5><i class="bi bi-people text-primary"></i> Grupo Juvenil Universitario</h5>
                        <p>Martes - 5:00 PM a 7:00 PM</p>
                    </div>
                    <div class="schedule-item">
                        <h5><i class="bi bi-book text-success"></i> Catequesis para Adultos</h5>
                        <p>Miércoles - 6:00 PM a 8:00 PM</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="schedule-item">
                        <h5><i class="bi bi-moon-stars text-info"></i> Adoración Eucarística</h5>
                        <p>Jueves - 7:00 PM a 8:00 PM</p>
                    </div>
                    <div class="schedule-item">
                        <h5><i class="bi bi-music-note-beamed text-danger"></i> Coro del Oratorio</h5>
                        <p>Viernes - 4:00 PM a 6:00 PM</p>
                    </div>
                    <div class="schedule-item">
                        <h5><i class="bi bi-heart text-danger"></i> Confesiones</h5>
                        <p>Sábados - 3:00 PM a 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ubicación Section -->
    <section id="ubicacion" class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Nuestra Ubicación</h2>
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3636.6419600359477!2d-68.15194522508669!3d-16.478240884262092!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915edffbe7677a7d%3A0xce3ee13e9e12ee12!2sUniversidad%20Salesiana%20de%20Bolivia!5e1!3m2!1ses-419!2sbo!4v1758774140220!5m2!1ses-419!2sbo" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card oratorio-card">
                        <div class="card-body">
                            <h4 class="card-title">Oratorio Salesiano</h4>
                            <p class="card-text">
                                Ubicado dentro del campus de la Universidad Salesiana de Bolivia, 
                                el Oratorio es un espacio dedicado a la formación espiritual de 
                                estudiantes, docentes y personal administrativo.
                            </p>
                            <p class="card-text">
                                <i class="bi bi-geo-alt-fill text-primary"></i> Av. Chacaltaya Nro.1258, Zona Achachicala.<br>
                                La Paz, Bolivia
                            </p>
                            <p class="card-text">
                                <i class="bi bi-telephone-fill text-primary"></i> +591 2 2773111 (Ext. 245)
                            </p>
                            <p class="card-text">
                                <i class="bi bi-envelope-fill text-primary"></i> oratorio@salesiana.edu.bo
                            </p>
                            <h5>Horarios de atención del Oratorio:</h5>
                            <ul>
                                <li>Lunes a Viernes: 8:00 - 20:00</li>
                                <li>Sábados: 8:00 - 18:00</li>
                                <li>Domingos: 8:00 - 13:00</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto Section -->
    <section id="contacto" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center section-title">Contáctanos</h2>
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <form>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" required>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido" class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="apellido" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="asunto" class="form-label">Asunto</label>
                            <select class="form-select" id="asunto" required>
                                <option value="" selected disabled>Selecciona un asunto</option>
                                <option value="informacion">Información sobre actividades</option>
                                <option value="grupos">Inscripción a grupos</option>
                                <option value="sacramentos">Información sobre sacramentos</option>
                                <option value="voluntariado">Voluntariado</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="mensaje" class="form-label">Mensaje</label>
                            <textarea class="form-control" id="mensaje" rows="5" required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-salesiana btn-lg">Enviar Mensaje</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>Oratorio Salesiano</h5>
                    <p>Universidad Salesiana de Bolivia</p>
                    <p>Un espacio de encuentro con Dios y la comunidad universitaria.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Enlaces rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="#inicio" class="text-light">Inicio</a></li>
                        <li><a href="#actividades" class="text-light">Actividades</a></li>
                        <li><a href="#horarios" class="text-light">Horarios</a></li>
                        <li><a href="#ubicacion" class="text-light">Ubicación</a></li>
                        <li><a href="#contacto" class="text-light">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Síguenos</h5>
                    <div class="d-flex">
                        <a href="#" class="text-light me-3"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-youtube fs-4"></i></a>
                    </div>
                    <h5 class="mt-3">Universidad Salesiana</h5>
                    <a href="https://www.salesiana.edu.bo" class="text-light" target="_blank">www.salesiana.edu.bo</a>
                </div>
            </div>
            <hr class="my-4">
            <p class="text-center mb-0">&copy; 2025 Oratorio Salesiano - Universidad Salesiana de Bolivia. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>