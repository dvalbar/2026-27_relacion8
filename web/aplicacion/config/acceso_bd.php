<?php

// Credenciales de .env
$servidor  = getenv("MYSQL_SERVIDOR");
$usuario   = getenv("MYSQL_USER");
$password  = getenv("MYSQL_PASSWORD");
$baseDatos = getenv("MYSQL_DATABASE");

/**
 * Abre la conexión con la base de datos usando las credenciales del .env
 * Si falla, muestra la página de error y termina.
 *
 * @return mysqli Conexión abierta con charset utf8
 */
function conectarBD(): mysqli
{
    mysqli_report(MYSQLI_REPORT_OFF);

    // Credenciales de .env
    $servidor  = getenv("MYSQL_SERVIDOR");
    $usuario   = getenv("MYSQL_USER");
    $password  = getenv("MYSQL_PASSWORD");
    $baseDatos = getenv("MYSQL_DATABASE");

    $bd = @mysqli_connect($servidor, $usuario, $password, $baseDatos);

    if (!$bd || $bd->connect_errno) {
        paginaError("No se ha podido conectar a la base de datos", []);
        exit;
    }

    $bd->set_charset("utf8");

    return $bd;
}
