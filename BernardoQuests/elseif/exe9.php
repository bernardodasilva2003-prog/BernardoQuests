<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercicio 9</title>
  </head>
  <body>
    <form method="post">
      Palavra 1: <input type="text" name="p1"><br>
      Palavra 2: <input type="text" name="p2"><br>
      <button type="submit">Comparar</button>
    </form>

    <?php
      $p1 = $_POST['p1'];
      $p2 = $_POST['p2'];
      if ($p1 == $p2) {
        print "As palavras são iguais";
      } else {
        $t1 = strlen($p1);
        $t2 = strlen($p2);
        if ($t1 > $t2) {
          print "A primeira palavra é maior";
        } elseif ($t2 > $t1) {
          print "A segunda palavra é maior";
        } else {
          print "As palavras têm o mesmo tamanho";
        }
      }
    ?>
  </body>
</html>
