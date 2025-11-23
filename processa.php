
    <?php
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$descuento = $_POST['descuento'] ?? 0;
$categoria = $_POST['categoria'] ?? '';
$nuevaCategoria = $_POST['nuevaCategoria'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';

include "includes/dades.php";
include "includes/funcions.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #4A90E2;
            font-family: Arial, sans-serif;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        label {
            font-weight: bold;
        }

        input, select {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #2C3E50;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #1A252F;
        }
    </style>
</head>
<body>
    <form action="processa.php" method="POST">
        <label>Nombre Producto</label>
        <input type="text" name="nombre" id="nombre" required>
        <label>Precio en Euros</label>
        <input type="number" name="precio" id="precio" required min="1">
        <label>% Descuento (opcional)</label>
        <input type="number" name="descuento" id="descuento" min="0">
        <label>Categoria</label>
        <select name="categoria" id="categoria">
            <?php mostrarCategorias(); ?>
            <option>otra (escribir abajo)</option>
        </select>
        <label>Nueva categoria (opcional)</label>
        <input type="text" name="nuevaCategoria" id="nuevaCategoria">
        <label>Cantidad</label>
        <input type="number" name="cantidad" id="cantidad" required min="1">
        <button type="submit">Enviar</button>
    </form>
    <?php anadirProductos($productos, $nombre, $precio, $descuento, $categoria, $nuevaCategoria, $cantidad) ?>
</body>
</html>