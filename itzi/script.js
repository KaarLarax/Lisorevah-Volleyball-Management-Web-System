document.getElementById("lanzar").addEventListener("click", () => {
    const pelota = document.getElementById("pelota");
    let posX = 0;
    let posY = 0;
    let velocidadX = 6;
    let velocidadY = 35;
    let gravedad = 1.0;
    let suelo = 0;

    clearInterval(window.saltoInterval);

    window.saltoInterval = setInterval(() => {
        posX += velocidadX;
        velocidadY -= gravedad;
        posY += velocidadY;

        if (posY <= suelo) {
            posY = suelo;
            velocidadY = -velocidadY * 0.7;
        }

        pelota.style.left = `${posX}px`;
        pelota.style.bottom = `${posY}px`;

        if (posX >= 560) {
            clearInterval(window.saltoInterval);
        }
    }, 30);
});

function mostrarInfo(id) {
    const titulos = {
        info1: "Reglas y Normas",
        info2: "Tácticas de equipo",
        info3: "Técnicas de Juego",
        info4: "Posiciones y roles",
        info5: "Vestuario Deportivo",
    };

    const imagenes = {
        // Rutas absolutas para evitar errores al resolverse desde distintas páginas
        info1: "/itzi/img/not/1.jpg",
        info2: "/itzi/img/not/22.jpg",
        info3: "/itzi/img/not/3.jpg",
        info4: "/itzi/img/not/4.jpg",
        info5: "/itzi/img/not/5.jpg",
    };

    const textos = {
        info1: "El voleibol se rige por reglas que garantizan un juego justo y ordenado. Cada equipo debe contar con seis jugadores en cancha, rotar al ganar el saque y realizar un máximo de tres toques por jugada. El balón debe pasar por encima de la red sin tocarla durante el saque, y está prohibido tocar la red o invadir el campo contrario. Los partidos se juegan al mejor de cinco sets, y cada set se gana al alcanzar 25 puntos con una diferencia mínima de dos.",
        info2: "Las tácticas de equipo en voleibol permiten coordinar a los jugadores para lograr una defensa sólida y ataques efectivos. Incluyen formaciones como el 5-1 o 6-2, que definen cuántos colocadores y atacantes hay en cancha. También se aplican estrategias de cobertura para proteger al rematador, bloqueos sincronizados para cerrar ángulos de ataque del rival, y transiciones rápidas entre defensa y ofensiva. La comunicación constante entre los jugadores es clave para ejecutar estas tácticas con precisión.",
        info3: "Las técnicas del juego de voleibol son habilidades fundamentales que permiten ejecutar acciones precisas durante el partido. Incluyen el saque, que inicia cada jugada; la recepción, para controlar el balón tras el saque rival; la colocación, que prepara el ataque; el remate, que busca anotar puntos; y el bloqueo, que detiene los ataques del oponente. Estas técnicas requieren coordinación, rapidez y práctica constante para lograr un juego efectivo.",
        info4: "En voleibol, cada jugador ocupa una posición específica con un rol definido que contribuye al funcionamiento del equipo. Las posiciones se dividen en zona delantera (ataque y bloqueo) y zona trasera (recepción y defensa). El colocador organiza el juego ofensivo, el rematador busca anotar puntos, el central bloquea y ataca rápido, y el líbero, con uniforme distinto, se especializa en defensa y no puede atacar ni sacar. La correcta distribución y rotación de estos roles permite una estrategia equilibrada y efectiva.",
        info5: "El vestuario en voleibol está diseñado para brindar comodidad, movilidad y protección durante el juego. Los jugadores usan camisetas ligeras, shorts deportivos y calzado especializado que ofrece buen agarre y amortiguación. Además, muchos utilizan rodilleras para protegerse en acciones defensivas como las recepciones o lanzamientos al suelo. El líbero, por su rol defensivo, lleva un uniforme de color distinto para facilitar su identificación en la cancha.",
    };

    document.getElementById("modal-titulo").textContent = titulos[id];
    document.getElementById("modal-imagen").src = imagenes[id];
    document.getElementById("modal-imagen").alt = titulos[id];
    document.getElementById("modal-texto").textContent = textos[id];
    document.getElementById("modal").style.display = "block";
}

function cerrarModal() {
    document.getElementById("modal").style.display = "none";
}

// Cierra el modal si el usuario hace clic fuera del contenido
window.onclick = function (event) {
    const modal = document.getElementById("modal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
};

// Cierra el modal con la tecla ESC
document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        cerrarModal();
    }
});

/* ========================
   Trivia interactiva (migrada aquí)
   - verificarRespuesta(li, esCorrecta): gestiona la respuesta, feedback y confeti
   - loadConfetti(callback): carga de forma dinámica la librería canvas-confetti si no está presente
   Mantengo esto en este archivo para centralizar la lógica de UI/JS de la sección itzi.
   ======================== */

function loadConfetti(callback) {
    if (typeof confetti === "function") {
        if (callback) callback();
        return;
    }
    var s = document.createElement("script");
    s.src =
        "https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js";
    s.onload = function () {
        if (callback) callback();
    };
    s.onerror = function () {
        console.warn("No se pudo cargar canvas-confetti desde CDN");
        if (callback) callback();
    };
    document.head.appendChild(s);
}

function verificarRespuesta(li, esCorrecta) {
    try {
        var ul = li.closest("ul");
        if (!ul) return;
        // Evitar respuestas múltiples
        if (ul.dataset.answered === "true") return;
        ul.dataset.answered = "true";

        // Deshabilitar opciones y marcar clases
        var items = ul.querySelectorAll("li");
        items.forEach(function (it) {
            it.style.pointerEvents = "none";
            it.classList.remove("correct", "wrong");
        });
        li.classList.add(esCorrecta ? "correct" : "wrong");

        // Mostrar mensaje en el párrafo siguiente a la lista
        var resultado = ul.nextElementSibling;
        if (resultado) {
            if (esCorrecta) {
                resultado.textContent = "¡Correcto! 🎉";
                resultado.style.color = "#155724";
                resultado.style.background = "rgba(21,87,44,0.06)";
                // Lanzar confeti (carga dinámica si es necesario)
                loadConfetti(function () {
                    if (typeof confetti === "function") {
                        confetti({
                            particleCount: 120,
                            spread: 70,
                            origin: { y: 0.6 },
                        });
                    }
                });
            } else {
                resultado.textContent = "Incorrecto. Intenta con otra opción.";
                resultado.style.color = "#842029";
                resultado.style.background = "rgba(248,215,218,0.6)";
            }
        }
    } catch (e) {
        console.error("Error en verificarRespuesta:", e);
    }
}
