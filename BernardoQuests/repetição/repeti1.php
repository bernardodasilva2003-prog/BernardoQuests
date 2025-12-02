<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercício 1</title>
  </head>
  <body>
    <form method="post">
      Tente adivinhar o número secreto (1 a 10):
      <input type="number" name="numero">
      <button type="submit">Enviar</button>
    </form>
    <?php
    $secreto = 7;
    $numero = $_POST['numero'];
    do {
        if ($numero != $secreto) {
            print "Você errou o número secreto!<br>";
            break;
        }
    } while ($numero != $secreto);
    if ($numero == $secreto) {
        print "Parabéns! Você acertou o número secreto: $secreto<br>";
    }
    ?>
  </body>
</html>
