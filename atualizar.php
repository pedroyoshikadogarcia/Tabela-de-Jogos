<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $genero = $_POST['genero'];
    $plataforma = $_POST['plataforma'];
    $nota = $_POST['nota'];

    $sql = "UPDATE jogos SET titulo = :titulo, genero = :genero, plataforma = :plataforma, nota = :nota WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':titulo' => $titulo,
        ':genero' => $genero,
        ':plataforma' => $plataforma,
        ':nota' => $nota
    ]);

    header("Location: index.php");
    exit;
}
?>