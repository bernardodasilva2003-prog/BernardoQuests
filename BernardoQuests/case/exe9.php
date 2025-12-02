<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 9</title>
    </head>
    <body>
<form action = "exe9.php" method = "GET">
    <label> Digite a nota </label>
    <input type = "number" name = "nota">
    <button  type= "submit"> Enviar </button>
</form>
  <?php
  $nota=$_REQUEST['nota'];
    switch ($nota) {
      case '10':
        echo "PERFEITO";
        break;
        case '9':
         case '8':
          echo "Muito bom";
          break;
        case '7':
        case '6':
            echo "Aprovado";
            break;
        case '5':
        case '4':
          echo "Recuperação";
          break;
       case '3':
      case '2':
        case'1':
          echo "Reprovado";
          break;
      default:
          echo "Procure a coordenação.";
        break;

    }
    ?>
      </body>
  </html>