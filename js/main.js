// Esperar a que el DOM esté cargado
document.addEventListener("DOMContentLoaded", function() {

    const loginForm = document.getElementById("loginForm");

    if (loginForm) {
        loginForm.addEventListener("submit", function(event) {
            const username = document.getElementById("username").value;
            const password = document.getElementById("password").value;
            const errorDiv = document.getElementById("error-message");

            if (username.trim() === "" || password.trim() === "") {
                // Prevenir el envío del formulario
                event.preventDefault();
                errorDiv.textContent = "Por favor, completa todos los campos.";
            }
        });
    }

    // Ejemplo: Mostrar mensaje de error si la URL tiene ?error=1
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('error')) {
        const errorDiv = document.getElementById("error-message");
        if(errorDiv) {
            errorDiv.textContent = "Usuario o contraseña incorrectos.";
        }
    }
});

/*
 * EJEMPLO DE FUNCIÓN FETCH (AJAX)
 * Podrías usar esto en la página de "Programar Partido"
 * para que cuando selecciones un equipo, te cargue sus jugadores
 * sin recargar la página.
 */
async function cargarJugadores(idEquipo) {
    try {
        // 'cargar_jugadores.php' sería un script PHP que devuelve JSON
        const response = await fetch(`api/cargar_jugadores.php?equipo_id=${idEquipo}`);
        if (!response.ok) {
            throw new Error('Error en la respuesta de la red');
        }
        const jugadores = await response.json();

        // Aquí actualizarías un <select> en tu HTML
        const selectJugadores = document.getElementById("select-jugador-asistencia");
        selectJugadores.innerHTML = '<option value="">Seleccione un jugador</option>'; // Limpiar

        jugadores.forEach(jugador => {
            selectJugadores.innerHTML += `<option value="${jugador.id}">${jugador.nombre} ${jugador.apellido}</option>`;
        });

    } catch (error) {
        console.error('Error al cargar jugadores:', error);
    }
}