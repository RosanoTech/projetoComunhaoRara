<?php

$servidor = "localhost";
$usuario  = "root";
$senha = "123456";
$dbname = "db-rara";

try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$dbname;charset=utf8", $usuario, $senha);
    $pdo->exec('SET CHARACTER SET utf8');
    //echo "Conectado com sucesso";
} catch (PDOException $e) {
    die("Falha na conexão: " . $e->getMessage());
}
?>