<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$titulo_pagina = 'Explorar - Administrador de Voleibol';
include __DIR__ . '/includes/header.php';
?>

<!-- Cargar estilos de itzi (se cargan dentro del body; es aceptable y mantiene rutas relativas en /itzi/) -->
<link rel="stylesheet" href="/itzi/estilos.css">

<div id="itzi-app">
    <!-- Título principal -->
    <h2 class="encabezado-central">¿Qué te gustaría explorar?</h2>

    <!-- Tarjetas interactivas -->
    <div class="contenedor-tarjetas">
        <div class="tarjeta" onclick="mostrarInfo('info1')">
            <img src="/itzi/img/elem/1.png" alt="Reglas y Normas">
        </div>
        <div class="tarjeta" onclick="mostrarInfo('info2')">
            <img src="/itzi/img/elem/2.png" alt="Técnicas de Juego">
        </div>
        <div class="tarjeta" onclick="mostrarInfo('info3')">
            <img src="/itzi/img/elem/3.png" alt="Tácticas de Equipo">
        </div>
        <div class="tarjeta" onclick="mostrarInfo('info4')">
            <img src="/itzi/img/elem/4.png" alt="Posiciones y Roles">
        </div>
        <div class="tarjeta" onclick="mostrarInfo('info5')">
            <img src="/itzi/img/elem/5.png" alt="Vestuario">
        </div>
    </div>

    <!-- Modal emergente -->
    <div id="modal" class="modal">
        <div class="modal-contenido">
            <span class="cerrar" onclick="cerrarModal()">&times;</span>
            <h2 id="modal-titulo"></h2>
            <img id="modal-imagen" src="" alt="Imagen relacionada" class="modal-img">
            <p id="modal-texto"></p>
        </div>
    </div>


    <!--Dato curioso -->
    <section class="bloque-curioso">
        <div class="texto">
            <h2>Sabías que el voleibol surgió como una propuesta innovadora para el juego en equipo...
            </h2>
            <p>
                El voleibol fue creado en 1895 por William G. Morgan como una alternativa menos física al baloncesto.
                En sus inicios se llamaba <strong>“Mintonette”</strong>.
            </p>
            <a href="https://www.olympics.com/es/noticias/historia-del-voleibol-deporte" target="_blank">Leer más sobre
                el voleibol →</a>
        </div>
        <div class="imagenes">
            <img src="/itzi/img/foto/historia.png" alt="Partido de voleibol">
            <img src="/itzi/img/foto/historia1.png" alt="William G. Morgan">
            <img src="/itzi/img/foto/historia2.png" alt="Red de voleibol">
            <img src="/itzi/img/foto/historia3.png" alt="Balón de voleibol">
        </div>
    </section>

    <section class="bloque-curioso">
        <div class="texto">
            <h2>En el voleibol, cada punto cuenta y cada salto te acerca a la victoria
            </h2>
            <p>
                El voleibol es uno de los pocos deportes en los que los equipos pueden anotar puntos sin tener la
                posesión del saque, gracias al sistema de rally point, introducido oficialmente en el año 1999 para
                hacer los partidos más rápidos y emocionantes.
            </p>
            <a href="https://es.wikipedia.org/wiki/Voleibol" target="_blank">Leer más sobre el voleibol →</a>
        </div>
        <br>
        <div class="imagenes">
            <img src="/itzi/img/foto/2.jpg" alt="Partido de voleibol">
            <img src="/itzi/img/foto/3.jpg" alt="Partido de voleibol">
        </div>
    </section>
    <br>
    <!-- Scripts adicionales (Three.js) que usaba itzi -->
    <script src="https://cdn.jsdelivr.net/npm/three@0.150.1/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.150.1/examples/js/loaders/GLTFLoader.js"></script>

    <section class="barra-juego">
        <h2>¡Intenta jugar!</h2>
        <p>Apunta con precisión, lanza la pelota y suma puntos. ¿Cuántos puedes lograr?</p>
    </section>

    <section id="cancha">
        <div id="pelota"></div>

    </section>

    <button id="lanzar">Lanzar</button>


    <!--
        SECCIÓN: Trivia interactiva
        - Cada pregunta es una lista (<ul>) con <li> clicables.
        - La función `verificarRespuesta(li, esCorrecta)` maneja la lógica:
            * marca la pregunta como respondida
            * muestra retroalimentación en el <p> siguiente a la lista
            * si es correcta, dispara confeti usando canvas-confetti
        Nota: se evitaron IDs duplicados y se usan <p class="resultado-trivia"> para cada pregunta.
    -->
    <section class="trivia">
        <h3> ¿Cuántos jugadores debe tener un equipo de voleibol?</h3>
        <ul>
            <li onclick="verificarRespuesta(this, false)">4</li>
            <li onclick="verificarRespuesta(this, true)">6</li>
            <li onclick="verificarRespuesta(this, false)">12</li>
        </ul>
        <p class="resultado-trivia"></p>

        <h3> ¿Cómo se llamo inicialmente el voleibol?</h3>
        <ul>
            <li onclick="verificarRespuesta(this, true)">Mintonette</li>
            <li onclick="verificarRespuesta(this, false)">Handball</li>
            <li onclick="verificarRespuesta(this, false)">Softball</li>
        </ul>
        <p class="resultado-trivia"></p>

    </section>



    <section class="galeria-horizontal">
        <h2>Galería de la Liga</h2>
        <div class="contenedor-imagenes">
            <img src="/itzi/img/not/liga.png" alt="Imagen 1">
            <img src="/itzi/img/not/liga1.png" alt="Imagen 2">
            <img src="/itzi/img/not/liga2.png" alt="Imagen 3">
            <img src="/itzi/img/not/liga3.png" alt="Imagen 4">
            <img src="/itzi/img/not/liga4.png" alt="Imagen 5">
            <img src="/itzi/img/not/liga5.png" alt="Imagen 6">
            <img src="/itzi/img/not/liga6.png" alt="Imagen 7">
        </div>


    </section>

    <section class="presentacion-liga">
        <img src="/itzi/img/not/liga.png" alt="Foto de la liga de voleibol">
        <div class="texto-liga">
            <h1>Liga Social Recreativa de Voleibol de Actopan, Hidalgo</h1>
            <h2>Equipo representativo del municipio</h2>
            <p>Descubre los equipos, jugadores y momentos más emocionantes del voleibol competitivo.</p>
        </div>
    </section>



    <!-- Incluir script de itzi (colocado aquí para ejecutarse después del HTML) -->
    <script src="/itzi/script.js"></script>

</div> <!-- #itzi-app -->

<?php include __DIR__ . '/includes/footer.php'; ?>