
    <?php
$nombre = $_POST['nombre'];
$mail = $_POST['mail'];
$tipo_usuario = $_POST['tipo_usuario'];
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
    flex-direction: column;
    align-items: center;
    background-color: #4A90E2;
    font-family: Arial, sans-serif;
    padding-top: 50px;
    gap: 20px;
}

    form {
        display: flex;
        flex-direction: column;
        gap: 15px;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        width: 300px;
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

.respuesta {
    margin-top: 20px;
    padding: 20px;
    width: 300px;
    background-color: white; 
    color: #2C3E50; 
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}
</style>

</head>
<body>
    <form action="processa_registre.php" method="POST">
        <label>Nombre</label>
        <input type="text" name="nombre" id="nombre">
        <label>Mail</label>
        <input type="text" name="mail" id="mail">
        <label>Tipo de usuario</label>
        <select name="tipo_usuario" id="tipo_usuario">
            <option value="admin">Administrador</option>
            <option value="cliente">Cliente</option>
        </select>
        <button type="submit">Enviar</button>
    </form>
    <?php 
    anadirUsuarios($usuarios, $nombre, $mail, $tipo_usuario); 
    ?>
</body>
</html>