<?php
session_start();
$isLoggedIn = isset($_SESSION['usuario']);
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Conoce a AGRONOMEX y AGRONO-MMERCE: nutrición, bioestimulación y soluciones agrícolas.">
    <meta name="keywords" content="Agronomex, nosotros, fertilizantes, bioestimulación, agricultura">
    <title>Nosotros | AGRONO-MMERCE</title>
    <link rel="stylesheet" href="normalize.css">
    <link rel="stylesheet" href="home_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="Imagenes/WhatsApp_Image_2024-06-17_at_9.00.39_PM-removebg-preview.png">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f6f3;
        }
        main { flex: 1; }
        .footer { margin-top: auto; }

        .nosotros-wrap {
            max-width: 1100px;
            margin: 34px auto;
            padding: 0 20px;
        }

        .historia-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .historia-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #dce6dc;
            border-top: 4px solid #2e7d32;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        }
        .historia-card.ambar-top {
            border-top-color: #c88a2b;
        }
        .historia-card h2 {
            margin: 0 0 10px 0;
            color: #16381c;
            font-size: 1.35rem;
        }
        .historia-card p {
            margin: 0;
            color: #3d483e;
            font-size: 0.96rem;
            line-height: 1.6;
        }

        /* Selector interactivo de enfoque técnico */
        .rutas-box {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #dce6dc;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            margin-bottom: 34px;
        }
        .rutas-box h2 {
            margin: 0 0 14px 0;
            color: #16381c;
            font-size: 1.35rem;
        }
        .rutas-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .ruta-btn {
            background: #eef4ee;
            color: #16381c;
            border: 1px solid #c5d9c6;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .ruta-btn:hover {
            background: #dceadc;
        }
        .ruta-btn.activa {
            background: #2e7d32;
            color: #ffffff;
            border-color: #2e7d32;
        }
        .ruta-panel {
            background: #faf8f3;
            border-left: 4px solid #c88a2b;
            padding: 16px 18px;
            border-radius: 0 8px 8px 0;
        }
        .ruta-panel h3 {
            margin: 0 0 6px 0;
            color: #16381c;
            font-size: 1.15rem;
        }
        .ruta-panel p {
            margin: 0 0 8px 0;
            color: #3c463d;
            font-size: 0.95rem;
            line-height: 1.55;
        }
        .ruta-nota {
            font-size: 0.88rem;
            color: #8a5a12;
            font-weight: 700;
        }

        /* Franja con tonos del logo */
        .compromiso-franja {
            margin: 34px 0;
            padding: 44px 20px;
            background: linear-gradient(125deg, rgba(22, 56, 28, 0.92), rgba(46, 125, 50, 0.85), rgba(138, 90, 18, 0.78)),
                        url('Imagenes/FP2.jfif') center/cover no-repeat;
            color: #ffffff;
            border-top: 3px solid #4caf50;
            border-bottom: 3px solid #c88a2b;
        }
        .compromiso-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 18px;
        }
        .compromiso-item {
            background: rgba(15, 31, 17, 0.58);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 10px;
            padding: 18px;
        }
        .compromiso-item h4 {
            margin: 0 0 6px 0;
            color: #f3c677;
            font-size: 1.05rem;
        }
        .compromiso-item p {
            margin: 0;
            color: #f1f8f1;
            font-size: 0.9rem;
            line-height: 1.48;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo-area" style="display: flex; align-items: center;">
            <div class="logo">
                <a href="home.php">
                    <img src="Imagenes/WhatsApp_Image_2024-06-17_at_9.00.39_PM-removebg-preview.png" alt="Logo">
                </a>
            </div>
            <?php if ($isLoggedIn): ?>
                <div class="user-profile-badge" style="display: flex; align-items: center; gap: 8px; color: #fff; background: rgba(255, 255, 255, 0.1); padding: 6px 12px; border-radius: 20px; font-size: 0.9rem; margin-left: 15px;">
                    <i class="fas fa-user-circle" style="color: #4CAF50;"></i>
                    <span><?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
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
                        <li><a href="product4.php">Resin Oil</a></li>
                    </ul>
                </li>
                
                <?php if ($current_page !== 'recibo.php'): ?>
                    <li><a href="recibo.php">Compras</a></li>
                <?php endif; ?>

                <?php if (!$isLoggedIn): ?>
                    <li><a href="index.php" class="btn-login-nav" style="background-color: #4CAF50; color: white !important; padding: 8px 16px !important; border-radius: 20px; font-weight: bold;"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <a href="javascript:void(0);" class="icon" onclick="toggleNav()">
            <i class="fa fa-bars"></i>
        </a>
    </header>

    <section class="main-title">
        <h1>¿QUIÉNES SOMOS?</h1>
        <p>AGRONO-MMERCE · Agroinsumos, Nutrientes y Servicios</p>
    </section>

    <main>
        <section class="nosotros-wrap">
            <div class="historia-grid">
                <div class="historia-card">
                    <h2>Nuestra historia</h2>
                    <p>Iniciamos operaciones en 2019 impulsados por especialistas en ciencias agrícolas y agronegocios con un objetivo claro: acercar insumos prácticos, confiables y bien formulados a quienes trabajan la tierra día a día.</p>
                </div>

                <div class="historia-card ambar-top">
                    <h2>Forma de trabajar</h2>
                    <p>Cuidamos cada etapa del proceso: desde el manejo de materias primas a granel, control de inventario y etiquetado hasta la atención de pedidos y entrega con seguimiento claro.</p>
                </div>
            </div>

            <div class="rutas-box">
                <h2>Rutas de trabajo en campo</h2>
                <div class="rutas-tabs">
                    <button type="button" class="ruta-btn activa" onclick="cambiarRuta('nutricion', this)">Nutrición</button>
                    <button type="button" class="ruta-btn" onclick="cambiarRuta('bioestimulacion', this)">Bioestimulación</button>
                    <button type="button" class="ruta-btn" onclick="cambiarRuta('bioproteccion', this)">Bioprotección</button>
                    <button type="button" class="ruta-btn" onclick="cambiarRuta('coadyuvantes', this)">Coadyuvantes</button>
                </div>

                <div class="ruta-panel">
                    <h3 id="rutaTitulo">Nutrición vegetal</h3>
                    <p id="rutaTexto">Formulación orientada a aportar elementos clave y corregir deficiencias nutricionales para mantener el desarrollo del cultivo.</p>
                    <div class="ruta-nota" id="rutaNota">Enfoque: Eficiencia nutricional y asimilación</div>
                </div>
            </div>
        </section>

        <section class="compromiso-franja">
            <div class="compromiso-inner">
                <div class="compromiso-item">
                    <h4>Aplicación sencilla</h4>
                    <p>Presentaciones pensadas para integrarse sin complicaciones a las labores cotidianas en campo.</p>
                </div>
                <div class="compromiso-item">
                    <h4>Calidad y orden</h4>
                    <p>Seguimiento de lotes, materiales y envases para entregar productos consistentes.</p>
                </div>
                <div class="compromiso-item">
                    <h4>Trato directo</h4>
                    <p>Acompañamiento cercano y compra ágil con opción de facturación y rastreo de envío.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <h3>AGRONO-MMERCE</h3>
            <p>
                Somos una empresa dedicada a la comercialización de insumos y productos agrícolas. Nuestro compromiso es
                brindar soluciones de calidad que apoyen el rendimiento y manejo de los cultivos.
            </p>
            <p>© 2026 AGRONO-MMERCE. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
        const rutasInfo = {
            nutricion: {
                titulo: "Nutrición vegetal",
                texto: "Formulación orientada a aportar elementos clave y corregir deficiencias nutricionales para mantener el desarrollo del cultivo.",
                nota: "Enfoque: Eficiencia nutricional y asimilación"
            },
            bioestimulacion: {
                titulo: "Bioestimulación de cultivos",
                texto: "Soluciones diseñadas para estimular el arraigo, la actividad fisiológica y la respuesta del cultivo en momentos clave.",
                nota: "Enfoque: Vigor radicular y respuesta en campo"
            },
            bioproteccion: {
                titulo: "Bioprotección agrícola",
                texto: "Alternativas enfocadas en fortalecer y proteger el cultivo con un enfoque responsable hacia el entorno.",
                nota: "Enfoque: Protección preventiva y manejo sustentable"
            },
            coadyuvantes: {
                titulo: "Coadyuvantes de aplicación",
                texto: "Aditivos que favorecen la dispersión, adherencia y cobertura de las mezclas aplicadas sobre el cultivo.",
                nota: "Enfoque: Mejor aprovechamiento de cada mezcla"
            }
        };

        function cambiarRuta(clave, btn) {
            const info = rutasInfo[clave];
            if (!info) return;
            document.getElementById("rutaTitulo").textContent = info.titulo;
            document.getElementById("rutaTexto").textContent = info.texto;
            document.getElementById("rutaNota").textContent = info.nota;

            document.querySelectorAll(".ruta-btn").forEach(b => b.classList.remove("activa"));
            if (btn) btn.classList.add("activa");
        }

        function toggleNav() {
            var navLinks = document.getElementById("navLinks");
            navLinks.classList.toggle("show");
        }
    </script>
</body>
</html>