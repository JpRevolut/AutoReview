<?php

// Carrega as configurações privadas do banco de dados.
$config = require '/var/www/autoreview-config/database.php';

$host = $config['host'];
$porta = $config['porta'];
$banco = $config['banco'];
$usuario = $config['usuario'];
$senha = $config['senha'];

try {
    $opcoes = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ];

    // Utiliza TLS quando a conexão for em nuvem.
    if (!empty($config['ssl'])) {
        $opcoes[PDO::MYSQL_ATTR_SSL_CA] =
            '/etc/ssl/certs/ca-certificates.crt';

        $opcoes[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }

    $conexao = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        $opcoes
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    die("Erro ao conectar com o banco de dados.");
}