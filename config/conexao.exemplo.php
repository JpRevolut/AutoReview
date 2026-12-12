<?php

$host = "192.168.100.20";
$banco = "autoreview";
$usuario = "autoreview";
$senha = "SUA_SENHA";

try {
    $conexao = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $conexao->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Erro ao conectar ao banco de dados.");
}
