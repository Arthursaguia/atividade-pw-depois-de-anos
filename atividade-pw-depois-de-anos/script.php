<?php
$server = "localhost";
$user = "root";
$password = "root";
$database = "db_escola";

$conecta = new mysqli($server, $user, $password, $database);


if($conecta==true){
    echo"conexão realizada com sucesso!";
}
$acao = $_POST['acao'];

if($acao == "criar"){
    $sql = "CREATE TABLE escola(

        id_aluno int auto_increment primary key,
        nm_aluno varchar(45),
        nr_idade int
    )";

    $conecta ->query($sql);
    $insert = "INSERT INTO tb_escola VALUE (NULL, 'Joaquim de Melo', 69)";
        $conecta ->query($insert);
}

if ($acao == "buscar"){
    $sql = "SELECT * FROM tb_escola";
    $conecta ->query($sql);
}

if($acao=="atualizar"){
$atualizar ="UPDATE FROM tb_scola SET nm_aluno='joelma' Where id='1'";

}
if($acao=="deletar"){
$deletar = "DELETE From tb_escola where id+1";
$conecta-> query($deletar);
}

?>