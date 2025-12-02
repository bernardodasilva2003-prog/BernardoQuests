<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercicio 8</title>
  </head>
  <body>
    <form method="post">
      Digite um ano:
      <input type="number" name="ano">
      <button type="submit">Verificar</button>
    </form>

    <?php
      $ano = $_POST['ano'];
      if ($ano) {
        if (date("L", strtotime("$ano-01-01")) == 1) {
          print "O ano $ano é bissexto";
        } else {
          print "O ano $ano não é bissexto";
        }
      }
    ?>
  </body>
</html>
