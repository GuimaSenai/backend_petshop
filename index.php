<?php

require "config.php";

$rota = $_GET["rota"] ?? "teste";

function listarAnimais($con){
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarRacas($con){
    $stmt = $con->query("SELECT raca FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarEspecies($con){
    $stmt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularIdadeMedia($con){
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarServicos($con){
    $stmt = $con->query("SELECT * FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarCategorias($con){
    $stmt = $con->query("SELECT categoria FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularPreco($con){
    $stmt = $con->query("SELECT AVG(preco) AS preco_medio FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularDuracao($con){
    $stmt = $con->query("SELECT AVG(duracao) AS duracao_media FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarAnimalServicos($con){
    $stmt = $con->query("SELECT * FROM Animais INNER JOIN Servicos ON Animais.id = Servicos.animal_id");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function animaisAcimaDaMedia($con){
    $stmt = $con->query("SELECT * FROM Animais WHERE idade > (SELECT AVG(idade) FROM Animais)");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function servicosAcimaDaMedia($con){
    $stmt = $con->query("SELECT * FROM Servicos WHERE preco > (SELECT AVG(preco) FROM Servicos)");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

// ROTAS
switch ($rota){

    case "animais":
        listarAnimais($con);
        break;

    case "racas":
        listarRacas($con);
        break;

    case "especies":
        listarEspecies($con);
        break;

    case "mediaidade":
        calcularIdadeMedia($con);
        break;

    case "servicos":
        listarServicos($con);
        break;

    case "categorias":
        listarCategorias($con);
        break;

    case "mediapreco":
        calcularPreco($con);
        break;

    case "mediaduracao":
        calcularDuracao($con);
        break;

    case "animalservicos":
        listarAnimalServicos($con);
        break;

    case "animaisacimadamedia":
        animaisAcimaDaMedia($con);
        break;

    case "servicosacimadamedia":
        servicosAcimaDaMedia($con);
        break;

    default:
        echo json_encode(["erro" => "Escolha uma rota válida"]);
}

?>
