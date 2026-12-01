<?php 

    $env = parse_ini_file(dirname(__DIR__) . ".env");

    $servidor = 'localhost';
    $nome = 'estoque';
    $usuario = 'root';
    $senha = 'admin';

    try{

    $pdo = new PDO(
        "mysql:host=$servidor;dbname=$nome;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo -> setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO:: FETCH_ASSOC);

    } catch(PDOException $e){
        echo "Erro na conxão" .$e ->getMessage();
    }


?>