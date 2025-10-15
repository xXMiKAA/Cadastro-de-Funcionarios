<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Sucesso!</title>
</head>
<body>

<?php include_once("header.html"); ?>

    <main>
          <fieldset>
              <?php
                   echo "<h1>Funcionário cadastrado com sucesso!</h1>";
                   echo "<div class='gif'> <img src='kero.gif' alt=''> </div>"
              ?>

              <div class="btn_redirecionar">
                <button onclick="window.location.href='Cadastro de Funcionário.php'" id="voltar">Voltar</button>
                <button onclick="window.location.href='Listagem e exclusão.php'" id="ver_funcionarios">Lista de funcionários</button>
              </div>

          </fieldset>
    </main>

</body>
</html>
        