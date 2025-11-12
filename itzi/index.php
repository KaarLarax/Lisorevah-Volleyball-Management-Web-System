<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administrador Deportivo de Voleibol</title>
  <link rel="stylesheet" href="estilos.css">
  <link rel="icon" href="img/icon/icon.png" type="image/png">
</head>
<body>

  <!-- Barra superior -->
  <header>
    <nav class="navbar">
      <!-- Logo y nombre -->
      <div class="logo">
        <img src="img/logo/logo.png" alt="Logo">
        <span>Administrador Deportivo de Voleibol</span>
      </div>
      <!-- Subpáginas -->
      <ul class="nav-list">
        <li><a href="index.php">Página principal</a></li>
        <li><a href="explorar.html">Explorar</a></li>
      </ul>
    </nav>
  </header>

  <!-- Título principal -->
  <h2 class="encabezado-central">¿Qué te gustaría explorar?</h2>

  <!-- Tarjetas interactivas -->
  <div class="contenedor-tarjetas">
    <div class="tarjeta" onclick="mostrarInfo('info1')">
      <img src="img/elem/1.png" alt="Reglas y Normas">
    </div>
    <div class="tarjeta" onclick="mostrarInfo('info2')">
      <img src="img/elem/2.png" alt="Técnicas de Juego">
    </div>
    <div class="tarjeta" onclick="mostrarInfo('info3')">
      <img src="img/elem/3.png" alt="Tácticas de Equipo">
    </div>
    <div class="tarjeta" onclick="mostrarInfo('info4')">
      <img src="img/elem/4.png" alt="Posiciones y Roles">
    </div>
    <div class="tarjeta" onclick="mostrarInfo('info5')">
      <img src="img/elem/5.png" alt="Vestuario">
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
    <a href="https://www.olympics.com/es/noticias/historia-del-voleibol-deporte" target="_blank">Leer más sobre el voleibol →</a>
  </div>
  <div class="imagenes">
    <img src="img/foto/historia.png" alt="Partido de voleibol">
    <img src="img/foto/historia1.png" alt="William G. Morgan">
    <img src="img/foto/historia2.png" alt="Red de voleibol">
    <img src="img/foto/historia3.png" alt="Balón de voleibol">
  </div>
</section>

<section class="bloque-curioso">
  <div class="texto">
    <h2>En el voleibol, cada punto cuenta y cada salto te acerca a la victoria
    </h2>
    <p>
      El voleibol es uno de los pocos deportes en los que los equipos pueden anotar puntos sin tener la posesión del saque, gracias al sistema de rally point, introducido oficialmente en el año 1999 para hacer los partidos más rápidos y emocionantes.
    </p>
    <a href="https://es.wikipedia.org/wiki/Voleibol" target="_blank">Leer más sobre el voleibol →</a>
  </div>
  <br>
  <div class="imagenes">
    <img src="img/foto/2.jpg" alt="Partido de voleibol">
    <img src="img/foto/3.jpg" alt="Partido de voleibol">
  </div>
</section>
<br>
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


  <section class="trivia">
    <h3> ¿Cuántos jugadores debe tener un equipo de voleibol?</h3>
    <ul>
      <li onclick="verificarRespuesta(this, false)">4</li>
      <li onclick="verificarRespuesta(this, true)">6</li>
      <li onclick="verificarRespuesta(this, false)">12</li>
    </ul>
    <p id="resultado-trivia"></p>

    <h3> ¿Cómo se llamo inicialmente el voleibol?</h3>
    <ul>
      <li onclick="verificarRespuesta(this, true)">Mintonette</li>
      <li onclick="verificarRespuesta(this, true)">Handball</li>
      <li onclick="verificarRespuesta(this, false)">Softball</li>
    </ul>
    <p id="resultado-trivia"></p>


  </section>



<section class="galeria-horizontal">
  <h2>Galería de la Liga</h2>
  <div class="contenedor-imagenes">
    <img src="img/not/liga.png" alt="Imagen 1">
    <img src="img/not/liga1.png" alt="Imagen 2">
    <img src="img/not/liga2.png" alt="Imagen 3">
    <img src="img/not/liga3.png" alt="Imagen 4">
    <img src="img/not/liga4.png" alt="Imagen 5">
    <img src="img/not/liga5.png" alt="Imagen 6">
    <img src="img/not/liga6.png" alt="Imagen 7">
  </div>


</section>

<section class="presentacion-liga">
  <img src="img/not/liga.png" alt="Foto de la liga de voleibol">
  <div class="texto-liga">
    <h1>Liga Social Recreativa de Voleibol de Actopan, Hidalgo</h1>
    <h2>Equipo representativo del municipio</h2>
    <p>Descubre los equipos, jugadores y momentos más emocionantes del voleibol competitivo.</p>
  </div>
</section>



  <!-- Pie de página -->
  <footer>
    <p>© 2025 Derechos Reservados</p>
  </footer>

  <!-- Script -->
  <script src="script.js"></script>
</body>
</html>