<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

// Controlador

mysqli_report(MYSQLI_REPORT_OFF);

// Guardar credenciales
$user = getenv("MYSQL_USER"); // Usuario de la BD
$password = getenv("MYSQL_PASSWORD"); // Contraseña del usuario en la BD
$server = getenv("MYSQL_SERVIDOR"); // Servidor de la BD
$baseDatos = getenv("MYSQL_DATABASE"); // Nombre de la BD

// Establece una conexión a un servidor MySQL
$bd = mysqli_connect($server, $user, $password, $baseDatos);

// Compruebo si se ha establecido o no la conexión.
if (!$bd || $bd->connect_errno) {
    paginaError("No se ha podido conectar a la base de datos", []);
    exit;
}

$bd->set_charset("utf8"); // Poner UTF-8

// mysqli_query es para ejecutar las consultas
$consulta = mysqli_query($bd, "SELECT * from personas");

$filas = [];

$barraUbi =
    [
        [
            "nombre" => "Inicio",
            "enlace" => "/index.php"
        ],
        [
            "nombre" => "Acceso BD"
        ]
    ];

// Dibuja la plantilla de la vista
inicioCabecera("ACCESO BD");
cabecera();
finCabecera();
inicioCuerpo("ACCESO BD", $barraUbi);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************


//vista
function cabecera() {}

//vista
function cuerpo() // Añadir aqui las variables
{
?>
    <br>
    <h3>Acceso BD.</h3>

<?php

}

// Aqui escribiremos las funciones

// FUNCIONES
