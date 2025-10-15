<?php  

$linhas_de_cadastro = file("cadastros.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$funcionarios = [];

foreach ($linhas_de_cadastro as $linha_de_cadastro) {
        $dados_dos_funcionarios = explode("-", $linha_de_cadastro);

        $funcionario = [
            "id" => $dados_dos_funcionarios[0],
            "nome" => $dados_dos_funcionarios[1],
            "email" => $dados_dos_funcionarios[2],
            "departamento" => $dados_dos_funcionarios[3]
        ];

        $funcionarios[] = $funcionario;
    }

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Listagem e Exclusão de Funcionários</title>
</head>
<body>
    
<?php include_once("header.html"); ?>

    <main id="listagem">

        <table>
          <tbody>

            <thead>
              <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Departamento</th>
                <th>Ações</th>
              </tr>
            </thead>

              <?php 

              foreach($funcionarios as $funcionario) {
                echo "<tr>
                        <td>{$funcionario['id']}</td>
                        <td>{$funcionario['nome']}</td>
                        <td>{$funcionario['email']}</td>
                        <td>{$funcionario['departamento']}</td>
                        <td>
                           <form action='excluir.php' method='post'>
                              <input type='hidden' name='id' value='{$funcionario["id"]}'>
                              <button type='submit'>Excluir</button>
                           </form>
                        </td>
                      </tr>";
              }
              
              ?> 

          </tbody>

        </table>

    </main>


</body>
</html>



<!-- htmlspecialchars() -->