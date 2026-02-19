<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="responsaveis_acao.php" method="post">
        <label for="nome">Nome do Responsável</label>
        <input type="text" name="nome" id="nome">
        <br>
        <label for="ligacao">Ligação</label>
        <input type="text" name="ligacao" id="ligacao">
        <br>
        <label for="numero">Número de Telefone</label>
        <input type="text" name="numero" id="numero">
        <br>
        <label for="email">Email</label>
        <input type="email" name="email" id="email">
        <br>
        <label for="aluno">Aluno</label>
        <input type="text" name="aluno" id="aluno">
        <br>
        <input type="submit" value="Cadastrar Responsável">
    </form>
</body>
</html>