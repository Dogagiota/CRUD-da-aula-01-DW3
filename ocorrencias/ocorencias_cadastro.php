<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="ocorrencias_acao.php" method="post">
        <label for="nome">Nome da Ocorrência</label>
        <input type="text" name="nome" id="nome">
        <br>
        <label for="descricao">Descrição</label>
        <textarea name="descricao" id="descricao"></textarea>
        <br>
        <label for="datta">Data da Atividade</label>
        <input type="date" name="datta" id="datta">
        <br>
        <label for="coordenador">Coordenador</label>
        <input type="text" name="coordenador" id="coordenador">
        <br>
        <label for="participantes">Participantes</label>
        <input type="text" name="participantes" id="participantes">
        <br>
        <input type="submit" value="Cadastrar Ocorrência">
    </form>
</body>
</html>