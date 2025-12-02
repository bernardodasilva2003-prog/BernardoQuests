<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercício 3</title>
  </head>
  <body>

    <form method="post">
      Digite um número: <input type="number" name="numero">
      <button type="submit">Mostrar Tabuada</button>
    </form>

    <?php

        $numero = $_POST['numero'];
        $contador = 1;
        while ($contador <= 10) {
            $resultado = $numero * $contador;
            print "$numero x $contador = $resultado<br>";
            $contador++;
        }
    ?>
  </body>
</html>
