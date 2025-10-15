<?php 

If(isset($_POST['id'])) {

    $id_para_excluir = $_POST['id'];

    $linhas_de_cadastro = file('cadastros.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $cadastro = fopen('cadastros.txt', 'w');

    foreach($linhas_de_cadastro as $linha_de_cadastro) {

        $dados = explode('-', $linha_de_cadastro);

        if ($dados[0] != $id_para_excluir ) {
           fwrite($cadastro, $dados[0] . '-' . $dados[1] . '-' . $dados[2] . '-' . $dados[3] . "\n");
        }
    }
    
    header("Location: Listagem e exclusão.php");
}

?>