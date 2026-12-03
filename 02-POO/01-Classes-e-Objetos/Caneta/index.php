<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classes e Objetos</title>
</head>
<body>
    
    <?php 
        require_once 'caneta.php';

        $c1 = new Caneta;
        $c1 -> cor = "Azul";
        $c1 -> ponta = 0.1;
        $c1 -> tampada = true;
     
       
        $c1 -> rabiscar();

        print_r($c1);

        echo "<br>";

        $c2 = new Caneta;

        $c2 -> cor = "Vermelha";
        $c2 -> ponta = 0.5;
        $c2 -> tampada = true;
        $c2 -> destampar();
        $c2 -> rabiscar();

        print_r($c2);

    ?>

</body>
</html>