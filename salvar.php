<?php

require 'db.php';

$titulo = $_POST['titulo'];
$genero = $_POST['genero'];
$plataforma = $_POST['plataforma'];
$nota = $_POST['nota'];

$sql = "INSERT INTO jogos (titulo, genero, plataforma, nota) VALUES (:titulo, :genero, :plataforma, :nota)";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':titulo' => $titulo,
    ':genero' => $genero,
    ':plataforma' => $plataforma,
    ':nota' => $nota
]);

header("Location: index.php");
exit;
?>