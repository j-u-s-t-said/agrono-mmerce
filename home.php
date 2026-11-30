<?php
session_start();
$isLoggedIn = isset($_SESSION['usuario']);
$mis_pedidos = [];

if ($isLoggedIn && isset($_SESSION['usuario_id'])) {
    include("conexion.php");
    $uid = intval($_SESSION['usuario_id']);
    $resPedidos = @mysqli_query($conex, "SELECT * FROM pedidos WHERE usuario_id = '$uid' ORDER BY id DESC");
    if ($resPedidos) {
        while ($row = mysqli_fetch_assoc($resPedidos)) {
            $mis_pedidos[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pagina comercial y publicitaria.">
    <meta name="keywords" content="Tienda, comercial, fertilizantes">
    <title>AGRONO-MMERCE</title>
    <link rel="stylesheet" href="normalize.css">
    <link rel="stylesheet" href="home_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="Imagenes/WhatsApp_Image_2024-06-17_at_9.00.39_PM-removebg-preview.png"> 
    <style>
        .user-menu-container {
            position: relative;
            display: inline-block;
            margin-left: 15px;
        }
        .user-profile-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.9rem;
            cursor: pointer;
            user-select: none;
            transition: background 0.25s ease;
        }
        .user-profile-badge:hover {
            background: rgba(255, 255, 255, 0.22);
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #1f2b20;
            min-width: 185px;
            box-shadow: 0px 8px 18px rgba(0,0,0,0.35);
            border-radius: 8px;
            overflow: hidden;
            z-index: 1000;
            margin-top: 6px;
        }
        .dropdown-menu a {
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            transition: background 0.2s;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .dropdown-menu a:last-child { border-bottom: none; }
        .dropdown-menu a:hover { background-color: #2e7d32; }
        .dropdown-menu a.logout-link:hover { background-color: #c62828; }
        .user-menu-container.active .dropdown-menu { display: block; }

        .logo-area { display: flex; align-items: center; }
        .btn-login-nav {
            background-color: #2e7d32;
            color: white !important;
            padding: 8px 16px !important;
            border-radius: 20px;
            font-weight: bold;
            transition: background 0.25s ease;
        }
        .btn-login-nav:hover { background-color: #1b5e20 !important; }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f6f3;
        }
        main { flex: 1; }
        .footer { margin-top: auto; }

        /* Apartado 1: Selector sencillo por etapa */
        .etapas-wrap {
            max-width: 1100px;
            margin: 34px auto;
            padding: 0 20px;
        }
        .etapas-box {
            background: #ffffff;
            border-radius: 10px;
            padding: 24px;
            border: 1px solid #dfe7df;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        }
        .etapas-box h2 {
            margin: 0 0 14px 0;
            color: #1b4d21;
            font-size: 1.4rem;
        }
        .etapas-btns {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .etapa-btn {
            background: #eef4ee;
            color: #1b4d21;
            border: 1px solid #c6dac7;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .etapa-btn:hover {
            background: #dceadc;
        }
        .etapa-btn.activo {
            background: #2e7d32;
            color: #ffffff;
            border-color: #2e7d32;
        }
        .etapa-detalle {
            background: #faf9f5;
            border-left: 4px solid #c88a2b;
            padding: 16px 18px;
            border-radius: 0 8px 8px 0;
        }
        .etapa-detalle h3 {
            margin: 0 0 6px 0;
            color: #1b4d21;
            font-size: 1.15rem;
        }
        .etapa-detalle p {
            margin: 0 0 10px 0;
            color: #3c463d;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        .etapa-pie {
            font-size: 0.88rem;
            color: #8a5a12;
            font-weight: 700;
        }

        /* Apartado 2: Franja con fondo tipo inicio y colores del logo */
        .franja-campo {
            margin: 38px 0;
            padding: 48px 20px;
            background: linear-gradient(125deg, rgba(20, 52, 25, 0.88), rgba(46, 125, 50, 0.80), rgba(138, 90, 18, 0.72)),
                        url('Imagenes/FP.jfif') center/cover no-repeat;
            color: #ffffff;
            border-top: 3px solid #4caf50;
            border-bottom: 3px solid #c88a2b;
        }
        .franja-campo-inner {
            max-width: 1100px;
            margin: 0 auto;
        }
        .franja-campo h2 {
            margin: 0 0 8px 0;
            font-size: 1.65rem;
            color: #ffffff;
        }
        .franja-campo > .franja-campo-inner > p {
            margin: 0 0 24px 0;
            max-width: 660px;
            color: #edf7ed;
            font-size: 0.98rem;
            line-height: 1.5;
        }
        .franja-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }
        .franja-item {
            background: rgba(15, 31, 17, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 10px;
            padding: 18px;
            transition: transform 0.22s ease, border-color 0.22s ease;
        }
        .franja-item:hover {
            transform: translateY(-4px);
            border-color: #e6b253;
        }
        .franja-item h4 {
            margin: 0 0 6px 0;
            color: #f3c677;
            font-size: 1.05rem;
        }
        .franja-item p {
            margin: 0;
            color: #f1f8f1;
            font-size: 0.9rem;
            line-height: 1.45;
        }

        /* Apartado 3: Productos */
        .productos-rapidos {
            max-width: 1100px;
            margin: 0 auto 28px;
            padding: 0 20px;
        }
        .productos-rapidos h2 {
            margin: 0 0 16px 0;
            color: #1b4d21;
            font-size: 1.4rem;
        }
        .tarjetas-prod {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
        }
        .tarjeta-prod {
            background: #ffffff;
            border: 1px solid #dfe7df;
            border-bottom: 3px solid #2e7d32;
            border-radius: 10px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .tarjeta-prod:nth-child(even) {
            border-bottom-color: #c88a2b;
        }
        .tarjeta-prod:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .tarjeta-prod h4 {
            margin: 0 0 6px 0;
            color: #1b4d21;
            font-size: 1.12rem;
        }
        .tarjeta-prod p {
            margin: 0 0 12px 0;
            color: #4b574c;
            font-size: 0.89rem;
            line-height: 1.45;
            flex: 1;
        }
        .tarjeta-prod a {
            color: #2e7d32;
            font-weight: 700;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .tarjeta-prod a:hover {
            text-decoration: underline;
        }

        /* Apartado 4: Contacto limpio sin bloque de produccion */
        .contacto-wrap {
            max-width: 1100px;
            margin: 0 auto 38px;
            padding: 0 20px;
        }
        .contacto-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px 28px;
            border: 1px solid #dce6dc;
            border-left: 5px solid #2e7d32;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
        }
        .contacto-info h2 {
            margin: 0 0 8px 0;
            color: #1b4d21;
            font-size: 1.35rem;
        }
        .contacto-info p {
            margin: 0;
            color: #3f4a40;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        .btn-whats-contacto {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #25D366;
            color: #ffffff;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 24px;
            font-weight: 700;
            font-size: 0.94rem;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.25);
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .btn-whats-contacto:hover {
            background-color: #1ebe5d;
            transform: translateY(-2px);
        }

        /* Modal de Mis Pedidos */
        .orders-modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.65);
            z-index: 2500;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }
        .orders-modal-box {
            background: #fff;
            border-radius: 12px;
            max-width: 720px;
            width: 100%;
            max-height: 85vh;
            overflow-y: auto;
            padding: 25px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.35);
            color: #212121;
        }
        .orders-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #388e3c;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .orders-modal-header h3 { color: #1b5e20; margin: 0; font-size: 1.25rem; }
        .btn-close-orders {
            background: none; border: none; font-size: 1.4rem; cursor: pointer; color: #666;
        }
        .order-card-item {
            border: 1px solid #dce7dc;
            background: #f9fbf9;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 14px;
        }
        .order-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
        }
        .order-folio { font-family: monospace; font-weight: bold; color: #1b5e20; font-size: 1rem; }
        .order-tracking { font-family: monospace; font-weight: bold; color: #e65100; font-size: 0.92rem; }
        .order-status-badge {
            background: #fff3e0;
            color: #e65100;
            border: 1px solid #ffb74d;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 700;
        }
        .order-card-body p { margin: 4px 0; font-size: 0.88rem; color: #444; }
    </style>
</head>
<body>
    <?php if ($isLoggedIn): ?>
        <div id="popupMessage" class="popup-message">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></div>
    <?php endif; ?>

    <!-- Modal Ver Pedidos -->
    <?php if ($isLoggedIn): ?>
    <div class="orders-modal-overlay" id="ordersModal" onclick="cerrarModalPedidos(event)">
        <div class="orders-modal-box" onclick="event.stopPropagation()">
            <div class="orders-modal-header">
                <h3><i class="fas fa-truck-fast"></i> Mis Pedidos y Seguimiento</h3>
                <button class="btn-close-orders" onclick="cerrarModalPedidos()">&times;</button>
            </div>

            <?php if (empty($mis_pedidos)): ?>
                <p style="text-align: center; color: #666; padding: 25px 0;">
                    Aún no tienes pedidos registrados. ¡Ve a <a href="recibo.php" style="color: #388e3c; font-weight: bold;">Compras</a> para hacer tu primer pedido!
                </p>
            <?php else: ?>
                <?php foreach ($mis_pedidos as $ped): ?>
                    <?php $prods = json_decode($ped['resumen_productos'], true) ?: []; ?>
                    <div class="order-card-item">
                        <div class="order-card-top">
                            <div>
                                <span class="order-folio">Folio: <?php echo htmlspecialchars($ped['folio']); ?></span>
                                <span style="margin: 0 8px; color: #bbb;">|</span>
                                <span class="order-tracking">Guía: <?php echo htmlspecialchars($ped['codigo_rastreo']); ?></span>
                            </div>
                            <span class="order-status-badge"><i class="fas fa-shipping-fast"></i> <?php echo htmlspecialchars($ped['estado_envio']); ?></span>
                        </div>
                        <div class="order-card-body">
                            <p><strong>Entrega a:</strong> <?php echo htmlspecialchars($ped['destinatario']); ?> — <?php echo htmlspecialchars($ped['direccion_completa']); ?></p>
                            <p><strong>Productos:</strong>
                                <?php
                                $listaTxt = [];
                                foreach ($prods as $pr) {
                                    $listaTxt[] = ($pr['cantidad'] ?? 1) . 'x ' . ($pr['nombre'] ?? 'Producto');
                                }
                                echo htmlspecialchars(implode(', ', $listaTxt));
                                ?>
                            </p>
                            <p><strong>Total pagado:</strong> $<?php echo number_format((float)$ped['total'], 2); ?> MXN</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <header>
        <div class="logo-area">
            <div class="logo">
                <a href="home.php">
                    <img src="Imagenes/WhatsApp_Image_2024-06-17_at_9.00.39_PM-removebg-preview.png" alt="Logo">
                </a>
            </div>
            
            <?php if ($isLoggedIn): ?>
                <div class="user-menu-container" id="userMenuContainer">
                    <div class="user-profile-badge" onclick="toggleUserMenu(event)">
                        <i class="fas fa-user-circle" style="color: #4CAF50;"></i>
                        <span><?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                        <i class="fas fa-caret-down" style="font-size: 0.8rem; margin-left: 4px;"></i>
                    </div>
                    <div class="dropdown-menu">
                        <a href="editar_perfil.php"><i class="fas fa-user-edit"></i> Editar Perfil</a>
                        <a href="javascript:void(0);" onclick="abrirModalPedidos()"><i class="fas fa-box"></i> Ver Pedidos (<?php echo count($mis_pedidos); ?>)</a>
                        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <nav class="nav-links" id="navLinks">
            <ul>
                <li><a href="nosotros.php">Nosotros</a></li>
                <li>
                    <a>Productos</a>
                    <ul>
                        <li><a href="product1.php">Agroraise</a></li>
                        <li><a href="product2.php">VeintiZinc</a></li>
                        <li><a href="product3.php">Agroimpulse</a></li>
                        <li><a href="product4.php">Resin Oil </a></li>
                    </ul>
                </li>
                <li><a href="recibo.php">Compras</a></li>
                
                <?php if (!$isLoggedIn): ?>
                    <li><a href="index.php" class="btn-login-nav"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <a href="javascript:void(0);" class="icon" onclick="toggleNav()">
            <i class="fa fa-bars"></i>
        </a>        
    </header>

    <section class="main-title">
        <h1>AGRONO-MMERCE</h1>
        <p>Transformando el campo</p>
    </section>

    <main>
        <!-- Apartado 1: Selector dinamico -->
        <section class="etapas-wrap">
            <div class="etapas-box">
                <h2>¿Qué buscas atender en tu cultivo?</h2>
                <div class="etapas-btns">
                    <button type="button" class="etapa-btn activo" onclick="mostrarEtapa('raiz', this)">Raíz y arranque</button>
                    <button type="button" class="etapa-btn" onclick="mostrarEtapa('zinc', this)">Zinc y nutrición</button>
                    <button type="button" class="etapa-btn" onclick="mostrarEtapa('impulso', this)">Floración y amarre</button>
                    <button type="button" class="etapa-btn" onclick="mostrarEtapa('resin', this)">Mezcla y adherencia</button>
                </div>

                <div class="etapa-detalle">
                    <h3 id="etapaTitulo">Raíz y arranque</h3>
                    <p id="etapaTexto">Apoyo desde el inicio para favorecer raíces activas y buen establecimiento del cultivo.</p>
                    <div class="etapa-pie" id="etapaPie">Producto: Agroraise · Línea: Bioestimulación</div>
                </div>
            </div>
        </section>

        <!-- Apartado 2: Franja con fondo tipo inicio -->
        <section class="franja-campo">
            <div class="franja-campo-inner">
                <h2>Operación, inventario y envíos</h2>
                <p>Cuidamos tanto lo que va al campo .</p>

                <div class="franja-grid">
                    <div class="franja-item">
                        <h4>Certificados</h4>
                        <p>Contamos con certificados que aseguran que nuestros productos son eficientes y funcinales.</p>
                    </div>
                    <div class="franja-item">
                        <h4>Compra y facturación</h4>
                        <p>Flujo práctico para elegir productos, guardar direcciones y pedir factura.</p>
                    </div>
                    <div class="franja-item">
                        <h4>Seguimiento de pedidos</h4>
                        <p>Consulta tu folio, guía y estatus de entrega directo desde tu cuenta.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Apartado 3: Productos -->
        <section class="productos-rapidos">
            <h2>Productos disponibles</h2>
            <div class="tarjetas-prod">
                <div class="tarjeta-prod">
                    <div>
                        <h4>Agroraise</h4>
                        <p>Promotor de desarrollo radicular para el arranque del cultivo.</p>
                    </div>
                    <a href="product1.php">Ver detalles →</a>
                </div>
                <div class="tarjeta-prod">
                    <div>
                        <h4>VeintiZinc</h4>
                        <p>Aporte de zinc para apoyar la nutrición y el crecimiento.</p>
                    </div>
                    <a href="product2.php">Ver detalles →</a>
                </div>
                <div class="tarjeta-prod">
                    <div>
                        <h4>Agroimpulse</h4>
                        <p>Apoyo para etapas clave de desarrollo y respuesta en campo.</p>
                    </div>
                    <a href="product3.php">Ver detalles →</a>
                </div>
                <div class="tarjeta-prod">
                    <div>
                        <h4>Resin Oil</h4>
                        <p>Coadyuvante para mejorar adherencia y cobertura en aplicación.</p>
                    </div>
                    <a href="product4.php">Ver detalles →</a>
                </div>
            </div>
        </section>

        <!-- Apartado 4: Contacto -->
        <section class="contacto-wrap">
            <div class="contacto-card">
                <div class="contacto-info">
                    <h2>Contáctanos</h2>
                    <p><strong>Correo:</strong> admon.agronomex@gmail.com &nbsp;|&nbsp; <strong>Celular:</strong> (81) 1229 3549</p>
                </div>
                <a href="https://wa.me/528112293549?text=Hola%20AGRONOMEX,%20quiero%20informacion%20de%20sus%20productos." target="_blank" class="btn-whats-contacto">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <h3>AGRONO-MMERCE</h3>
            <p>© 2026 AGRONO-MMERCE. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
        const datosEtapas = {
            raiz: {
                titulo: "Raíz y arranque",
                texto: "Apoyo desde el inicio para favorecer raíces activas y buen establecimiento del cultivo.",
                pie: "Producto: Agroraise · Línea: Bioestimulación"
            },
            zinc: {
                titulo: "Zinc y nutrición",
                texto: "Enfoque nutricional para atender deficiencias de zinc y mantener el ritmo del cultivo.",
                pie: "Producto: VeintiZinc · Línea: Nutrientes"
            },
            impulso: {
                titulo: "Floración y amarre",
                texto: "Acompañamiento en etapas de mayor exigencia para sostener el rendimiento.",
                pie: "Producto: Agroimpulse · Línea: Bioestimulación"
            },
            resin: {
                titulo: "Mezcla y adherencia",
                texto: "Ayuda a mejorar el comportamiento y fijación de las mezclas sobre el follaje.",
                pie: "Producto: Resin Oil · Línea: Coadyuvantes"
            }
        };

        function mostrarEtapa(clave, boton) {
            const d = datosEtapas[clave];
            if (!d) return;
            document.getElementById("etapaTitulo").textContent = d.titulo;
            document.getElementById("etapaTexto").textContent = d.texto;
            document.getElementById("etapaPie").textContent = d.pie;

            document.querySelectorAll(".etapa-btn").forEach(b => b.classList.remove("activo"));
            if (boton) boton.classList.add("activo");
        }

        function toggleNav() {
            var navLinks = document.getElementById("navLinks");
            navLinks.classList.toggle("show");
        }

        function toggleUserMenu(event) {
            event.stopPropagation();
            var container = document.getElementById("userMenuContainer");
            container.classList.toggle("active");
        }

        function abrirModalPedidos() {
            var container = document.getElementById("userMenuContainer");
            if (container) container.classList.remove("active");
            var modal = document.getElementById("ordersModal");
            if (modal) modal.style.display = "flex";
        }

        function cerrarModalPedidos() {
            var modal = document.getElementById("ordersModal");
            if (modal) modal.style.display = "none";
        }

        window.addEventListener('click', function() {
            var container = document.getElementById("userMenuContainer");
            if (container && container.classList.contains('active')) {
                container.classList.remove('active');
            }
        });

        window.onload = function() {
            var popupMessage = document.getElementById("popupMessage");
            if (popupMessage) {
                popupMessage.classList.add("show");
                setTimeout(function() {
                    popupMessage.classList.add("hide");
                    setTimeout(function() { popupMessage.style.display = "none"; }, 500);
                }, 5000);
            }
        };
    </script>
</body>
</html>