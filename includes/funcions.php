<?php
include "dades.php";
function anadirUsuarios(&$usuarios, $nombre, $mail, $tipos_usuario) { 
    if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    echo "<div class='respuesta'>El formato del correo es invaliado</div> ";
    return;}
    if(!comprobarVacio($nombre)){
    echo "<div class='respuesta'>El campo no puede estar vacio</div> ";
    return;
    }

    if (usuarioExiste($usuarios,$mail)) {
        echo "<div class='respuesta'>El usuario ya existe</div>";
        return;
    }
    $usuarios[] = [
        "nombre" => $nombre,
        "mail" => $mail,
        "tipos_usuario" => $tipos_usuario
    ];
    echo "<div class='respuesta'>Usuario añadido correctamente</div>";
    mostrarArrays($usuarios);
}
function usuarioExiste($usuarios, $mail) {
    foreach ($usuarios as $usuario) {
        if ($usuario['mail'] == $mail) {
            return true; 
        }
    }
    return false; 
}

function mostrarArrays($arrays){
    echo "<table class='respuesta'>";
    echo "<tr>";
    foreach (array_keys($arrays[0]) as $columna) {
        echo "<th>" . $columna . "</th>";
    }
    echo "</tr>";
    foreach ($arrays as $fila) {
        echo "<tr>";
        foreach ($fila as $valor) {
            echo "<td>" . $valor . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";}

function comprobarVacio($campo) {
    $campo = trim($campo);
    if ($campo === "" || empty($campo)) {
        return false;
    }
    return true;
}

function mostrarCategorias(){
    global $productos;
    $categorias = [];
        foreach ($productos as $producto) {
        $categorias[] = $producto['categoria'];
    }

    foreach ($categorias as $categoria)
        echo "<option name='categoria' class='respuesta'>" . $categoria . "</option>";
}

function calcularDescuento($precio, $descuento){
    if (!is_numeric($descuento)) {
        return $precio; 
    }

    $precioFinal = $precio - ($precio * $descuento / 100);
    return $precioFinal;
}

function combprobarCategoria($categoria, $nuevaCategoria) {
    switch (true) {

        case empty($categoria) && empty($nuevaCategoria):
            echo "<div class='respuesta'>Error: Debes seleccionar o crear una categoría.</div>";
            return false;
            
        case !empty($categoria) && !empty($nuevaCategoria):
            echo "<div class='respuesta'>Error: Debes elegir solo una categoría, no ambas.</div>";
            return false;
            
        case !empty($categoria) && empty($nuevaCategoria):
            return $categoria;

        case empty($categoria) && !empty($nuevaCategoria):
            return $nuevaCategoria;
    }
}

function respuestaCantidad($cantidad) {
    $mensaje = "";
    switch (true) {
        case $cantidad >= 10 && $cantidad < 30:
            $mensaje = "Queda poco stock.";
            break;
        case $cantidad >= 30 && $cantidad < 70:
            $mensaje = "Stock suficiente.";
            break;
        case $cantidad >= 70 && $cantidad <= 99:
            $mensaje = "Stock alto.";
            break;
        case $cantidad > 99:
            $mensaje = "Te has pasado del máximo permitido.";
            break;
        default:
            $mensaje = "Cantidad inválida.";
            break;
    }
    return "<div class='respuesta'>{$mensaje}</div>";
}

function anadirProductos(&$productos, $nombre, $precio, $descuento, $categoria, $nuevaCategoria, $cantidad) {
    $categoriaFinal = combprobarCategoria($categoria, $nuevaCategoria);
    $precioFinal = calcularDescuento($precio, $descuento);
    $mensaje = respuestaCantidad($cantidad);
    if ($categoriaFinal === false) {
    return;
}
    if ($mensaje == "Cantidad inválida.")
        return;

    $productos[] = [
        "nombre" => $nombre,
        "precio" => $precioFinal,
        "descuento" => $descuento,
        "categoria" => $categoriaFinal,
        "cantidad" => $cantidad,
        "mensaje" => $mensaje
    ];
    mostrarArrays($productos);

}



?>
