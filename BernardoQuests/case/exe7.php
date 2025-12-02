<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercício 7</title>
  </head>
  <body>
    <form action="exe7.php" method="GET">
      <label>Digite uma letra:</label>
      <input type="text" name="letra">
      <button type=" submit ">Enviar</button>
    </form>

    <?php
        $letra = $_GET['letra'];
        switch (strtoupper($letra)) {
          case 'A':
          case 'E':
          case 'I':
          case 'O':
          case 'U':
            print "Vogal";
            break;
          default:
            print "Consoante";
            break;
        }
    ?>
  </body>
</html>
