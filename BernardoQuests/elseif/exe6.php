<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercicio 6</title>
  </head>
  <body>
    <form method="post">
      Usuário: <input type="text" name="usuario"><br>
      Senha: <input type="password" name="senha"><br>
      <button type="submit">Entrar</button>
    </form>

    <?php
      $usuario = $_POST['usuario'];
      $senha = $_POST['senha'];
      if ($usuario == "admin" && $senha == "1234") {
        print "Acesso permitido";
      } else {
        print "Acesso negado";
      }
    ?>
  </body>
</html>
