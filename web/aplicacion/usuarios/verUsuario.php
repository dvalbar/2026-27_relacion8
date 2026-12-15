<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

// Si no hay usuario validado, mando al login
if (!$acceso->hayUsuario()) {
    $_SESSION["destino"] = $_SERVER["REQUEST_URI"];  // Guardo la página que quería ver
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

// Con usuario pero sin el permiso 2 redirecciono a la página de error
if (!$acceso->puedePermiso(2)) {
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

// Datos para mostrar en la vista
$datos = [
    "nick" => $usuario["nick"],
    "nombre" => $usuario["nombre"],
    "nif" => $usuario["nif"],
    "direccion" => $usuario["direccion"],
    "poblacion" => $usuario["poblacion"],
    "provincia" => $usuario["provincia"],
    "cp" => $usuario["cp"],
    // La fecha se muestra como dd/mm/aaaa (vacía si es NULL)
    "fecha_nac" => $usuario["fecha_nacimiento"] !== null ? date("d/m/Y", strtotime($usuario["fecha_nacimiento"])) : "",
    "borrado" => $usuario["borrado"] == 1 ? "Sí" : "No",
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
            "nombre" => "Ver Usuario"
        ]
    ];

// Dibuja la plantilla de la vista
inicioCabecera("VER USUARIO");
cabecera();
finCabecera();
inicioCuerpo("VER USUARIO", $barraUbi);
cuerpo($datos, $acceso, $codUsuario); // Llamo a la vista
finCuerpo();
// **********************************************************


// Vista
function cabecera() {}

// Vista
function cuerpo(array $datos, Acceso $acceso, int $codUsuario)
{
?>
    <br>
    <h3>Ver Usuario.</h3>

    <!-- Nick -->
    <label for="nick">Nick:</label><br>
    <input type="text" id="nick" value="<?php echo htmlspecialchars($datos["nick"]); ?>" readonly><br>

    <!-- Nombre -->
    <label for="nombre">Nombre:</label><br>
    <input type="text" id="nombre" value="<?php echo htmlspecialchars($datos["nombre"]); ?>" readonly><br>

    <!-- NIF -->
    <label for="nif">NIF:</label><br>
    <input type="text" id="nif" value="<?php echo htmlspecialchars($datos["nif"]); ?>" readonly><br>

    <!-- Dirección -->
    <label for="direccion">Dirección:</label><br>
    <input type="text" id="direccion" value="<?php echo htmlspecialchars($datos["direccion"]); ?>" readonly><br>

    <!-- Población -->
    <label for="poblacion">Población:</label><br>
    <input type="text" id="poblacion" value="<?php echo htmlspecialchars($datos["poblacion"]); ?>" readonly><br>

    <!-- Provincia -->
    <label for="provincia">Provincia:</label><br>
    <input type="text" id="provincia" value="<?php echo htmlspecialchars($datos["provincia"]); ?>" readonly><br>

    <!-- Código postal -->
    <label for="cp">Código postal:</label><br>
    <input type="text" id="cp" value="<?php echo htmlspecialchars($datos["cp"]); ?>" readonly><br>

    <!-- Fecha Nacimiento -->
    <label for="fecha_nac">Fecha de nacimiento:</label><br>
    <input type="text" id="fecha_nac" value="<?php echo htmlspecialchars($datos["fecha_nac"]); ?>" readonly><br>

    <!-- Borrado -->
    <label for="borrado">Borrado:</label><br>
    <input type="text" id="borrado" value="<?php echo htmlspecialchars($datos["borrado"]); ?>" readonly><br>

    <!-- Foto -->
    <label>Foto:</label><br>
    <img src="/imagenes/fotos/<?php echo htmlspecialchars($datos["foto"]); ?>" alt="Foto" width="120"><br>

    <br>

    <?php
    // Solo si tiene el permiso 3 puede modificar o borrar
    if ($acceso->puedePermiso(3)) {
        echo "<a href=\"modificarUsuario.php?cod_usuario=$codUsuario\">Modificar</a>" . PHP_EOL;
        echo "&emsp;";
        echo "<a href=\"borrarUsuario.php?cod_usuario=$codUsuario\">Borrar</a>" . PHP_EOL;
        echo "&emsp;";
    }
    ?>
    <a href="index.php">Volver</a>
<?php
}

// Aqui escribiremos las funciones

// FUNCIONES
