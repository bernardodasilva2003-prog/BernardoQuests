<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercício 3</title>
  </head>
  <body>
    <form method="post">
      Digite um número para contagem regressiva:
      <input type="number" name="numero">
      <button type="submit">Iniciar</button>
    </form>

    <?php
    $numero = $_POST['numero'];
    do {
        print $numero . " ";
        $numero--;
    } while ($numero >= 0 && $numero != "");
    ?>
  </body>
</html>
