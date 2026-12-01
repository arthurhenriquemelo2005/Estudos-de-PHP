<?php 

    require_once (__DIR__ .'/../conexao.php');
    


?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Fornecedor</title>
</head>
<body>
    
    <form action="cadastrarFornecedor.php" method="POST">
        
    
    <h1>Cadastrar Fornecedor</h1>
    
    <label for="nome">Nome</label>
    <input type="text" name="nome" id="nome" placeholder="Informe seu nome">

    <label for="telefone">Telefone</label>
    <input type="number" name="telefone" id="telefone" placeholder="(00)0000-0000">

    <label for="email">E-mail</label>
    <input type="email" name="email" id="email" placeholder="exemplo@exemplo.com">

    <label for="endereço">Endereço</label>
    <input type="text" name="endereco" id="endereco" placeholder="Informe seu endereço">
    </form>

</body>
</html>