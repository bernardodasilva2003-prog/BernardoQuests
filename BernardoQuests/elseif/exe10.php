<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercicio 10</title>
  </head>
  <body>
    <?php
      $hora = date("H");
      if ($hora >= 6 && $hora <= 11) {
        print "Bom dia";
      } elseif ($hora >= 12 && $hora <= 17) {
        print "Boa tarde";
      } elseif ($hora >= 18 && $hora <= 23) {
        print "Boa noite";
      } else {
        print "Madrugada";
      }
    ?>
  </body>
</html>
