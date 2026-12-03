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
cuerpo(); // Llamo a la vista
finCuerpo();
// **********************************************************


// Vista
function cabecera() {}

// Vista
function cuerpo() // Añadir aqui las variables
{
?>
    <br>
    <h3>Borrar Usuario.</h3>

<?php
}

// Aqui escribiremos las funciones

// FUNCIONES
