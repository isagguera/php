<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro</title>
    <link rel="stylesheet" href="../css/formlogin.css">
</head>
<body>
    <h1> Cadastre-se </h1>
    <form action="cadastroUsuario.php" method='post'>
        <input type="text" name='username' placeholder='usuario'><br><br>
        <input type="password" name='password' placeholder='senha'><br><br>
        <input type="submit" value='cadastrar'><br><br>
    </form>

</body>
</html>