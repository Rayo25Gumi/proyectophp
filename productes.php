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
    <?php 
    include "includes/funcions.php";
    mostrarArrays($productos);
    ?>
</body>
</html>