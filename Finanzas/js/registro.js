/* ==========================================================================
   Archivo: js/registro.js
   Propósito: Lógica para la creación de nuevas cuentas de usuario en el sistema.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    const formUsuario = document.getElementById('formulario-usuario');
    
    if (formUsuario) {
        formUsuario.addEventListener('submit', function(evento) {
            // Prevenir recarga automática del navegador
            evento.preventDefault();

            // Extracción de los valores ingresados por el nuevo usuario
            const nombre = document.getElementById('usr-nombre').value;
            const correo = document.getElementById('usr-correo').value;
            const password = document.getElementById('usr-password').value;

            // Armado del objeto a serializar
            const datosEnviar = {
                nombre: nombre,
                correo: correo,
                password: password
            };

            console.log("Enviando datos de registro:", datosEnviar);

            // Comunicación Fetch API para inserción en Base de Datos
            fetch('backend/guardar_usuario.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datosEnviar)
            })
            .then(respuesta => {
                if (!respuesta.ok) throw new Error('Error en la red o servidor');
                return respuesta.json();
            })
            .then(resultado => {
                console.log("Respuesta del servidor:", resultado);
                
                // Manejo de la respuesta transaccional
                if (resultado.success) {
                    alert('¡Usuario creado con éxito! Ahora puedes iniciar sesión.');
                    // Flujo UX: Mandar al usuario directamente al Login tras registrarse
                    window.location.href = 'login.html'; 
                } else {
                    alert('Error: ' + resultado.error);
                }
            })
            .catch(error => {
                console.error('Error al registrar usuario:', error);
                alert('Hubo un problema al conectar con el servidor para registrar el usuario.');
            });
        });
    } else {
        console.error("No se encontró el formulario con el ID 'formulario-usuario'");
    }
});