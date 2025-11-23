<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Principal</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #4A90E2;
            font-family: Arial, sans-serif;
        }
        .menu {
            background-color: white;
            padding: 30px 40px;
            border-radius: 15px;
            text-align: center;
            color: #1c1b1bff;
        }
        .menu ul {
            list-style: none;
            padding: 0;
        }
        .menu ul li {
            margin: 15px 0;
        }
        .menu a {
            text-decoration: none;
            color: #4A90E2;
            font-weight: bold;
            font-size: 18px;
            transition: color 0.3s, transform 0.2s;
        }
        .menu a:hover {
            color: #2C6EB4;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="menu">
        <h2>Menú Principal</h2>
        <ul>
            <li><a href="registre.php">Añadir Usuarios</a></li>
            <li><a href="productes.php">Lista Produtos</a></li>
            <li><a href="formulari.php">Formulari</a></li>
        </ul>
    </div>
</body>
</html>