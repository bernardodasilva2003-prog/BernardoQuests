<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 5</title>
    </head>
    <body>
<ul>
    <li><a href="?pag=cadastrar">Cadastrar Usuário</a></li>
    <li><a href="?pag=listar">Listar Usuário</a></li>
    <li><a href="?pag=sair">Sair</a></li>
</ul>
<?php
$pagina = $_REQUEST['pag'] ?? '';
switch ($pagina) {
    case 'cadastrar':
        echo "Cadastro do Usuário";
        break;
    case 'listar':
        echo "Lista de Usuários";
        break;
    case 'sair':
        echo "Sair da página";
        break;
    default:
        echo "Bem-vindo! Escolha uma opção acima.";
        break;
    }
  ?>

      </body>
  </html>