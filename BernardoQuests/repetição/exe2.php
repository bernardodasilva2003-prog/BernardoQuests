<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercício 2</title>
  </head>
  <body>
    <form method="post">
      Digite um número: <input type="number" name="numero">
      <button type="submit">Calcular Soma</button>
    </form>

    <?php
        $numero =$_POST['numero'];
        $soma = 0;
        $contador = 1;
        while ($contador <= $numero) {
            $soma += $contador;
            $contador++;
        }
        print "A soma de 1 até $numero é: $soma<br>";
    ?>
  </body>
</html>
