/* ==========================================================================
   Archivo: js/auth.js
   Propósito: Autenticación de usuarios. Envía credenciales y maneja sesiones.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    const formLogin = document.getElementById('form-login');
    const mensajeError = document.getElementById('mensaje-error');
    
    if (formLogin) {
        formLogin.addEventListener('submit', function(evento) {
            // Evitar comportamiento por defecto del formulario (recarga de página)
            evento.preventDefault();

            // Captura de credenciales
            const correo = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Resetear el contenedor de errores en la UI
            if (mensajeError) {
                mensajeError.style.display = 'none';
                mensajeError.innerText = '';
            }

            const datosEnviar = {
                correo: correo,
                password: password
            };

            // Petición a la API de autenticación
            fetch('backend/login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datosEnviar)
            })
            .then(respuesta => {
                if (!respuesta.ok) throw new Error('Error en la comunicación con el servidor');
                return respuesta.json();
            })
            .then(resultado => {
                // Validación de respuesta del backend
                if (resultado.success) {
                    alert('¡Bienvenido de nuevo, ' + resultado.usuario + '!');
                    // Redirección a la aplicación principal al crear la sesión exitosamente
                    window.location.href = 'index.php'; 
                } else {
                    // Mostrar error en el DOM si las credenciales son incorrectas
                    if (mensajeError) {
                        mensajeError.innerText = resultado.error;
                        mensajeError.style.display = 'block';
                    } else {
                        alert('Error: ' + resultado.error);
                    }
                }
            })
            .catch(error => {
                console.error('Error al iniciar sesión:', error);
                if (mensajeError) {
                    mensajeError.innerText = 'Hubo un problema al conectar con el servidor.';
                    mensajeError.style.display = 'block';
                }
            });
        });
    }
});