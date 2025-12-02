<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercício 2</title>
  </head>
  <body>
    <form method="post">
      Digite a senha:
      <input type="number" name="senha">
      <button type="submit">Enviar</button>
    </form>

    <?php
    $senhaCorreta = 1234;
    $senha = $_POST['senha'];
    do {
        if ($senha != $senhaCorreta) {
            print "Senha incorreta!<br>";
            break;
        }
    } while ($senha != $senhaCorreta);
    if ($senha == $senhaCorreta && $senha != "") {
        print "Senha correta! Acesso permitido.<br>";
    }
    ?>
  </body>
</html>
