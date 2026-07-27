/* ==========================================================================
   Archivo: js/api.js
   Propósito: Lógica principal de la aplicación SPA (Single Page Application).
   Maneja la navegación, peticiones asíncronas, manipulación del DOM y gráficas.
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
    // ==========================================
    // 1. NAVEGACIÓN TIPO SPA (Single Page Application)
    // Funcionalidad: Oculta y muestra secciones del DOM sin recargar la página.
    // ==========================================
    const vistas = document.querySelectorAll('.seccion-spa');
    const btnDashboard = document.getElementById('btn-dashboard');
    const btnRegistrar = document.getElementById('btn-registrar');
    const btnHistorial = document.getElementById('btn-historial');
    const btnPerfil = document.getElementById('btn-perfil');

    // Función auxiliar para alternar la visibilidad de las vistas
    function mostrarVista(idVista) {
        vistas.forEach(vista => vista.style.display = 'none');
        const vistaActiva = document.getElementById(idVista);
        if (vistaActiva) vistaActiva.style.display = 'block';
    }

    // Asignación de eventos a los botones del menú lateral
    if (btnDashboard) {
        btnDashboard.addEventListener('click', (e) => { 
            e.preventDefault(); 
            mostrarVista('vista-dashboard'); 
            cargarDashboard(); 
        });
    }

    if (btnRegistrar) {
        btnRegistrar.addEventListener('click', (e) => { 
            e.preventDefault(); 
            mostrarVista('vista-registro'); 
            cargarCategorias(); 
        });
    }

    if (btnHistorial) {
        btnHistorial.addEventListener('click', (e) => { 
            e.preventDefault(); 
            mostrarVista('vista-historial'); 
        });
    }

    if (btnPerfil) {
        btnPerfil.addEventListener('click', (e) => { 
            e.preventDefault(); 
            mostrarVista('vista-perfil'); 
        });
    }


    // ==========================================
    // 2. CARGAR DATOS DEL DASHBOARD Y TABLA
    // Funcionalidad: Obtiene los totales financieros y el historial desde la API.
    // ==========================================
    let miGrafica = null; // Variable global para manejar la instancia de Chart.js

    async function cargarDashboard() {
        try {
            // Petición al backend para obtener la información del usuario en sesión
            const res = await fetch('backend/api_movimientos.php');
            const data = await res.json();
            
            if(data.success) {
                // 2.1 Actualizar Tarjetas de Totales Financieros
                document.getElementById('total-ingresos').textContent = '$' + data.totales.ingresos.toFixed(2);
                document.getElementById('total-gastos').textContent = '$' + data.totales.gastos.toFixed(2);
                document.getElementById('saldo-disponible').textContent = '$' + data.totales.saldo.toFixed(2);
                
                // 2.2 Configurar Barra Dinámica de Presupuesto
                const limiteActualElem = document.getElementById('limite-actual');
                const presupuestoLimite = parseFloat(limiteActualElem.getAttribute('data-limite')) || 0;
                
                actualizarBarraPresupuesto(data.totales.gastos, presupuestoLimite);

                // 2.3 Llenar dinámicamente la Tabla de Historial
                const tbody = document.getElementById('cuerpo-tabla-movimientos');
                if (tbody) {
                    tbody.innerHTML = ''; // Limpiar tabla antes de llenarla
                    
                    if(data.movimientos.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">No hay movimientos registrados.</td></tr>';
                    } else {
                        // Iterar sobre los movimientos para construir las filas (tr)
                        data.movimientos.forEach(mov => {
                            const colorMonto = mov.tipo.toLowerCase() === 'ingreso' ? 'color: #2ecc71;' : 'color: #e74c3c;';
                            
                            tbody.innerHTML += `
                                <tr>
                                    <td>${mov.fecha}</td>
                                    <td>${mov.categoria}</td>
                                    <td>${mov.descripcion}</td>
                                    <td style="font-weight: bold; ${colorMonto}">$${parseFloat(mov.monto).toFixed(2)}</td>
                                    <td><button class="btn-borrar" onclick="borrarMovimiento(${mov.id_movimiento})">Borrar</button></td>
                                </tr>
                            `;
                        });
                    }
                }

                // 2.4 Generar representación visual (Gráfica de Pastel)
                dibujarGrafica(data.movimientos);

            } else {
                console.error("Error del servidor:", data.error);
                // Redirección de seguridad si la sesión no es válida
                if (data.error && data.error.includes("No autorizado")) window.location.href = "login.html";
            }
        } catch(error) {
            console.error("Error al cargar el dashboard:", error);
        }
    }


    // ==========================================
    // 3. LÓGICA DE LA BARRA DE PRESUPUESTO
    // Funcionalidad: Calcula el porcentaje gastado frente al límite mensual.
    // ==========================================
    function actualizarBarraPresupuesto(gastosTotales, limite) {
        const gastoElem = document.getElementById('gasto-actual');
        const limiteElem = document.getElementById('limite-actual');
        const barra = document.getElementById('barra-progreso');
        const textoPct = document.getElementById('texto-porcentaje');

        // Actualizar textos en el DOM
        if (gastoElem) gastoElem.textContent = '$' + gastosTotales.toFixed(2);
        if (limiteElem) limiteElem.textContent = '$' + limite.toFixed(2);
        
        if (!barra || !textoPct) return;

        // Estado inicial o sin límite configurado
        if (limite <= 0) {
            barra.style.width = '0%';
            textoPct.textContent = 'Configura tu límite arriba';
            barra.style.backgroundColor = '#bdc3c7';
            return;
        }

        // Cálculo matemático del progreso
        let porcentaje = (gastosTotales / limite) * 100;
        let anchoBarra = porcentaje > 100 ? 100 : porcentaje; 
        
        barra.style.width = anchoBarra + '%';
        textoPct.textContent = porcentaje.toFixed(1) + '%';

        // Feedback visual mediante colores según el nivel de gasto
        if (porcentaje < 50) {
            barra.style.backgroundColor = '#2ecc71'; // Verde (Seguro)
        } else if (porcentaje < 85) {
            barra.style.backgroundColor = '#f1c40f'; // Amarillo (Precaución)
        } else {
            barra.style.backgroundColor = '#e74c3c'; // Rojo (Límite excedido)
            textoPct.style.color = '#fff';
        }
    }

    // Evento para guardar un nuevo límite de presupuesto
    const btnGuardarPresupuesto = document.getElementById('btn-guardar-presupuesto');
    if (btnGuardarPresupuesto) {
        btnGuardarPresupuesto.addEventListener('click', async () => {
            const inputValor = document.getElementById('input-presupuesto').value;
            const nuevoLimite = parseFloat(inputValor);
            
            if (isNaN(nuevoLimite) || nuevoLimite <= 0) {
                alert("Por favor, ingresa una cantidad válida para tu límite mensual.");
                return;
            }

            try {
                // Envío asíncrono al backend para persistir el dato
                const res = await fetch('backend/actualizar_presupuesto.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ limite: nuevoLimite })
                });
                
                const data = await res.json();
                
                if(data.success) {
                    alert("¡Presupuesto guardado correctamente en tu cuenta!");
                    location.reload(); // Recargar para reflejar cambios globales
                } else {
                    alert('Error al guardar: ' + data.error);
                }
            } catch(error) {
                console.error('Error de conexión:', error);
                alert('Hubo un problema al conectar con el servidor.');
            }
        });
    }

    // ==========================================
    // 4. CARGAR CATEGORÍAS EN EL FORMULARIO
    // Funcionalidad: Pobla dinámicamente el <select> desde la base de datos.
    // ==========================================
    async function cargarCategorias() {
        try {
            const res = await fetch('backend/api_categorias.php');
            const data = await res.json();
            
            const select = document.getElementById('categoria-select');
            if (select) {
                select.innerHTML = '<option value="">Selecciona una opción...</option>';
                if(!data.error && Array.isArray(data)) {
                    data.forEach(cat => {
                        select.innerHTML += `<option value="${cat.id_categoria}">${cat.nombre} (${cat.tipo})</option>`;
                    });
                }
            }
        } catch(error) {
            console.error("Error al cargar categorías:", error);
        }
    }


    // ==========================================
    // 5. REGISTRAR UN NUEVO MOVIMIENTO (CREATE)
    // Funcionalidad: Envía los datos del formulario al backend para su inserción.
    // ==========================================
    const formMovimiento = document.getElementById('formulario-movimiento');
    if (formMovimiento) {
        formMovimiento.addEventListener('submit', async (e) => {
            e.preventDefault(); 

            // Construcción del Payload JSON
            const datosFormulario = {
                id_categoria: document.getElementById('categoria-select').value,
                monto: document.getElementById('monto-input').value,
                fecha: document.getElementById('fecha-input').value,
                descripcion: document.getElementById('descripcion-input').value
            };

            try {
                const res = await fetch('backend/guardar_movimiento.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(datosFormulario)
                });
                const data = await res.json();
                
                if(data.success) {
                    alert('¡Movimiento guardado con éxito!');
                    formMovimiento.reset(); // Limpiar inputs
                    mostrarVista('vista-dashboard'); 
                    cargarDashboard(); // Refrescar métricas automáticamente
                } else {
                    alert('Error al guardar: ' + data.error);
                }
            } catch(error) {
                console.error('Error de conexión:', error);
                alert('Hubo un problema al intentar guardar el registro.');
            }
        });
    }

    // ==========================================
    // ACTUALIZAR PERFIL DE USUARIO (UPDATE)
    // ==========================================
    const formPerfil = document.getElementById('formulario-perfil');
    if (formPerfil) {
        formPerfil.addEventListener('submit', async (e) => {
            e.preventDefault(); 
            const nuevoNombre = document.getElementById('perfil-nombre').value;

            try {
                const res = await fetch('backend/actualizar_perfil.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ nombre: nuevoNombre })
                });
                const data = await res.json();
                
                if(data.success) {
                    alert('¡Tu perfil ha sido actualizado con éxito!');
                    location.reload(); 
                } else {
                    alert('Error al actualizar: ' + data.error);
                }
            } catch(error) {
                console.error('Error:', error);
                alert('Hubo un problema al intentar guardar los cambios.');
            }
        });
    }


    // ==========================================
    // 6. RENDERIZADO DE GRÁFICA (Chart.js)
    // Funcionalidad: Mapea los gastos por categoría y los proyecta visualmente.
    // ==========================================
    function dibujarGrafica(movimientos) {
        const ctx = document.getElementById('graficaPastel');
        if (!ctx) return;

        // Filtrar exclusivamente los movimientos de tipo 'Gasto'
        const gastos = movimientos.filter(m => m.tipo && m.tipo.toLowerCase() === 'gasto');
        const montosPorCategoria = {};
        
        // Agrupar y sumarizar montos por categoría
        gastos.forEach(g => {
            if(!montosPorCategoria[g.categoria]) montosPorCategoria[g.categoria] = 0;
            montosPorCategoria[g.categoria] += parseFloat(g.monto);
        });

        // Prevenir superposición destruyendo la instancia previa si existe
        if (miGrafica) {
            miGrafica.destroy();
        }

        if(Object.keys(montosPorCategoria).length === 0) return;

        // Instanciar nueva gráfica tipo 'Doughnut' (Donas)
        miGrafica = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(montosPorCategoria),
                datasets: [{
                    data: Object.values(montosPorCategoria),
                    backgroundColor: ['#e74c3c', '#9b59b6', '#f1c40f', '#e67e22', '#34495e', '#1abc9c'],
                    borderWidth: 1
                }]
            },
            options: { responsive: true }
        });
    }

    // Ciclo de vida: Iniciar dashboard al cargar la aplicación
    cargarDashboard();
});

// ==========================================
// 7. BORRADO DE MOVIMIENTOS (DELETE)
// Funcionalidad: Función expuesta globalmente (window) para los botones generados dinámicamente.
// ==========================================
window.borrarMovimiento = async function(id_movimiento) {
    // Confirmación de seguridad antes de procesar el borrado
    if(confirm('¿Estás seguro de que deseas eliminar este movimiento? Esta acción no se puede deshacer.')) {
        try {
            const res = await fetch('backend/borrar_movimiento.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id_movimiento: id_movimiento})
            });
            const data = await res.json();
            
            if(data.success) {
                // Simula un click en el menú para recargar la vista del dashboard
                document.getElementById('btn-dashboard').click();
            } else {
                alert('Error al borrar: ' + data.error);
            }
        } catch(error) {
            console.error('Error:', error);
            alert('No se pudo conectar con el servidor para eliminar.');
        }
    }
}