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

// Roles disponibles desde ACLBD
$rolesDisponibles = $acl->dameRoles();

// Array con errores del formulario
$arrayErrores = [];

// Array con datos para mantener lo escrito en el formulario
$arrayDatosForm = [
    "nick" => "",
    "nombre" => "",
    "nif" => "",
    "direccion" => "",
    "poblacion" => "",
    "provincia" => "",
    "cp" => "",
    "fecha_nac" => "",
    "password" => "",
    "password2" => "",
    "rol" => "",
];

// Conexión a la BD (se abre solo si el formulario es correcto)
$bd = null;

// Fecha en formato de la BD (aaaa-mm-dd), vacía si no se indica
$fechaBD = "";

// Contraseña a guardar en ACL
$password = "";

// Foto: nombre con el que se guarda y si se ha subido o no
$nombreFoto = ""; // Si no se sube foto se queda vacío
$hayFoto = false;

// Controlador
if (isset($_POST["anadir"])) {

    // Nick
    if (isset($_POST["nick"])) {
        $nick = trim($_POST["nick"]);
        if ($nick === "") {
            $arrayErrores["nick"][] = "El nick no puede estar vacío";
        } else if (mb_strlen($nick) > 50) {
            $arrayErrores["nick"][] = "El nick no puede tener más de 50 caracteres";
        }
        $arrayDatosForm["nick"] = $nick;
    }

    // Contraseña
    $password = $_POST["password"] ?? "";
    if ($password === "") {
        $arrayErrores["password"][] = "La contraseña no puede estar vacía";
    } else if (mb_strlen($password) < 4) {
        $arrayErrores["password"][] = "La contraseña debe tener al menos 4 caracteres";
    }

    // Confirmar contraseña
    $password2 = $_POST["password2"] ?? "";
    if ($password2 === "") {
        $arrayErrores["password2"][] = "Debes confirmar la contraseña";
    } else if ($password !== $password2) {
        $arrayErrores["password2"][] = "Las contraseñas no coinciden";
    }

    // Rol
    $rolPost = $_POST["rol"] ?? "";
    if ($rolPost === "" || filter_var($rolPost, FILTER_VALIDATE_INT) === false || !$acl->existeRole((int)$rolPost)) {
        $arrayErrores["rol"][] = "Debes seleccionar un rol válido";
    } else {
        $arrayDatosForm["rol"] = (int)$rolPost;
    }

    // Nombre
    if (isset($_POST["nombre"])) {
        $nombre = trim($_POST["nombre"]);
        if ($nombre === "") {
            $arrayErrores["nombre"][] = "El nombre no puede estar vacío";
        } else if (mb_strlen($nombre) > 50) {
            $arrayErrores["nombre"][] = "El nombre no puede tener más de 50 caracteres";
        }
        $arrayDatosForm["nombre"] = $nombre;
    }

    // Nif
    if (isset($_POST["nif"])) {
        $nif = trim($_POST["nif"]);
        if ($nif === "") {
            $arrayErrores["nif"][] = "El NIF no puede estar vacío";
        } else if (!preg_match('/^(\d{8}|[XYZxyz]\d{7})[A-Za-z]$/', $nif)) {
            $arrayErrores["nif"][] = "El NIF no es válido (ejemplo: 12345678Z)";
        }
        $arrayDatosForm["nif"] = $nif;
    }

    // Dirección
    if (isset($_POST["direccion"])) {
        $direccion = trim($_POST["direccion"]);
        if (mb_strlen($direccion) > 50) {
            $arrayErrores["direccion"][] = "La dirección no puede tener más de 50 caracteres";
        }
        $arrayDatosForm["direccion"] = $direccion;
    }

    // Población
    if (isset($_POST["poblacion"])) {
        $poblacion = trim($_POST["poblacion"]);
        if (mb_strlen($poblacion) > 30) {
            $arrayErrores["poblacion"][] = "La población no puede tener más de 30 caracteres";
        }
        $arrayDatosForm["poblacion"] = $poblacion;
    }

    // Provincia
    if (isset($_POST["provincia"])) {
        $provincia = trim($_POST["provincia"]);
        if (mb_strlen($provincia) > 30) {
            $arrayErrores["provincia"][] = "La provincia no puede tener más de 30 caracteres";
        }
        $arrayDatosForm["provincia"] = $provincia;
    }

    // Código postal
    if (isset($_POST["cp"])) {
        $cp = trim($_POST["cp"]);
        if ($cp === "") {
            $arrayErrores["cp"][] = "El código postal no puede estar vacío";
        } else if (!preg_match('/^\d{5}$/', $cp)) {
            $arrayErrores["cp"][] = "El código postal debe tener 5 números";
        }
        $arrayDatosForm["cp"] = $cp;
    }

    // Fecha de nacimiento (opcional, formato día/mes/año)
    if (isset($_POST["fecha_nac"])) {
        $fechaNac = trim($_POST["fecha_nac"]);
        if ($fechaNac !== "") {
            if (!preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $fechaNac, $trozos)) {
                $arrayErrores["fecha_nac"][] = "La fecha debe tener el formato dd/mm/aaaa";
            } else {
                $dia = (int)$trozos[1];
                $mes = (int)$trozos[2];
                $anio = (int)$trozos[3];

                if (!checkdate($mes, $dia, $anio)) {
                    $arrayErrores["fecha_nac"][] = "La fecha no es válida";
                } else {
                    // Paso la fecha al formato de la BD (aaaa-mm-dd)
                    $fechaBD = "$trozos[3]-$trozos[2]-$trozos[1]";

                    if ($fechaBD > date("Y-m-d")) {
                        $arrayErrores["fecha_nac"][] = "La fecha no puede ser futura";
                    }
                }
            }
        }
        $arrayDatosForm["fecha_nac"] = $fechaNac;
    }

    // Foto (opcional)
    $nombreFoto = ""; // Si no se sube foto se queda vacío
    $hayFoto = false;

    // Si se ha subido foto
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] != UPLOAD_ERR_NO_FILE) {
        $hayFoto = true;
        $erroresFichero = false;

        // Compruebo que se ha subido correctamente
        if ($_FILES["foto"]["error"] != 0) {
            $arrayErrores["foto"][] = "El fichero indicado no es correcto";
            $erroresFichero = true;
        }

        // Si no hay errores compruebo la extensión
        if (!$erroresFichero) {
            $extension = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION)); // Extensión de la imagen (Ejemplo: png)

            if ($extension !== "jpg" && $extension !== "jpeg" && $extension !== "png" && $extension !== "gif") {
                $arrayErrores["foto"][] = "Solo se permiten imágenes jpg, jpeg, png o gif";
            } else {
                // Nombre aleatorio de 20 caracteres + extensión
                $caracteres = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
                $nombreFoto = "";

                for ($i = 0; $i < 20; $i++) {
                    $nombreFoto .= $caracteres[rand(0, strlen($caracteres) - 1)];
                }

                $nombreFoto .= "." . $extension;
            }
        }
    }
}

// ===============
// GUARDAR USUARIO
// ===============

// Si no hay errores en el formulario, $correcto será true
$correcto = isset($_POST["anadir"]) && empty($arrayErrores);

if ($correcto) {
    $bd = conectarBD();

    // Compruebo que el nick no existe ya ni en usuarios ni en ACL
    $consulta = mysqli_query($bd, "SELECT cod_usuario FROM usuarios WHERE nick = '" . $bd->escape_string($arrayDatosForm["nick"]) . "'");

    if (!$consulta) {
        paginaError("Error al comprobar el nick", []);
        exit;
    }

    if (mysqli_num_rows($consulta) > 0 || $acl->existeUsuario($arrayDatosForm["nick"])) {
        $arrayErrores["nick"][] = "Ese nick ya existe";
        $correcto = false;
    }
}

if ($correcto) {
    // Si no hay fecha se guarda NULL
    $fechaSql = $fechaBD === "" ? "NULL" : "'" . $bd->escape_string($fechaBD) . "'";

    $sentencia = "INSERT INTO usuarios (nick, nombre, nif, direccion, poblacion, provincia, cp, fecha_nacimiento, borrado, foto) VALUES ('" .
        $bd->escape_string($arrayDatosForm["nick"]) . "', '" .
        $bd->escape_string($arrayDatosForm["nombre"]) . "', '" .
        $bd->escape_string($arrayDatosForm["nif"]) . "', '" .
        $bd->escape_string($arrayDatosForm["direccion"]) . "', '" .
        $bd->escape_string($arrayDatosForm["poblacion"]) . "', '" .
        $bd->escape_string($arrayDatosForm["provincia"]) . "', '" .
        $bd->escape_string($arrayDatosForm["cp"]) . "', " .
        $fechaSql . ", 0, '" .
        $bd->escape_string($nombreFoto) . "')";

    if (!mysqli_query($bd, $sentencia)) {
        paginaError("Error al insertar el usuario", []);
        exit;
    }

    $codUsuario = $bd->insert_id; // Código que ha generado la BD (AUTO_INCREMENT)

    // Inserto en ACLBD el nuevo usuario
    if (!$acl->anadirUsuario($arrayDatosForm["nombre"], $arrayDatosForm["nick"], $password, (int)$arrayDatosForm["rol"])) {
        mysqli_query($bd, "DELETE FROM usuarios WHERE cod_usuario = $codUsuario"); // Se borra de usuarios
        paginaError("Error al insertar el usuario en la ACL", []);
        exit;
    }

    // Guardo la foto ahora que el insert ha ido bien
    if ($hayFoto) {
        $carpeta = RUTABASE . "/imagenes/fotos";

        if (!file_exists($carpeta)) { // Si la ruta no existe se crea
            mkdir($carpeta);
        }

        move_uploaded_file($_FILES["foto"]["tmp_name"], "$carpeta/$nombreFoto");
    }

    // Voy a ver el usuario insertado
    header("Location: verUsuario.php?cod_usuario=$codUsuario");
    exit;
}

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
            "nombre" => "Nuevo Usuario"
        ]
    ];

// Dibuja la plantilla de la vista
inicioCabecera("NUEVO USUARIO");
cabecera();
finCabecera();
inicioCuerpo("NUEVO USUARIO", $barraUbi);
cuerpo($arrayDatosForm, $arrayErrores, $rolesDisponibles); // Llamo a la vista
finCuerpo();
// **********************************************************


// Vista
function cabecera() {}

// Vista
function cuerpo(array $datos, array $errores, array $roles)
{
?>
    <br>
    <h3>Nuevo Usuario.</h3>

    <form action="" method="POST" enctype="multipart/form-data">

        <!-- Nick -->
        <label for="nick">Nick:</label><br>
        <input type="text" id="nick" name="nick" value="<?php echo htmlspecialchars($datos["nick"]); ?>">
        <?php mostrarErrores($errores, "nick"); ?><br>

        <!-- Contraseña -->
        <label for="password">Contraseña:</label><br>
        <input type="password" id="password" name="password">
        <?php mostrarErrores($errores, "password"); ?><br>

        <!-- Confirmar Contraseña -->
        <label for="password2">Confirmar contraseña:</label><br>
        <input type="password" id="password2" name="password2">
        <?php mostrarErrores($errores, "password2"); ?><br>

        <!-- Rol -->
        <label for="rol">Rol:</label><br>
        <select id="rol" name="rol">

            <option value="">Selecciona un rol</option>

            <?php foreach ($roles as $codRol => $nombreRol) { ?>
                <option value="<?php echo $codRol; ?>" <?php echo ((string)$datos["rol"] === (string)$codRol) ? "selected" : ""; ?>>
                    <?php echo htmlspecialchars(mb_strtoupper($nombreRol)); ?>
                </option>
            <?php } ?>

        </select>
        <?php mostrarErrores($errores, "rol"); ?><br>

        <!-- Nombre -->
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($datos["nombre"]); ?>">
        <?php mostrarErrores($errores, "nombre"); ?><br>

        <!-- NIF -->
        <label for="nif">NIF:</label><br>
        <input type="text" id="nif" name="nif" value="<?php echo htmlspecialchars($datos["nif"]); ?>">
        <?php mostrarErrores($errores, "nif"); ?><br>

        <!-- Dirección -->
        <label for="direccion">Dirección:</label><br>
        <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($datos["direccion"]); ?>">
        <?php mostrarErrores($errores, "direccion"); ?><br>

        <!-- Población -->
        <label for="poblacion">Población:</label><br>
        <input type="text" id="poblacion" name="poblacion" value="<?php echo htmlspecialchars($datos["poblacion"]); ?>">
        <?php mostrarErrores($errores, "poblacion"); ?><br>

        <!-- Provincia -->
        <label for="provincia">Provincia:</label><br>
        <input type="text" id="provincia" name="provincia" value="<?php echo htmlspecialchars($datos["provincia"]); ?>">
        <?php mostrarErrores($errores, "provincia"); ?><br>

        <!-- Código postal -->
        <label for="cp">Código postal:</label><br>
        <input type="text" id="cp" name="cp" value="<?php echo htmlspecialchars($datos["cp"]); ?>">
        <?php mostrarErrores($errores, "cp"); ?><br>

        <!-- Fecha Nacimiento -->
        <label for="fecha_nac">Fecha de nacimiento:</label><br>
        <input type="text" id="fecha_nac" name="fecha_nac" value="<?php echo htmlspecialchars($datos["fecha_nac"]); ?>">
        <?php mostrarErrores($errores, "fecha_nac"); ?><br>

        <!-- Foto -->
        <label for="foto">Foto (opcional):</label><br>
        <input type="file" id="foto" name="foto">
        <?php mostrarErrores($errores, "foto"); ?><br>

        <br>

        <!-- Botón Añadir Usuario -->
        <button type="submit" name="anadir">Añadir Usuario</button>
        <a href="index.php">Cancelar</a>
    </form>
<?php
}

// Aqui escribiremos las funciones

// FUNCIONES

/**
 * Función que muestra los errores de un campo del formulario
 *
 * @param array $errores Array con los errores del formulario
 * @param string $campo Nombre del campo del que se muestran los errores
 *
 * @return void No devuelve nada
 */
function mostrarErrores(array $errores, string $campo): void
{
    if (isset($errores[$campo])) {
        foreach ($errores[$campo] as $error) {
            echo " <span class='error'>$error</span>";
        }
    }
}
