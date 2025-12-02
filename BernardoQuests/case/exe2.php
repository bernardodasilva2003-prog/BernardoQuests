<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 2</title>
    </head>
    <body>
<form action = "exe2.php" method = "GET">
    <label> uma letra entre A e F: </label>
    <input type = "text" name = "letra">
    <button type= "submit"> Enviar </button>
</form>

<?php
    switch ($_REQUEST['letra']) {
        	case 'A':
          case 'a':
            echo "Excelente";
            break;
            case 'B':
            case 'b':
              echo "Bom";
            break;
            case 'C':
            case 'c':
              echo "Regular";
            break;
             case 'D':
            case 'd':
              echo "Insuficiente";
            break;
             case 'F':
            case 'f':
              echo "Reprovado";
            break;
          default:
          print "Tente novamente";
          break;
      }
    ?>
      </body>
  </html>