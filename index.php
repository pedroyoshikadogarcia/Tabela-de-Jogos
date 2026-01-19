<?php
require 'db.php';
$sql = "SELECT * FROM jogos";
$stmt = $pdo->query($sql);
$jogos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minha Biblioteca</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Meus Jogos Zerados 🕹️</h1>
        <a href="adicionar.php" class="btn">Adicionar Novo Jogo</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Gênero</th>
                    <th>Plataforma</th>
                    <th>Nota</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jogos as $jogo): ?>
                <tr>
                    <td><?= $jogo['id']; ?></td>
                    <td><?= $jogo['titulo']; ?></td>
                    <td><?= $jogo['genero']; ?></td>
                    <td><?= $jogo['plataforma']; ?></td>
                    <td><?= $jogo['nota']; ?>/10</td>
        
                    <td> 
                        <a href="editar.php?id=<?= $jogo['id']; ?>">Editar ✏️</a>
                        <a href="excluir.php?id=<?= $jogo['id']; ?>" onclick="return confirm('Tem certeza?');">Excluir 🗑️</a>
                    </td>
        
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="script.js"></script>
</body>
</html>