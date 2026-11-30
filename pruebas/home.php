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
            background: rgba(255, 255, 255, 0.1);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.9rem;
            cursor: pointer;
            user-select: none;
            transition: background 0.3s ease;
        }
        .user-profile-badge:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #2b2e2b;
            min-width: 185px;
            box-shadow: 0px 8px 16px rgba(0,0,0,0.35);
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
        .dropdown-menu a:hover { background-color: #388e3c; }
        .dropdown-menu a.logout-link:hover { background-color: #d9534f; }
        .user-menu-container.active .dropdown-menu { display: block; }

        .logo-area { display: flex; align-items: center; }
        .btn-login-nav {
            background-color: #4CAF50;
            color: white !important;
            padding: 8px 16px !important;
            border-radius: 20px;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .btn-login-nav:hover { background-color: #45a049 !important; }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }
        main { flex: 1; }
        .footer { margin-top: auto; }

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
        <section class="content-section">
            <div class="content-box">
                <h2>Producción</h2>
                <p>Manejamos 4 líneas de Productos: Bioprotección, Bioestimulación, Nutrientes Coadyuvantes.</p>
            </div>
            <div class="content-box">
                <h2>Contáctanos</h2>
                <p>Correo: admon.agronomex@gmail.com | Celular: (81)1229 3549</p>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <h3>AGRONO-MMERCE</h3>
            <p>© 2023 AGRONO-MMERCE. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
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