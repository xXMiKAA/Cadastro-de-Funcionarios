<?php 

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["enviarDados"])) {

    $id = $_POST["codigo_funcionario"];
    $nome = $_POST["nome_funcionario"];
    $email = $_POST["email_funcionario"];
    $departamento = $_POST["departamento_do_funcionario"];
    
    $cadastros = fopen("cadastros.txt", "a+");

    if(!$cadastros){
        die("Erro ao abrir arquivo");
    }
    
    fwrite($cadastros, $id . "-" . $nome . "-" . $email . "-" . $departamento . "\n" );
    fclose($cadastros);
    header("Location: sucesso.php");
} 

?>



