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
            "nombre" => "Nuevo Usuario"
        ]
    ];

// Dibuja la plantilla de la vista
inicioCabecera("NUEVO USUARIO");
cabecera();
finCabecera();
inicioCuerpo("NUEVO USUARIO", $barraUbi);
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
    <h3>Nuevo Usuario.</h3>

    <form action="" method="POST">
        <input type="text" placeholder="Nick" name="nick"><br>

        <input type="text" placeholder="Nombre" name="nombre"><br>

        <input type="text" placeholder="Nif" name="nif"><br>

        <input type="text" placeholder="Dirección" name="direccion"><br>

        <input type="text" placeholder="Población" name="poblacion"><br>

        <input type="text" placeholder="Provincia" name="provincia"><br>

        <input type="text" placeholder="CP" name="cp"><br>

        <input type="text" placeholder="Fecha Nacimiento" name="fecha_nac"><br>

        <input type="text" placeholder="Borrado" name="borrado"><br>

        <input type="text" placeholder="Foto" name="foto"><br>

        <br>

        <button type="submit" name="anadir">Añadir Usuario</button>
    </form>
<?php
}

// Aqui escribiremos las funciones

// FUNCIONES
