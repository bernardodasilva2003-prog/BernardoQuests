<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>For 2</title>
  </head>
  <body>
    <form method="post">
      Digite um número:
      <input type="number" name="numero">
      <button type="submit">Enviar</button>
    </form>

    <?php
    $numero = 0;
    if ($_POST['numero']);
    $fatorial = 1;
    for ($i = 1; $i <= $numero; $i++) {
        $fatorial *= $i;
    }
    if ($numero > 0)
      print "O fatorial de $numero é $fatorial<br>";
    ?>
  </body>
</html>
