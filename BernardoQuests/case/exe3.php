<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 3</title>
    </head>
    <body>
<form action = "exe3.php" method = "GET">
    Entre dia da semana em número
    <input type = "number" name = "mes" min = "1" max ="12">
    <button type = "submit"> Enviar </button>
</form>


<?php
    switch ($_REQUEST['mes']) {
        case 1:
            echo "Janeiro";
        break;
        case 2:
          echo "Fevereiro";
        break;
         case 3:
         echo "Março";
        break;
         case 4:
         echo "Abril";
         break;
         case 5:
         echo "Maio";
         break;
          case 6:
         echo "Junho";
         break;
         case 7:
         echo "Julho";
         break;
        case 8:
         echo "Agosto";
         break;
         case 9:
         echo "Setembro";
         break;
        case 10:
         echo "Outubro";
         break;
        case 11:
         echo "Novembro";
         break;
        case 12:
         echo "Dezembro";
         break;
          default:
          print "Tente novamente";
          break;
      }
    ?>
      </body>
  </html>