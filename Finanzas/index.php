<?php
session_start();

// 1. Verificamos que el usuario esté logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

// 2. Conectamos a la base de datos
require_once 'backend/conexion.php'; 

$id_usuario = $_SESSION['id_usuario'];
$limite_bd = 0.00;

// 3. Consultamos EXCLUSIVAMENTE el límite de este usuario (Usando PDO)
try {
    $query = "SELECT presupuesto_limite FROM usuarios WHERE id_usuario = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id_usuario]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($resultado && isset($resultado['presupuesto_limite'])) {
        $limite_bd = $resultado['presupuesto_limite'];
    }
} catch (PDOException $e) {
    // Si hay error en la consulta, lo ignoramos silenciosamente para que cargue el dashboard
    $limite_bd = 0.00; 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Finanzas</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

    <aside class="sidebar">
        <div class="logo">
            <h2>Finanzas</h2>
        </div>
        <nav class="menu">
            <ul>
                <li><a href="#" id="btn-dashboard" class="activo">Inicio / Dashboard</a></li>
                <li><a href="#" id="btn-registrar">Registrar Movimiento</a></li>
                <li><a href="#" id="btn-historial">Historial</a></li>
                <li><a href="#" id="btn-perfil">Mi Perfil</a></li>
                <li><a href="contacto.html">Contactanos</a></li>
                <li><a href="backend/logout.php" style="color: #e74c3c; font-weight: bold;">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </aside>

    <main class="contenido-principal">
        
        <header class="header-dashboard">
            <h1>Resumen Mensual</h1>
            <div class="perfil-usuario">
                <span>Hola, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></span>
            </div>
        </header>

        <div id="vista-dashboard" class="seccion-spa">
            <section class="tarjetas-resumen">
                <div class="tarjeta verde">
                    <h3>Total Ingresos</h3>
                    <p id="total-ingresos">$0.00</p>
                </div>
                <div class="tarjeta roja">
                    <h3>Total Gastos</h3>
                    <p id="total-gastos">$0.00</p>
                </div>
                <div class="tarjeta azul">
                    <h3>Saldo Disponible</h3>
                    <p id="saldo-disponible">$0.00</p>
                </div>
            </section>

            <section class="tarjeta-presupuesto" style="background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-left: 5px solid #3498db;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                    <h3 style="margin: 0; color: #2c3e50;">Mi Presupuesto Límite Mensual</h3>
                    <div style="display: flex; gap: 8px;">
                        <input type="number" id="input-presupuesto" value="<?php echo htmlspecialchars($limite_bd); ?>" placeholder="Ej: 5000" style="padding: 8px; border: 1px solid #ccc; border-radius: 5px; width: 120px;">
                        <button id="btn-guardar-presupuesto" style="background: #3498db; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-weight: bold;">Guardar Límite</button>
                    </div>
                </div>
                
                <p style="margin: 5px 0 10px 0; color: #555;">
                    Llevas gastado <strong id="gasto-actual" style="color: #e74c3c;">$0.00</strong> de tu límite de <strong id="limite-actual" data-limite="<?php echo $limite_bd; ?>">$<?php echo number_format($limite_bd, 2); ?></strong>
                </p>

                <div style="width: 100%; background: #e0e0e0; border-radius: 20px; height: 22px; overflow: hidden; position: relative;">
                    <div id="barra-progreso" style="width: 0%; height: 100%; background: #2ecc71; transition: width 0.5s ease-in-out, background-color 0.5s ease;"></div>
                    <span id="texto-porcentaje" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 11px; font-weight: bold; color: #333;">0%</span>
                </div>
            </section>

            <section class="detalles-dashboard">
                <div class="contenedor-grafica">
                    <h3>Gastos por Categoría</h3>
                    <canvas id="graficaPastel"></canvas>
                </div>
            </section>
        </div>

        <div id="vista-registro" class="seccion-spa" style="display: none;">
            <section class="registro-movimiento">
                <h3>Registrar Nuevo Movimiento</h3>
                <form id="formulario-movimiento">
                    
                    <div class="grupo-input">
                        <label for="categoria-select">Categoría:</label>
                        <select id="categoria-select" required>
                            <option value="">Selecciona una opción...</option>
                        </select>
                    </div>

                    <div class="grupo-input">
                        <label for="monto-input">Monto ($):</label>
                        <input type="number" id="monto-input" step="0.01" min="1" required placeholder="Ej: 500.00">
                    </div>

                    <div class="grupo-input">
                        <label for="fecha-input">Fecha:</label>
                        <input type="date" id="fecha-input" required>
                    </div>

                    <div class="grupo-input">
                        <label for="descripcion-input">Descripción:</label>
                        <input type="text" id="descripcion-input" placeholder="Ej: Compra de despensa" required>
                    </div>

                    <button type="submit" class="btn-guardar">Guardar Registro</button>
                </form>
            </section>
        </div>

        <div id="vista-historial" class="seccion-spa" style="display: none;">
            <section class="detalles-dashboard">
                <div class="contenedor-tabla">
                    <h3>Historial Completo de Movimientos</h3>
                    <table class="tabla-movimientos">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Categoría</th>
                                <th>Descripción</th>
                                <th>Monto</th>
                                <th>Acciones</th> 
                            </tr>
                        </thead>
                        <tbody id="cuerpo-tabla-movimientos">
                            <tr>
                                <td colspan="5" style="text-align: center;">Cargando datos...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div id="vista-perfil" class="seccion-spa" style="display: none;">
            <section class="registro-movimiento">
                <h3>Actualizar Mi Perfil</h3>
                <p style="margin-bottom: 15px; color: #666;">Modifica tu nombre de usuario.</p>
                <form id="formulario-perfil">
                    <div class="grupo-input">
                        <label for="perfil-nombre">Nombre Completo:</label>
                        <input type="text" id="perfil-nombre" required value="<?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>">
                    </div>
                    <button type="submit" class="btn-guardar" style="margin-top: 15px;">Guardar Cambios</button>
                </form>
            </section>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="js/api.js?v=3"></script>
</body>
</html>