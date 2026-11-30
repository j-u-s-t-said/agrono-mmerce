<?php
session_start();
if (!isset($_SESSION['usuario']) || !isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

include("conexion.php");
$usuario_id = intval($_SESSION['usuario_id']);
$tabla_direcciones = "envios_facturas"; // Cambia aquí si tu tabla de direcciones tiene otro nombre

$mensaje = "";
$tipo_alerta = "success";

// 1. Guardar cambios de contacto (correo y teléfono)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'guardar_contacto') {
    $correo = mysqli_real_escape_string($conex, trim($_POST['correo'] ?? ''));
    $telefono = mysqli_real_escape_string($conex, trim($_POST['telefono'] ?? ''));

    $checkContacto = mysqli_query($conex, "SELECT id FROM contactos WHERE usuario_id = '$usuario_id' LIMIT 1");
    if ($checkContacto && mysqli_num_rows($checkContacto) > 0) {
        $sqlUpd = "UPDATE contactos SET correo = '$correo', telefono = '$telefono' WHERE usuario_id = '$usuario_id'";
    } else {
        $sqlUpd = "INSERT INTO contactos (usuario_id, correo, telefono) VALUES ('$usuario_id', '$correo', '$telefono')";
    }

    if (mysqli_query($conex, $sqlUpd)) {
        $mensaje = "Tus datos de contacto se actualizaron correctamente.";
        $tipo_alerta = "success";
    } else {
        $mensaje = "Hubo un error al actualizar los datos de contacto.";
        $tipo_alerta = "error";
    }
}

// 2. Editar una dirección guardada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'editar_direccion') {
    $dir_id = intval($_POST['dir_id'] ?? 0);
    $destinatario = mysqli_real_escape_string($conex, trim($_POST['nombre_destinatario'] ?? ''));
    $direccion = mysqli_real_escape_string($conex, trim($_POST['direccion'] ?? ''));
    $colonia = mysqli_real_escape_string($conex, trim($_POST['colonia'] ?? ''));
    $cp = mysqli_real_escape_string($conex, trim($_POST['codigo_postal'] ?? ''));
    $ciudad = mysqli_real_escape_string($conex, trim($_POST['ciudad'] ?? ''));
    $estado = mysqli_real_escape_string($conex, trim($_POST['estado'] ?? ''));
    $telefono_dir = mysqli_real_escape_string($conex, trim($_POST['telefono'] ?? ''));
    $correo_dir = mysqli_real_escape_string($conex, trim($_POST['correo'] ?? ''));

    $sqlDirUpd = "UPDATE $tabla_direcciones
                  SET nombre_destinatario = '$destinatario',
                      direccion = '$direccion',
                      colonia = '$colonia',
                      codigo_postal = '$cp',
                      ciudad = '$ciudad',
                      estado = '$estado',
                      telefono = '$telefono_dir',
                      correo = '$correo_dir'
                  WHERE id = '$dir_id' AND usuario_id = '$usuario_id'";

    if (mysqli_query($conex, $sqlDirUpd)) {
        $mensaje = "Dirección actualizada correctamente.";
        $tipo_alerta = "success";
    } else {
        $mensaje = "No se pudo actualizar la dirección.";
        $tipo_alerta = "error";
    }
}

// 3. Eliminar una dirección guardada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'eliminar_direccion') {
    $dir_id = intval($_POST['dir_id'] ?? 0);
    if (mysqli_query($conex, "DELETE FROM $tabla_direcciones WHERE id = '$dir_id' AND usuario_id = '$usuario_id'")) {
        $mensaje = "Dirección eliminada de tu cuenta.";
        $tipo_alerta = "success";
    } else {
        $mensaje = "No se pudo eliminar la dirección.";
        $tipo_alerta = "error";
    }
}

// Consultar datos actuales del usuario
$query = "SELECT u.nombre_usuario, c.correo, c.telefono
          FROM usuarios u
          LEFT JOIN contactos c ON u.id = c.usuario_id
          WHERE u.id = '$usuario_id' LIMIT 1";
$resUser = mysqli_query($conex, $query);
$userData = mysqli_fetch_assoc($resUser) ?: [];

$nombre_usuario = $userData['nombre_usuario'] ?? $_SESSION['usuario'];
$correo_actual = $userData['correo'] ?? '';
$telefono_actual = $userData['telefono'] ?? '';

// Consultar direcciones guardadas
$direcciones = [];
$resDirs = @mysqli_query($conex, "SELECT * FROM $tabla_direcciones WHERE usuario_id = '$usuario_id' ORDER BY id DESC");
if ($resDirs) {
    while ($row = mysqli_fetch_assoc($resDirs)) {
        $direcciones[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - AGRONO-MMERCE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="Imagenes/WhatsApp_Image_2024-06-17_at_9.00.39_PM-removebg-preview.png">
    <style>
        :root {
            --header-bg: #2b2e2b;
            --brand-green: #388e3c;
            --dark-green: #1b5e20;
            --bg-color: #f4f6f8;
            --card-bg: #ffffff;
            --text-dark: #212121;
            --text-muted: #666666;
            --border-color: #d8dee4;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-dark); padding-bottom: 50px; }

        .topbar {
            background-color: var(--header-bg);
            color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { height: 42px; width: auto; }
        .brand h1 { font-size: 1.3rem; letter-spacing: 1.5px; }

        .nav-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-nav {
            background: rgba(255,255,255,0.12);
            color: #fff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 0.88rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: background 0.2s;
        }
        .btn-nav:hover { background: var(--brand-green); border-color: var(--brand-green); }

        .container { max-width: 900px; margin: 30px auto; padding: 0 15px; }

        .alert {
            padding: 13px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: #e8f5e9; color: var(--dark-green); border: 1px solid #a5d6a7; }
        .alert-error { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        }

        .card-title {
            font-size: 1.15rem;
            color: var(--dark-green);
            border-bottom: 2px solid var(--brand-green);
            padding-bottom: 8px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .span-2 { grid-column: span 2; }
        .field { display: flex; flex-direction: column; gap: 5px; }
        .field label { font-size: 0.84rem; font-weight: 600; color: #444; }
        .field input, .field select {
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 0.93rem;
            outline: none;
        }
        .field input:focus, .field select:focus { border-color: var(--brand-green); }

        .btn-save {
            margin-top: 16px;
            background: var(--dark-green);
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.92rem;
        }
        .btn-save:hover { background: var(--brand-green); }

        .address-item-card {
            border: 1px solid #dce7dc;
            background: #f9fbf9;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 16px;
        }

        .address-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .btn-delete {
            background: #e53935;
            color: #fff;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.88rem;
        }
        .btn-delete:hover { background: #c62828; }

        @media (max-width: 700px) {
            .grid-2 { grid-template-columns: 1fr; }
            .span-2 { grid-column: span 1; }
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="brand">
            <img src="Imagenes/WhatsApp_Image_2024-06-17_at_9.00.39_PM-removebg-preview.png" alt="Logo Agronomex">
            <div>
                <h1>AGRONO-MMERCE</h1>
                <small style="color: #a5d6a7;">Perfil de <?php echo htmlspecialchars($nombre_usuario); ?></small>
            </div>
        </div>
        <div class="nav-actions">
            <a href="home.php" class="btn-nav"><i class="fas fa-home"></i> Inicio</a>
            <a href="recibo.php" class="btn-nav"><i class="fas fa-shopping-cart"></i> Ir a Compras</a>
        </div>
    </div>

    <div class="container">
        <?php if ($mensaje !== ""): ?>
            <div class="alert alert-<?php echo $tipo_alerta; ?>">
                <i class="fas <?php echo $tipo_alerta === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                <span><?php echo htmlspecialchars($mensaje); ?></span>
            </div>
        <?php endif; ?>

        <!-- Datos de Contacto -->
        <div class="card">
            <h2 class="card-title"><i class="fas fa-id-card"></i> Datos de Contacto de la Cuenta</h2>
            <form method="POST">
                <input type="hidden" name="accion" value="guardar_contacto">
                <div class="grid-2">
                    <div class="field">
                        <label for="usuario_nombre">Usuario</label>
                        <input type="text" id="usuario_nombre" value="<?php echo htmlspecialchars($nombre_usuario); ?>" disabled>
                    </div>
                    <div class="field">
                        <label for="telefono">Teléfono (10 dígitos)</label>
                        <input type="tel" id="telefono" name="telefono" maxlength="10" value="<?php echo htmlspecialchars($telefono_actual); ?>" required>
                    </div>
                    <div class="field span-2">
                        <label for="correo">Correo Electrónico</label>
                        <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($correo_actual); ?>" required>
                    </div>
                </div>
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Guardar Contacto</button>
            </form>
        </div>

        <!-- Direcciones Guardadas -->
        <div class="card">
            <h2 class="card-title"><i class="fas fa-map-marked-alt"></i> Direcciones de Envío Guardadas</h2>

            <?php if (empty($direcciones)): ?>
                <p style="color: var(--text-muted); font-size: 0.92rem;">
                    Aún no tienes direcciones guardadas. Cuando realices un pedido en el checkout y marques la opción de guardar dirección, aparecerán aquí.
                </p>
            <?php else: ?>
                <?php foreach ($direcciones as $dir): ?>
                    <div class="address-item-card">
                        <form method="POST">
                            <input type="hidden" name="accion" value="editar_direccion">
                            <input type="hidden" name="dir_id" value="<?php echo intval($dir['id']); ?>">

                            <div class="grid-2">
                                <div class="field">
                                    <label>Destinatario</label>
                                    <input type="text" name="nombre_destinatario" value="<?php echo htmlspecialchars($dir['nombre_destinatario']); ?>" required>
                                </div>
                                <div class="field">
                                    <label>Teléfono</label>
                                    <input type="tel" name="telefono" maxlength="10" value="<?php echo htmlspecialchars($dir['telefono']); ?>" required>
                                </div>
                                <div class="field span-2">
                                    <label>Calle y Número</label>
                                    <input type="text" name="direccion" value="<?php echo htmlspecialchars($dir['direccion']); ?>" required>
                                </div>
                                <div class="field">
                                    <label>Colonia / Ejido / Rancho</label>
                                    <input type="text" name="colonia" value="<?php echo htmlspecialchars($dir['colonia']); ?>" required>
                                </div>
                                <div class="field">
                                    <label>Código Postal</label>
                                    <input type="text" name="codigo_postal" maxlength="5" value="<?php echo htmlspecialchars($dir['codigo_postal']); ?>" required>
                                </div>
                                <div class="field">
                                    <label>Ciudad / Municipio</label>
                                    <input type="text" name="ciudad" value="<?php echo htmlspecialchars($dir['ciudad']); ?>" required>
                                </div>
                                <div class="field">
                                    <label>Estado</label>
                                    <input type="text" name="estado" value="<?php echo htmlspecialchars($dir['estado']); ?>" required>
                                </div>
                                <div class="field span-2">
                                    <label>Correo para notificación</label>
                                    <input type="email" name="correo" value="<?php echo htmlspecialchars($dir['correo']); ?>" required>
                                </div>
                            </div>

                            <div class="address-actions">
                                <button type="submit" class="btn-save" style="margin-top: 0;">
                                    <i class="fas fa-check"></i> Actualizar Dirección
                                </button>
                        </form>
                                <form method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar esta dirección?');" style="display:inline;">
                                    <input type="hidden" name="accion" value="eliminar_direccion">
                                    <input type="hidden" name="dir_id" value="<?php echo intval($dir['id']); ?>">
                                    <button type="submit" class="btn-delete">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </form>
                            </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>