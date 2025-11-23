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
</body>
</html>