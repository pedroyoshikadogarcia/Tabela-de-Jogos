<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Jogo</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Novo Jogo</h1>
        <form action="salvar.php" method="POST" onsubmit="return validarFormulario()">
            <label>Titulo:</label>
            <input type="text" name="titulo" id="titulo" require>

            <label>Gênero:</label>
            <input type="text" name="genero" id="genero" require>

            <label>Plataforma (PC, Xbox, etc):</label>
            <input type="text" name="plataforma">

            <label>Sua nota (0-10):</label>
            <input type="number" name="nota" id="nota" min="0" max="10">

            <button type="submit">Salvar Jogo</button>
            <a href="index.php">Voltar</a>
        </form>
    </div>
    <script src="script.js"></script>
</body>