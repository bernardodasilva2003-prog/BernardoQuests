<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>foreach 3</title>
  </head>
  <body>
    <?php
    $palavras = ["maçã", "banana", "laranja", "uva", "abacaxi"];
    foreach($palavras as $palavra){
        $tamanho = 0;
        for($i = 0; $palavra[$i] != ""; $i++){
            $tamanho++;
        }
        print "Palavra: $palavra - Quantidade de caracteres: $tamanho<br>";
    }
    ?>
  </body>
</html>
