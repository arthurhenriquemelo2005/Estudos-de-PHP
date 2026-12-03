<?php 

    class Caneta{
        var $modelo;
        var $cor;
        var $ponta;
        var $carga;
        var $tampada;

        function rabiscar(){

        if($this -> tampada == true){
            echo "<p>ERRO: Eu não posso rabiscar</p>";
            } else {

                echo "<p>Posso Rabiscar</p>";
            }
        
        }

        function tampar(){
            $this -> tampada = true;
        }

        function destampar(){
            $this -> tampada = false;
        }

        //Testando a função para realmente ver se eu entendi
        function metadinha(){
            echo "<p>Se decida meu filho</p>";
        }
    }

?>