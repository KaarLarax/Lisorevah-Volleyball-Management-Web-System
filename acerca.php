<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$titulo_pagina = 'Acerca de LISOREVAH - Liga de Voleibol';
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <!-- Encabezado -->
    <div class="text-center mb-5">
        <img src="/src/img/logos/logo lisorevah 2.1.png" alt="LISOREVAH Logo" class="img-fluid mb-3" style="max-height: 120px;">
        <h1 class="display-4 fw-bold mb-3">Acerca de LISOREVAH</h1>
        <p class="lead text-muted">Liga Social Recreativa de Voleibol de Actopan Hidalgo</p>
    </div>

    <!-- ¿Qué es LISOREVAH? -->
    <section class="mb-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <h2 class="text-primary mb-4">
                    <i class="bi bi-patch-question-fill"></i> ¿Qué es LISOREVAH?
                </h2>
                <p class="lead mb-4">
                    LISOREVAH es la <strong>Liga Social Recreativa de Voleibol de Actopan Hidalgo</strong>,
                    una organización deportiva dedicada a promover el voleibol como un espacio de convivencia,
                    desarrollo deportivo y fortalecimiento comunitario en la región.
                </p>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <div>
                                <h5>Inclusión y Diversidad</h5>
                                <p class="text-muted">
                                    Contamos con torneos femeniles, varoniles, mixtos y relámpago para que
                                    todos puedan participar sin importar edad o nivel.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <div>
                                <h5>Profesionalismo</h5>
                                <p class="text-muted">
                                    Árbitros certificados, infraestructura adecuada y organización
                                    seria que garantiza competencias justas y seguras.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <div>
                                <h5>Comunidad</h5>
                                <p class="text-muted">
                                    Más que una liga deportiva, somos una familia que comparte
                                    la pasión por el voleibol y los valores del deporte.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <div>
                                <h5>Desarrollo</h5>
                                <p class="text-muted">
                                    Fomentamos el crecimiento deportivo de jugadores, árbitros
                                    y entrenadores a través de capacitaciones y competencias.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fundador -->
    <section class="mb-5">
        <h2 class="text-primary mb-4 text-center">
            <i class="bi bi-person-badge-fill"></i> Nuestro Fundador
        </h2>
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="/src/img/welcome-lara.jpg" class="img-fluid h-100 object-fit-cover" alt="Juan Carlos Lara Herrera">
                </div>
                <div class="col-md-7">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-3">Juan Carlos Lara Herrera</h3>

                        <div class="mb-4">
                            <span class="badge bg-primary me-2 mb-2">
                                <i class="bi bi-star-fill"></i> Fundador de LISOREVAH
                            </span>
                            <span class="badge bg-success me-2 mb-2">
                                <i class="bi bi-trophy-fill"></i> Árbitro Nacional
                            </span>
                            <span class="badge bg-info me-2 mb-2">
                                <i class="bi bi-people-fill"></i> Jugador Activo
                            </span>
                            <span class="badge bg-warning text-dark mb-2">
                                <i class="bi bi-award-fill"></i> Promotor Deportivo
                            </span>
                        </div>

                        <p class="lead mb-3">
                            Apasionado del voleibol desde edad temprana, Juan Carlos Lara Herrera ha dedicado
                            su vida a promover este deporte en la región de Actopan, Hidalgo.
                        </p>

                        <h5 class="text-primary mt-4 mb-3">Trayectoria</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-check2-circle text-success me-2"></i>
                                <strong>Árbitro Nacional Certificado</strong> - Con amplia experiencia
                                arbitrando competencias estatales y nacionales
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check2-circle text-success me-2"></i>
                                <strong>Fundador de LISOREVAH</strong> - Creador de la liga que ha unido
                                a cientos de deportistas en Actopan
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check2-circle text-success me-2"></i>
                                <strong>Jugador de Voleibol</strong> - Participante activo en torneos locales
                                y regionales
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check2-circle text-success me-2"></i>
                                <strong>Promotor del Deporte</strong> - Organizador de clínicas, talleres
                                y eventos deportivos comunitarios
                            </li>
                        </ul>

                        <blockquote class="blockquote border-start border-primary border-4 ps-3 mt-4">
                            <p class="mb-2 fst-italic">
                                "El voleibol no es solo un deporte, es una forma de vida que nos une como comunidad.
                                En LISOREVAH creamos un espacio donde la pasión, el respeto y la convivencia deportiva
                                se encuentran para formar lazos que van más allá de la cancha."
                            </p>
                            <footer class="blockquote-footer mt-2">Juan Carlos Lara Herrera</footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Historia y Trayectoria de la Liga -->
    <section class="mb-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <h2 class="text-primary mb-4">
                    <i class="bi bi-clock-history"></i> Historia de LISOREVAH
                </h2>

                <div class="timeline">
                    <div class="mb-4 pb-4 border-bottom">
                        <h5 class="text-primary">
                            <i class="bi bi-calendar-event"></i> Los Inicios
                        </h5>
                        <p>
                            LISOREVAH nace del sueño de crear un espacio deportivo inclusivo en Actopan, Hidalgo.
                            Con la visión de Juan Carlos Lara Herrera, se estableció una liga que priorizara
                            no solo la competencia, sino también la convivencia social y el desarrollo comunitario.
                        </p>
                    </div>

                    <div class="mb-4 pb-4 border-bottom">
                        <h5 class="text-primary">
                            <i class="bi bi-calendar-event"></i> Primeros Torneos
                        </h5>
                        <p>
                            Los primeros torneos reunieron a equipos locales con gran entusiasmo. La respuesta
                            de la comunidad fue extraordinaria, demostrando que había una necesidad real de
                            espacios deportivos organizados y profesionales en la región.
                        </p>
                    </div>

                    <div class="mb-4 pb-4 border-bottom">
                        <h5 class="text-primary">
                            <i class="bi bi-calendar-event"></i> Crecimiento y Consolidación
                        </h5>
                        <p>
                            Con el paso del tiempo, LISOREVAH ha crecido significativamente, incorporando
                            diferentes categorías de torneos (femenil, varonil, mixto familiar, mixto libre
                            y relámpago) para dar cabida a todos los sectores de la comunidad.
                        </p>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary">
                            <i class="bi bi-calendar-event"></i> Presente y Futuro
                        </h5>
                        <p>
                            Hoy, LISOREVAH es reconocida como una de las ligas más organizadas y profesionales
                            de la región. Con árbitros certificados, un sistema de gestión moderno y una
                            comunidad vibrante, continuamos trabajando para llevar el voleibol a más personas
                            y crear oportunidades de desarrollo deportivo para todos.
                        </p>
                    </div>
                </div>

                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Nuestra Misión:</strong> Promover el voleibol como herramienta de desarrollo social,
                    ofreciendo espacios de competencia sana, convivencia familiar y crecimiento deportivo
                    para toda la comunidad de Actopan, Hidalgo.
                </div>
            </div>
        </div>
    </section>

    <!-- Logros y Estadísticas -->
    <section class="mb-5">
        <h2 class="text-primary mb-4 text-center">
            <i class="bi bi-trophy-fill"></i> Logros y Estadísticas
        </h2>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card text-center shadow-sm h-100 border-0 bg-primary text-white">
                    <div class="card-body">
                        <i class="bi bi-people-fill display-4 mb-3"></i>
                        <h3 class="display-5 fw-bold">100+</h3>
                        <p class="mb-0">Equipos Participantes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card text-center shadow-sm h-100 border-0 bg-success text-white">
                    <div class="card-body">
                        <i class="bi bi-trophy display-4 mb-3"></i>
                        <h3 class="display-5 fw-bold">50+</h3>
                        <p class="mb-0">Torneos Realizados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card text-center shadow-sm h-100 border-0 bg-info text-white">
                    <div class="card-body">
                        <i class="bi bi-person-badge display-4 mb-3"></i>
                        <h3 class="display-5 fw-bold">500+</h3>
                        <p class="mb-0">Jugadores Registrados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card text-center shadow-sm h-100 border-0 bg-warning text-dark">
                    <div class="card-body">
                        <i class="bi bi-star-fill display-4 mb-3"></i>
                        <h3 class="display-5 fw-bold">10+</h3>
                        <p class="mb-0">Años de Historia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Valores -->
    <section class="mb-5">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body p-5">
                <h2 class="text-primary mb-4 text-center">
                    <i class="bi bi-heart-fill"></i> Nuestros Valores
                </h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-people-fill fs-2"></i>
                            </div>
                            <h5>Respeto</h5>
                            <p class="text-muted">
                                Fomentamos el respeto mutuo entre jugadores, árbitros y aficionados,
                                creando un ambiente de juego limpio y fair play.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-trophy-fill fs-2"></i>
                            </div>
                            <h5>Excelencia</h5>
                            <p class="text-muted">
                                Buscamos la mejora continua en todos los aspectos: organización,
                                arbitraje, instalaciones y desarrollo deportivo.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-heart-fill fs-2"></i>
                            </div>
                            <h5>Comunidad</h5>
                            <p class="text-muted">
                                Construimos lazos fuertes entre participantes, promoviendo la
                                convivencia familiar y el sentido de pertenencia.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-door-open-fill fs-2"></i>
                            </div>
                            <h5>Inclusión</h5>
                            <p class="text-muted">
                                Abrimos las puertas a todos sin importar edad, género o nivel,
                                porque el voleibol es para todos.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-shield-check fs-2"></i>
                            </div>
                            <h5>Transparencia</h5>
                            <p class="text-muted">
                                Operamos con honestidad y claridad en todas nuestras actividades
                                y decisiones administrativas.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-purple text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-graph-up-arrow fs-2"></i>
                            </div>
                            <h5>Pasión</h5>
                            <p class="text-muted">
                                Amamos el voleibol y trabajamos con entusiasmo para compartir
                                esta pasión con toda la comunidad.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Llamada a la Acción -->
    <section class="text-center mb-5">
        <div class="card shadow-sm border-0 bg-primary text-white">
            <div class="card-body p-5">
                <h3 class="mb-3">
                    <i class="bi bi-megaphone-fill"></i> ¡Únete a LISOREVAH!
                </h3>
                <p class="lead mb-4">
                    Forma parte de nuestra comunidad deportiva. Participa en nuestros torneos,
                    síguenos en redes sociales y vive la experiencia del voleibol en Actopan.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="/index.php" class="btn btn-light btn-lg">
                        <i class="bi bi-house-door-fill"></i> Ver Partidos
                    </a>
                    <a href="/galeria.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-images"></i> Galería
                    </a>
                    <a href="https://www.instagram.com/lisorevah/" target="_blank" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-instagram"></i> Síguenos
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.bg-purple {
    background-color: #6f42c1;
}
.object-fit-cover {
    object-fit: cover;
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
