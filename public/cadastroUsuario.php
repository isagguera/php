<?php
session_start();

require '../app/functions.php';

$dataFile = "../app/users.json";
$nUsuarios = loadJson($dataFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nome = htmlspecialchars(trim($_POST['username'])) ?? '';
    $senha = htmlspecialchars(trim($_POST['password'])) ?? '';
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    if (!isset($nome) || !isset($senha) || empty($senha)  || empty($senha)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location: fcadastroUsuario.php");
        exit;
    }


    $novo = [
        "username" => $nome,
        "password" => $senhaHash
    ];

    $nUsuarios[] = $novo;
    saveJson($dataFile, $nUsuarios);
    header("Location: formLogin.php");
    exit;
}