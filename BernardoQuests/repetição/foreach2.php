<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>foreach 2</title>
  </head>
  <body>
    <?php
      $alunos = [
        "João" => 8.5,
        "Maria" => 9,
        "Pedro" => 7.5,
        "Ana" => 10
      ];
      foreach($alunos as $nome => $nota){
          print "Aluno: $nome - Nota: $nota<br>";
      }
    ?>
  </body>
</html>
