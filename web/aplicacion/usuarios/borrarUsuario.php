<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

// Si no hay usuario validado, mando al login
if (!$acceso->hayUsuario()) {
    $_SESSION["destino"] = $_SERVER["REQUEST_URI"];  // Guardo la página que quería ver
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

// Con usuario pero sin el permiso 2 y 3 redirecciono a la página de error
if (!$acceso->puedePermiso(2) || !$acceso->puedePermiso(3)) {
    paginaError("No tienes permisos para acceder a esta página", []);
    exit;
}

// Compruebo que se ha pasado un cod_usuario válido
if (!isset($_GET["cod_usuario"]) || filter_var($_GET["cod_usuario"], FILTER_VALIDATE_INT) === false) {
    paginaError("El código de usuario no es válido", []);
    exit;
}

// Recoger cod_usuario por GET
$codUsuario = (int)$_GET["cod_usuario"];

//                                 === BASE DE DATOS ===
// =======================================================================================

$bd = conectarBD();

$consulta = mysqli_query($bd, "SELECT * FROM usuarios WHERE cod_usuario = $codUsuario");

// Si la consulta falla -> Error
if (!$consulta) {
    paginaError("Error al buscar los datos", []);
    exit;
}

// Si no existe el usuario -> Error
if (mysqli_num_rows($consulta) === 0) {
    paginaError("El usuario indicado no existe", []);
    exit;
}

$usuario = mysqli_fetch_assoc($consulta);

// Si ya está borrado no tiene sentido volver a borrarlo
if ($usuario["borrado"] == 1) {
    paginaError("El usuario ya está borrado", []);
    exit;
}

// ===================
// BORRAR USUARIO
// ===================

// Si se confirma el borrado, se hace de forma lógica (borrado = 1), nunca física
if (isset($_POST["confirmar"])) {
    $sentencia = "UPDATE usuarios SET borrado = 1 WHERE cod_usuario = $codUsuario";

    if (!mysqli_query($bd, $sentencia)) {
        paginaError("Error al borrar el usuario", []);
        exit;
    }

    // Borrado lógico también en ACLBD enlazando por nick
    $codAclUsuario = $acl->getCodUsuario($usuario["nick"]);
    if ($codAclUsuario !== false) {
        $acl->setBorrado($codAclUsuario, true);
    }

    // Vuelvo a la tabla
    header("Location: index.php");
    exit;
}

// Datos para mostrar en la vista
$datos = [
    "nick" => $usuario["nick"],
    "nombre" => $usuario["nombre"],
    "nif" => $usuario["nif"],
    "direccion" => $usuario["direccion"],
    "poblacion" => $usuario["poblacion"],
    "provincia" => $usuario["provincia"],
    "cp" => $usuario["cp"],
    // La fecha se muestra como día/mes/año (vacía si es NULL)
    "fecha_nac" => $usuario["fecha_nacimiento"] !== null ? date("d/m/Y", strtotime($usuario["fecha_nacimiento"])) : "",
    // Si no tiene foto se muestra la de por defecto
    "foto" => $usuario["foto"] !== "" ? $usuario["foto"] : "default_pfp.jpg",
];

// =======================================================================================

// Controlador
$barraUbi =
    [
        [
            "nombre" => "Inicio",
            "enlace" => "/index.php"
        ],
        [
            "nombre" => "Tabla Usuarios",
            "enlace" => "./index.php"
        ],
        [
            "nombre" => "Borrar Usuario"
        ]
    ];

// Dibuja la plantilla de la vista
inicioCabecera("BORRAR USUARIO");
cabecera();
finCabecera();
inicioCuerpo("BORRAR USUARIO", $barraUbi);
cuerpo($datos, $codUsuario); // Llamo a la vista
finCuerpo();
// **********************************************************


// Vista
function cabecera() {}

// Vista
function cuerpo(array $datos, int $codUsuario)
{
?>
    <br>
    <h3>Borrar Usuario.</h3>

    <label for="nick">Nick:</label><br>
    <input type="text" id="nick" value="<?php echo htmlspecialchars($datos["nick"]); ?>" readonly><br>

    <label for="nombre">Nombre:</label><br>
    <input type="text" id="nombre" value="<?php echo htmlspecialchars($datos["nombre"]); ?>" readonly><br>

    <label for="nif">NIF:</label><br>
    <input type="text" id="nif" value="<?php echo htmlspecialchars($datos["nif"]); ?>" readonly><br>

    <label for="direccion">Dirección:</label><br>
    <input type="text" id="direccion" value="<?php echo htmlspecialchars($datos["direccion"]); ?>" readonly><br>

    <label for="poblacion">Población:</label><br>
    <input type="text" id="poblacion" value="<?php echo htmlspecialchars($datos["poblacion"]); ?>" readonly><br>

    <label for="provincia">Provincia:</label><br>
    <input type="text" id="provincia" value="<?php echo htmlspecialchars($datos["provincia"]); ?>" readonly><br>

    <label for="cp">Código postal:</label><br>
    <input type="text" id="cp" value="<?php echo htmlspecialchars($datos["cp"]); ?>" readonly><br>

    <label for="fecha_nac">Fecha de nacimiento:</label><br>
    <input type="text" id="fecha_nac" value="<?php echo htmlspecialchars($datos["fecha_nac"]); ?>" readonly><br>

    <label>Foto:</label><br>
    <img src="/imagenes/fotos/<?php echo htmlspecialchars($datos["foto"]); ?>" alt="Foto" width="120"><br>

    <br>

    <p>¿Seguro que quieres borrar este usuario?</p>

    <form action="" method="POST">
        <button type="submit" name="confirmar">Confirmar borrado</button>
        <a href="verUsuario.php?cod_usuario=<?php echo $codUsuario; ?>">Cancelar</a>
        &emsp;
        <a href="index.php">Volver a la tabla</a>
    </form>
<?php
}

// Aqui escribiremos las funciones

// FUNCIONES
