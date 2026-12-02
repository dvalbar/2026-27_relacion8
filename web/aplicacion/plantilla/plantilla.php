<?php

function paginaError($mensaje, $barraUbi)
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera("ERROR DE PERMISOS");
    finCabecera();
    inicioCuerpo("ERROR DE PERMISOS");
    echo "<br />\n";
    echo $mensaje;
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php'>← Volver a inicio</a>\n"; // Enlace para poder volver a inicio

    finCuerpo();
}

function inicioCabecera($titulo)
{
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">

        <!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame
        Remove this if you use the .htaccess -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">

        <meta name="viewport" content="width=device-width; initial-scale=1.0">

        <!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
        <link rel="shortcut icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
    <?php
}

function finCabecera()
{
    ?>
    </head>
<?php
}

function inicioCuerpo(string $cabecera, array $barraUbi = []) // $barraUbi es un array
{
    global $acceso;

?>

    <body>
        <div id="documento">

            <header>
                <a href="../../index.php"><img class="logo" src="../../imagenes/logo.png" alt=""></a>
                <h1 id="titulo"><?php echo $cabecera; ?></h1>
            </header>

            <!-- Iniciar sesión -->
            <div id="barraLogin">
                <!-- Si hemos iniciado sesión aparece el Usuario y un enlace para cerrar la sesión -->
                <?php if ($acceso->hayUsuario()) { ?>
                    Usuario: <?php echo htmlspecialchars($acceso->getNombre()); ?>
                    | <a href="/aplicacion/acceso/loggout.php">Cerrar sesión</a>
                <?php } else { ?>
                    <!-- Si no hemos iniciado sesión aparece el enlace para iniciar sesión -->
                    <a href="/aplicacion/acceso/login.php">Iniciar sesión</a>
                <?php } ?>
            </div>

            <!-- Barra Menú -->
            <!-- Depende de los permisos del usuario verá o no algunas páginas -->
            <div id="barraMenu">
                <ul>
                    <!-- Inicio la puede ver cualquier persona (incluso si no se ha iniciado sesión) -->
                    <li><a href="/index.php">Inicio</a></li>

                    <!-- Cualquier usuario validado puede entrar en estas páginas -->
                    <?php if ($acceso->hayUsuario()) { ?>
                        <li><a href="/aplicacion/personalizar/index.php">Página Principal</a></li>
                        <li><a href="/aplicacion/texto/verTextos.php">Textos</a></li>
                    <?php } ?>

                    <!-- Solo si tiene el permiso 1 puede ir a personalizar -->
                    <?php if ($acceso->puedePermiso(1)) { ?>
                        <li><a href="/aplicacion/personalizar/personalizar.php">Personalizar Página</a></li>
                    <?php } ?>

                    <!-- Relación 9 -->
                    <!-- Solo si se ha iniciado sesión con un usuario con permiso 2 -->
                    <?php if ($acceso->puedePermiso(2)) { ?>
                        <li><a href="/aplicacion/usuarios/index.php">Tabla Usuarios</a></li>
                    <?php } ?>
                </ul>
            </div>

            <h4>Barra Ubicación</h4>
            <div id="barraUbi">
                <?php
                if (isset($barraUbi)) {
                    $primero = true;

                    foreach ($barraUbi as $value) {
                        if (isset($value["nombre"])) {
                            if (!$primero) {
                                if (isset($value["adicional"])) {
                                    echo $value["adicional"];
                                } else {
                                    echo "&nbsp;>>&nbsp;";
                                }
                            }

                            if (isset($value["enlace"]) && $value["enlace"]) {
                                echo "<a href='" . $value["enlace"] . "'>";
                            }

                            echo $value["nombre"];

                            if (isset($value["enlace"]) && $value["enlace"]) {
                                echo "</a>";
                            }

                            $primero = false;
                        }
                    }
                }

                ?>
            </div>

            <div>
            <?php
        }

        function finCuerpo()
        {
            ?>
                <br />
                <br />
            </div>
            <footer>
                <hr width="90%" />
                <div>
                    &copy; Copyright by David Valverde Barea
                </div>
            </footer>
        </div>
    </body>

    </html>
<?php
        }
