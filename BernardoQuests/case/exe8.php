<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercício 8</title>
  </head>
      <body>
    <form action="exe8.php" method="POST">
      <label>Escolha uma cor entre Vermelho, Verde e Azul: </label>
      <input type="text" name="cor">
      <button type="submit">Enviar</button>
    </form>

    <?php
      $cor =$_REQUEST['cor'];
      switch ($cor){
        case 'Vermelho':
          echo "Você é importante!";
          break;
        case 'Verde':
          echo "Uma história que tem riscos e sacrificios, é uma história que vale a pena ser lida.";
          break;
          case 'Azul':
            echo "A fé e a esperança nos levam até a porta do céu, a caridade nos faz entrar.";
            break;
        default:
          echo "Escolha uma das cores!";
          break;
        }
    ?>
      </body>
  </html>