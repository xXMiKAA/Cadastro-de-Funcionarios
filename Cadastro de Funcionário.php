<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro de Funcionários</title>
</head>
<body>

<?php include_once("header.html"); ?>
    
    <main>
        <form action="Cadastrar.php" method="post">

            <fieldset>
                <legend>Cadastrar funcionários</legend>

                <label for="codigo_funcionario">Código</label>
                <input type="text" name="codigo_funcionario" id="codigo_funcionario" placeholder="Código do funcionário" required>

                <label for="nome_funcionario">Nome</label>
                <input type="text" name="nome_funcionario" id="nome_funcionario" placeholder="Nome do funcionário" required>

                <label for="email_funcionario">Email</label>
                <input type="text" name="email_funcionario" id="email_funcionario" placeholder="Email do funcionário" required>


                <label>Departamento</label>

                <div class="input-group">
                    <input type="radio" name="departamento_do_funcionario" id="departamento_de_reliquias_e_talismas" value="Departamento de Relíquias e Talismãs">
                    <label for="departamento_de_reliquias_e_talismas">Departamento de Relíquias e Talismãs</label>
                </div>

                <div class="input-group">
                    <input type="radio" name="departamento_do_funcionario" id="nucleo_das_bruxas_e_labirintos" value="Núcleo das Bruxas e Labirintos">
                    <label for="nucleo_das_bruxas_e_labirintos">Núcleo das Bruxas e Labirintos</label>
               </div>

               <div class="input-group">
                    <input type="radio" name="departamento_do_funcionario" id="departamento_de_defesa_magica" value="Departamento de Defesa Mágica">
                    <label for="departamento_de_defesa_magica">Departamento de Defesa Mágica</label>
               </div>

               <div class="input-group">
                   <input type="radio" name="departamento_do_funcionario" id="departamento_de_estudos_magicos_avancados" value="Departamento de Estudos Mágicos Avançados">
                   <label for="departamento_de_estudos_magicos_avancados">Departamento de Estudos Mágicos Avançados</label>
               </div>

               <div class='gif'>
                  <img src="madoka magica.gif">
               </div>
               

               <button name="enviarDados" id="enviarDados" type="submit">ENVIAR</button>

            </fieldset>


        </form>
    </main>


</body>
</html>