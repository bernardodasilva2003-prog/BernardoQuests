<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 1</title>
    </head>
    <body>
<form action = "exe1.php" method = "GET">
    Entre dia da semana em número
    <input type = "number" name = "dia" min = "1" max ="7">
    <button = "submit"> Enviar </button>
</form>

<?php
    switch ($_REQUEST['dia']) {
        	case 1 :
          print "Segunda-Feira";
          break;
          case 2 :
          print "Terça-Feira";
          break;
          case 3 :
          print "Quarta-Feira";
          break;
          case 4 :
          print "Quinta-Feira";
          break;
          case 5 :
          print "Sexta-Feira";
          break;
          case 6 :
          print "Sábado";
          break;
          case 7 :
          print"Domingo";
          break;
          default:
          print "Numero incorreto, digite um n° de 1 a 7";
          break;
      }
    ?>
      </body>
  </html>