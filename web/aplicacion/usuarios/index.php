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

// Array con errores del formulario
$arrayErrores = [];

// Array con datos para mantener lo escrito en el formulario // TO-DO
$arrayDatosForm = [
    "nick" => "",
    "provincia" => "",
    "borrado" => "",
];

//                                 === BASE DE DATOS ===
// =======================================================================================

mysqli_report(MYSQLI_REPORT_OFF); // Desactiva los informes automáticos de errores y warnings de mysqli

// Credenciales de .env
$user = getenv("MYSQL_USER");
$password = getenv("MYSQL_PASSWORD");
$server = getenv("MYSQL_SERVIDOR");
$baseDatos = getenv("MYSQL_DATABASE");

$bd = @mysqli_connect($server, $user, $password, $baseDatos); // Conectar (@ para los warnings)

if (!$bd || $bd->connect_errno) {
    paginaError("No se ha podido conectar a la base de datos", []);
    exit;
}

$bd->set_charset("utf8"); // Poner UTF-8

// Generar la consulta para la tabla
$sentSelect = "*";
$sentFrom = " usuarios";
$sentWhere = "";
$sentOrder = "";

$columnasOrden = [
    "nick" => "Nick",
    "nombre" => "Nombre",
    "nif" => "Nif",
    "direccion" => "Dirección",
    "poblacion" => "Población",
    "provincia" => "Provincia",
    "cp" => "CP",
    "fecha_nacimiento" => "Fecha nacimiento",
    "borrado" => "Borrado",
    "foto" => "Foto",
];

$ordenar = "";

// Miro si hay filtrado
if (isset($_POST["filtrado"])) {

    $nick = trim($_POST["nick"] ?? "");
    $provincia = trim($_POST["provincia"] ?? "");
    $borrado = $_POST["borrado"] ?? "";

    $arrayDatosForm = [
        "nick" => $nick,
        "provincia" => $provincia,
        "borrado" => $borrado,
    ];

    $condiciones = [];

    if ($nick !== "") {
        $condiciones[] = "nick LIKE '%" . $bd->escape_string($nick) . "%'";
    }

    if ($provincia !== "") {
        $condiciones[] = "provincia LIKE '%" . $bd->escape_string($provincia) . "%'";
    }

    if ($borrado === "1" || $borrado === "0") {
        $condiciones[] = "borrado = $borrado";
    }

    if ($condiciones) {
        $sentWhere = implode(" and ", $condiciones);
    }

    $ordenar = $_POST["ordenar"] ?? "";

    if (is_string($ordenar) && isset($columnasOrden[$ordenar])) {
        $sentOrder = $ordenar;
    }
}

// Construir sentencia SQL
$sentencia = "SELECT $sentSelect " .
    " from $sentFrom ";

// WHERE
if ($sentWhere) {
    $sentencia .= " where $sentWhere ";
}

// ORDER BY
if ($sentOrder) {
    $sentencia .= " order by $sentOrder ";
}

$consulta = mysqli_query($bd, $sentencia); // mysqli_query es para ejecutar las consultas

// Si la consulta falla -> Error
if (!$consulta) {
    paginaError("Error al buscar los datos", []);
    exit;
}

$filas = [];

// Recoger consulta como array asociativo
while ($fila = mysqli_fetch_assoc($consulta)) {
    // Ver usuario
    $fila["enlace"] =
        "<a href=\"verUsuario.php?cod_usuario={$fila["cod_usuario"]}\">" .
        "<img src=\"/imagenes/24x24/ver.png\" alt=\"Ver\">" .
        "</a> ";

    if ($acceso->puedePermiso(3)) {
        // Modificar usuario
        $fila["enlace"] .=
            "<a href=\"modificarUsuario.php?cod_usuario={$fila["cod_usuario"]}\">" .
            "<img src=\"/imagenes/24x24/modificar.png\" alt=\"Modificar\">" .
            "</a> " .

            // Borrar usuario
            "<a href=\"borrarUsuario.php?cod_usuario={$fila["cod_usuario"]}\">" .
            "<img src=\"/imagenes/24x24/borrar.png\" alt=\"Borrar\">" .
            "</a>";
    }

    $filas[] = $fila; // Guardar cada fila de la tabla
}

// =======================================================================================

// Controlador
$barraUbi =
    [
        [
            "nombre" => "Inicio",
            "enlace" => "/index.php"
        ],
        [
            "nombre" => "Tabla Usuarios"
        ]
    ];

// Dibuja la plantilla de la vista
inicioCabecera("TABLA USUARIOS");
cabecera();
finCabecera();
inicioCuerpo("TABLA USUARIOS", $barraUbi);
cuerpo($filas, $acceso, $columnasOrden, $sentOrder, $arrayDatosForm); // Llamo a la vista
finCuerpo();
// **********************************************************


// Vista
function cabecera() {}

// Vista
function cuerpo(array $filas, Acceso $acceso, array $columnasOrden, string $ordenActual, array $datos) // Añadir aqui las variables
{
?>
    <br>
    <h3>Tabla Usuarios.</h3>
    <form action="" method="POST">
        <label for="nick">Nick:</label>
        <input type="text" id="nick" name="nick" value="<?php echo htmlspecialchars($datos["nick"]); ?>">
        &emsp;
        <label for="provincia">Provincia:</label>
        <input type="text" id="provincia" name="provincia" value="<?php echo htmlspecialchars($datos["provincia"]); ?>">
        &emsp;
        <label for="borrado">Borrado:</label>
        <select id="borrado" name="borrado">
            <option value="">Todos</option>
            <option value="1" <?php if ($datos["borrado"] === "1") echo "selected"; ?>>Sí</option>
            <option value="0" <?php if ($datos["borrado"] === "0") echo "selected"; ?>>No</option>
        </select>
        &emsp;&emsp;
        <label for="ordenar">Ordenar:</label>
        <select name="ordenar" id="ordenar">
            <option value="">Sin ordenar</option>
            <?php
            foreach ($columnasOrden as $columna => $texto) {
                $marcado = ($columna === $ordenActual) ? " selected" : "";
                echo "<option value=\"$columna\"$marcado>$texto</option>" . PHP_EOL;
            }
            ?>
        </select>
        &emsp;
        <input type="submit" value="Filtrar" name="filtrado">
    </form>
    <br>
    <?php

    tablaUsuarios($filas);
    ?>
    <br>

    <?php
    // Solo si tiene el permiso 3 puede añadir nuevos usuarios
    if ($acceso->puedePermiso(3)) {
        echo '<a href="nuevoUsuario.php">Nuevo Usuario</a>' . PHP_EOL;
    }
}

// Aqui escribiremos las funciones

// FUNCIONES

/**
 * Función que crea la tabla de usuarios
 *
 * @param array $filas Array con las filas de la tabla
 * 
 * @return void No devuelve nada
 */
function tablaUsuarios(array $filas)
{
    ?>
    <table border="1">
        <thead>
            <tr>
                <th>Nick</th>
                <th>Nombre</th>
                <th>Nif</th>
                <th>Dirección</th>
                <th>Población</th>
                <th>Provincia</th>
                <th>CP</th>
                <th>Fecha nacimiento</th>
                <th>Borrado</th>
                <th>Foto</th>
                <th>Operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($filas as $usuario) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($usuario["nick"]) . "</td>";
                echo "<td>" . htmlspecialchars($usuario["nombre"]) . "</td>";
                echo "<td>" . htmlspecialchars($usuario["nif"]) . "</td>";
                echo "<td>" . htmlspecialchars($usuario["direccion"]) . "</td>";
                echo "<td>" . htmlspecialchars($usuario["poblacion"]) . "</td>";
                echo "<td>" . htmlspecialchars($usuario["provincia"]) . "</td>";
                echo "<td>" . htmlspecialchars($usuario["cp"]) . "</td>";
                echo "<td>" . htmlspecialchars($usuario["fecha_nacimiento"] ?? "") . "</td>";
                echo "<td>" . htmlspecialchars($usuario["borrado"]) . "</td>";
                echo "<td>" . htmlspecialchars($usuario["foto"]) . "</td>";
                echo "<td>{$usuario["enlace"]}</td>";
                echo "</tr>" . PHP_EOL;
            }
            ?>
        </tbody>
    </table>
<?php
}
