<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercicio 7</title>
  </head>
  <body>
    <?php
      $dia = date("N");
      if ($dia == 6 || $dia == 7) {
        print "Hoje é fim de semana";
      } else {
        print "Hoje é dia útil";
      }
    ?>
  </body>
</html>
