<?php
session_start();
include("conexion.php");

// ==================== CLASE PADRE (POO) ====================
class UsuarioBase {
    protected $conex;
    protected $usuario;

    public function __construct($conexion, $usuario = "") {
        $this->conex = $conexion;
        $this->usuario = trim($usuario);
    }

    public function getUsuario() {
        return $this->usuario;
    }

    protected function escapar($texto) {
        return mysqli_real_escape_string($this->conex, trim($texto));
    }

    protected function obtenerColumnasTabla($tabla) {
        $columnas = [];
        $res = @mysqli_query($this->conex, "SHOW COLUMNS FROM `$tabla`");
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $columnas[] = $row['Field'];
            }
        }
        return $columnas;
    }
}

// ==================== CLASE HIJA (POO) ====================
class AuthLogin extends UsuarioBase {
    private $password;

    public function __construct($conexion, $usuario, $password) {
        parent::__construct($conexion, $usuario);
        $this->password = $password;
    }

    public function iniciarSesion() {
        if ($this->usuario === "" || $this->password === "") {
            return false;
        }

        $columnas = $this->obtenerColumnasTabla("usuarios");

        $colUsuario = "nombre_usuario";
        foreach (["nombre_usuario", "usuario", "user", "correo"] as $candidata) {
            if (in_array($candidata, $columnas, true)) {
                $colUsuario = $candidata;
                break;
            }
        }

        $colPass = "password";
        foreach (["password", "contrasena", "contraseña", "pass", "clave"] as $candidata) {
            if (in_array($candidata, $columnas, true)) {
                $colPass = $candidata;
                break;
            }
        }

        $usuarioLimpio = $this->escapar($this->usuario);
        $sql = "SELECT * FROM usuarios WHERE `$colUsuario` = '$usuarioLimpio' LIMIT 1";
        $res = mysqli_query($this->conex, $sql);

        if (!$res || mysqli_num_rows($res) === 0) {
            return false;
        }

        $fila = mysqli_fetch_assoc($res);
        $passBD = (string)($fila[$colPass] ?? "");

        if (password_verify($this->password, $passBD) || hash_equals($passBD, $this->password)) {
            $_SESSION['usuario'] = $fila[$colUsuario];
            $_SESSION['usuario_id'] = $fila['id'];
            return true;
        }

        return false;
    }
}

// Petición AJAX para autenticar con POO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['Password'])) {
    $loginPOO = new AuthLogin($conex, $_POST['username'], $_POST['Password']);
    echo $loginPOO->iniciarSesion() ? "success" : "error";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGRONO-MMERCE 🌱</title>
    <link rel="stylesheet" href="hojadeestiloslogin.css">
    <link rel="icon" href="Imagenes/WhatsApp_Image_2024-06-17_at_9.00.39_PM-removebg-preview.png">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .btn-home {
            width: 100%;
            height: 45px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            outline: none;
            border-radius: 40px;
            cursor: pointer;
            font-size: 16px;
            color: #fff;
            font-weight: 600;
            transition: background 0.3s ease;
            margin-top: 12px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-home:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="wrapper">
    <h1>AGRONO-MMERCE</h1>

    <form name="login" id="loginForm">
        <div class="input-box">
            <input name="username" id="username" type="text" placeholder="Ingrese su nombre de usuario" required>
            <ion-icon name="person-sharp"></ion-icon>
        </div>

        <div class="input-box">
            <input name="Password" id="password" type="password" placeholder="Ingrese su contraseña" required>
            <ion-icon name="lock-closed-sharp"></ion-icon>
            <ion-icon name="eye-outline" class="show-password" onclick="togglePasswordVisibility()"></ion-icon>
        </div>

        <div class="remember-forgot">
            <label><input type="checkbox"> Recordarme</label>
        </div>
        <div class="register-link">
            <p>¿No tienes cuenta?</p>
            <a href="registrate1.php">Regístrate aquí</a>
        </div>
        <button type="submit" class="btn">Login</button>

        <a href="cerrar_sesion_invitado.php" class="btn-home">Volver al Home</a>
    </form>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', function(event) {
        event.preventDefault();
        let usuario = document.getElementById("username").value;
        let Password = document.getElementById("password").value;

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "index.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                if (xhr.responseText.trim() === "success") {
                    window.location = "home.php";
                } else {
                    alert("Usuario o contraseña incorrectos");
                }
            }
        };
        xhr.send("username=" + encodeURIComponent(usuario) + "&Password=" + encodeURIComponent(Password));
    });

    function togglePasswordVisibility() {
        let passwordField = document.getElementById("password");
        let eyeIcon = document.querySelector(".show-password");

        if (passwordField.type === "password") {
            passwordField.type = "text";
            eyeIcon.setAttribute("name", "eye-off-outline");
        } else {
            passwordField.type = "password";
            eyeIcon.setAttribute("name", "eye-outline");
        }
    }

    document.oncontextmenu = function() {
        return false;
    };
</script>

</body>
</html>