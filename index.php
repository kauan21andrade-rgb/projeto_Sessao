<?php
session_start();

if ($_SERVER["request _method"]=="POST")
    {
        $_SESSION["usuario"]==$_POST["usuario"];
        header("location:logado.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>projeto_Sessao</title>
</head>
<body>
    <h3>Home</h3>
    <form method="POST" action="">
        <label for="usuario">Usuário:</label>
        <input type="text" name="usuario" required><br><br>
        <button type="submit">login</button>
    </form>
    
</body>
</html>