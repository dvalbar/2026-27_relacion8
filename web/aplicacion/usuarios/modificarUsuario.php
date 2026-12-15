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

$nickUsuario = $usuario["nick"]; // El nick no se puede modificar
$fotoActual = $usuario["foto"]; // Foto que tiene ahora (vacía si no tiene)

// Enlace con ACLBD a través del nick
$codAclUsuario = $acl->getCodUsuario($nickUsuario);
$rolActual = ($codAclUsuario !== false) ? $acl->getUsuarioRole($codAclUsuario) : "";
$rolesDisponibles = $acl->dameRoles();

// =======================================================================================

// Array con errores del formulario principal
$arrayErrores = [];

// Array con datos para mantener lo escrito en el formulario (al principio, los de la BD)
$arrayDatosForm = [
    "nombre" => $usuario["nombre"],
    "nif" => $usuario["nif"],
    "direccion" => $usuario["direccion"],
    "poblacion" => $usuario["poblacion"],
    "provincia" => $usuario["provincia"],
    "cp" => $usuario["cp"],
    // La fecha se muestra como dd/mm/aaaa (vacía si es NULL)
    "fecha_nac" => $usuario["fecha_nacimiento"] !== null ? date("d/m/Y", strtotime($usuario["fecha_nacimiento"])) : "",
    "rol" => $rolActual !== false ? $rolActual : "",
];

// Fecha en formato de la BD (aaaa-mm-dd), vacía si no se indica
$fechaBD = "";

// Foto: nombre nuevo con el que se guarda y si se ha subido o no
$nombreFoto = "";
$hayFoto = false;

// Estado del formulario específico de cambio de contraseña
$erroresPass = [];
$mensajePass = "";

// Controlador - Cambio de contraseña en ACLBD
if (isset($_POST["cambiar_pass"])) {
    $passNueva = $_POST["nueva_pass"] ?? "";
    $passConf = $_POST["conf_pass"] ?? "";

    if ($passNueva === "") {
        $erroresPass[] = "La nueva contraseña no puede estar vacía";
    } else if (mb_strlen($passNueva) < 4) {
        $erroresPass[] = "La contraseña debe tener al menos 4 caracteres";
    }

    if ($passNueva !== $passConf) {
        $erroresPass[] = "Las contraseñas no coinciden";
    }

    if (empty($erroresPass)) {
        if ($codAclUsuario === false || !$acl->setContrasenia($codAclUsuario, $passNueva)) {
            paginaError("No se ha podido actualizar la contraseña en la ACL", []);
            exit;
        }
        $mensajePass = "Contraseña actualizada correctamente.";
    }
}

// Controlador - Modificar datos del usuario
if (isset($_POST["modificar"])) {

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

    // Rol
    $rolPost = $_POST["rol"] ?? "";
    if ($rolPost === "" || filter_var($rolPost, FILTER_VALIDATE_INT) === false || !$acl->existeRole((int)$rolPost)) {
        $arrayErrores["rol"][] = "Debes seleccionar un rol válido";
    } else {
        $arrayDatosForm["rol"] = (int)$rolPost;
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

    // Foto nueva (opcional): si no se sube, se queda la que tenía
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
            $extension = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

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

// =================
// MODIFICAR USUARIO
// =================

// Si no hay errores en el formulario, $correcto será true
$correcto = isset($_POST["modificar"]) && empty($arrayErrores);

if ($correcto) {
    // Si no hay fecha se guarda NULL
    $fechaSql = $fechaBD === "" ? "NULL" : "'" . $bd->escape_string($fechaBD) . "'";

    // Si se ha subido foto nueva se guarda su nombre, si no se deja la que tenía
    $fotoGuardar = $hayFoto ? $nombreFoto : $fotoActual;

    // Sentencia UPDATE
    $sentencia = "UPDATE usuarios SET " .
        "nombre = '" . $bd->escape_string($arrayDatosForm["nombre"]) . "', " .
        "nif = '" . $bd->escape_string($arrayDatosForm["nif"]) . "', " .
        "direccion = '" . $bd->escape_string($arrayDatosForm["direccion"]) . "', " .
        "poblacion = '" . $bd->escape_string($arrayDatosForm["poblacion"]) . "', " .
        "provincia = '" . $bd->escape_string($arrayDatosForm["provincia"]) . "', " .
        "cp = '" . $bd->escape_string($arrayDatosForm["cp"]) . "', " .
        "fecha_nacimiento = $fechaSql, " .
        "foto = '" . $bd->escape_string($fotoGuardar) . "' " .
        "WHERE cod_usuario = $codUsuario";

    if (!mysqli_query($bd, $sentencia)) {
        paginaError("Error al modificar el usuario", []);
        exit;
    }

    // Sincronizo nombre y rol en ACLBD
    if ($codAclUsuario !== false) {
        $acl->setNombre($codAclUsuario, $arrayDatosForm["nombre"]);
        $acl->setUsuarioRole($codAclUsuario, (int)$arrayDatosForm["rol"]);
    }

    // Guardo la foto nueva ahora que el update ha ido bien
    if ($hayFoto) {
        $carpeta = RUTABASE . "/imagenes/fotos";

        if (!file_exists($carpeta)) { // Si la ruta no existe se crea
            mkdir($carpeta);
        }

        // Guardar en la ruta de las fotos
        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], "$carpeta/$nombreFoto")) {
            paginaError("No se ha podido guardar la foto", []);
            exit;
        }
    }

    // Voy a ver el usuario modificado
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
            "nombre" => "Modificar Usuario"
        ]
    ];

// Foto que se muestra (la de por defecto si no tiene)
$fotoMostrar = $fotoActual !== "" ? $fotoActual : "default_pfp.jpg";

// Dibuja la plantilla de la vista
inicioCabecera("MODIFICAR USUARIO");
cabecera();
finCabecera();
inicioCuerpo("MODIFICAR USUARIO", $barraUbi);
cuerpo($arrayDatosForm, $arrayErrores, $nickUsuario, $fotoMostrar, $codUsuario, $rolesDisponibles, $erroresPass, $mensajePass); // Llamo a la vista
finCuerpo();
// **********************************************************


// Vista
function cabecera() {}

// Vista
function cuerpo(array $datos, array $errores, string $nick, string $foto, int $codUsuario, array $roles, array $erroresPass, string $mensajePass)
{
?>
    <br>
    <h3>Modificar Usuario.</h3>

    <!-- Formulario para modificar un usuario -->
    <form action="" method="POST" enctype="multipart/form-data">

        <!-- Nick -->
        <label for="nick">Nick (No se puede modificar):</label><br>
        <input type="text" id="nick" value="<?php echo htmlspecialchars($nick); ?>" readonly><br>

        <!-- Nombre -->
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($datos["nombre"]); ?>">
        <?php mostrarErrores($errores, "nombre"); ?><br>

        <!-- Roles -->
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
        <label>Foto actual:</label><br>
        <img src="/imagenes/fotos/<?php echo htmlspecialchars($foto); ?>" alt="Foto" width="120"><br>

        <label for="foto">Nueva foto (opcional):</label><br>
        <input type="file" id="foto" name="foto">
        <?php mostrarErrores($errores, "foto"); ?><br>

        <br>

        <button type="submit" name="modificar">Modificar Usuario</button>
        <a href="verUsuario.php?cod_usuario=<?php echo $codUsuario; ?>">Cancelar</a>
        &emsp;
        <a href="index.php">Volver a la tabla</a>
    </form>

    <br>
    <hr>

    <h4>Cambiar contraseña</h4>

    <!-- Formulario para cambiar la contraseña de un usuario creado -->
    <form action="" method="POST">
        <!-- Nueva contraseña -->
        <label for="nueva_pass">Nueva contraseña:</label><br>
        <input type="password" id="nueva_pass" name="nueva_pass"><br>

        <!-- Confirmar nueva contraseña -->
        <label for="conf_pass">Confirmar contraseña:</label><br>
        <input type="password" id="conf_pass" name="conf_pass"><br>

        <?php foreach ($erroresPass as $err) { ?>
            <span class='error'><?php echo htmlspecialchars($err); ?></span><br>
        <?php } ?>

        <?php if ($mensajePass !== "") { ?>
            <p><?php echo htmlspecialchars($mensajePass); ?></p>
        <?php } ?>

        <br>

        <button type="submit" name="cambiar_pass">Cambiar contraseña</button>
    </form>
<?php
}

// Aqui escribiremos las funciones

// FUNCIONES

/**
 * Función que muestra los errores de un campo del formulario
 * @param array $errores Array con los errores del formulario
 * @param string $campo Nombre del campo del que se muestran los errores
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
