<?php
    header("content-Type: application/json; charset=utf-8");
    header("Acess-Control-Allow-Origin: *");

    $resposta = [
        "mensagem" => "Back-end respondendo com sucesso!",
        "nome" => "Gabriella",
        "sobrenome" => "Giulianette", 
        "funcao" => "estudante",
        "aniversario" => "27\12\2009"
            ];

    echo json_encode($resposta);
?>