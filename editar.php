<?php
require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM jogos WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$jogo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$jogo) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Jogo</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
        <h1>Editar Jogo ✏️</h1>
        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?= $jogo['id']; ?>">

            <label>Título:</label>
            <input type="text" name="titulo" value="<?= $jogo['titulo']; ?>" required>

            <label>Gênero:</label>
            <input type="text" name="genero" value="<?= $jogo['genero']; ?>">

            <label>Plataforma:</label>
            <input type="text" name="plataforma" value="<?= $jogo['plataforma']; ?>">

            <label>Nota:</label>
            <input type="number" name="nota" value="<?= $jogo['nota']; ?>" min="0" max="10">

            <button type="submit">Atualizar</button>
            <a href="index.php">Cancelar</a>
        </form>
    </div>
</body>
</html>