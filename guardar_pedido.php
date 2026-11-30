<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['ok' => false, 'msg' => 'Sesión no iniciada']);
    exit();
}

include("conexion.php");

// CAMBIA AQUÍ EL NOMBRE DE TU TABLA DE DIRECCIONES Y CARRITO SI SE LLAMAN DISTINTO
$tabla_direcciones = "envios_facturas"; 
$tabla_carrito = "carrito";

$data = json_decode(file_get_contents("php://input"), true);
$usuario_id = intval($_SESSION['usuario_id']);

$folio = mysqli_real_escape_string($conex, $data['folio'] ?? '');
$rastreo = mysqli_real_escape_string($conex, $data['codigo_rastreo'] ?? '');
$estado_envio = mysqli_real_escape_string($conex, $data['estado_envio'] ?? 'Tu pedido está en camino');
$destinatario = mysqli_real_escape_string($conex, $data['nombre'] ?? '');
$direccion_completa = mysqli_real_escape_string($conex, $data['direccion_completa'] ?? '');
$telefono = mysqli_real_escape_string($conex, $data['telefono'] ?? '');
$resumen = mysqli_real_escape_string($conex, json_encode($data['productos'] ?? [], JSON_UNESCAPED_UNICODE));
$total = floatval($data['total'] ?? 0);

// 1. Insertar el pedido en la tabla pedidos
$sqlPedido = "INSERT INTO pedidos (usuario_id, folio, codigo_rastreo, estado_envio, destinatario, direccion_completa, telefono, resumen_productos, total)
              VALUES ('$usuario_id', '$folio', '$rastreo', '$estado_envio', '$destinatario', '$direccion_completa', '$telefono', '$resumen', '$total')";
$okPedido = mysqli_query($conex, $sqlPedido);

// 2. Si el usuario marcó guardar esta dirección en su cuenta, la guardamos en tu tabla existente
if (!empty($data['guardar_direccion'])) {
    $dir = mysqli_real_escape_string($conex, $data['direccion'] ?? '');
    $col = mysqli_real_escape_string($conex, $data['colonia'] ?? '');
    $cp = mysqli_real_escape_string($conex, $data['cp'] ?? '');
    $ciu = mysqli_real_escape_string($conex, $data['ciudad'] ?? '');
    $est = mysqli_real_escape_string($conex, $data['estado'] ?? '');
    $cor = mysqli_real_escape_string($conex, $data['correo'] ?? '');

    // Evitar duplicados exactos para el mismo usuario
    $check = mysqli_query($conex, "SELECT id FROM $tabla_direcciones WHERE usuario_id = '$usuario_id' AND direccion = '$dir' AND codigo_postal = '$cp' LIMIT 1");
    if ($check && mysqli_num_rows($check) === 0) {
        $sqlDir = "INSERT INTO $tabla_direcciones (usuario_id, nombre_destinatario, direccion, colonia, codigo_postal, ciudad, estado, telefono, correo)
                   VALUES ('$usuario_id', '$destinatario', '$dir', '$col', '$cp', '$ciu', '$est', '$telefono', '$cor')";
        mysqli_query($conex, $sqlDir);
    }
}

// 3. Vaciar el carrito del usuario en la base de datos
mysqli_query($conex, "DELETE FROM $tabla_carrito WHERE usuario_id = '$usuario_id'");

echo json_encode(['ok' => (bool)$okPedido]);
?>