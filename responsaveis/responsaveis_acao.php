<?php
    $nome = isset($_POST['nome'])?$_POST['nome']:'';
    $ligacao = isset($_POST['ligacao'])?$_POST['ligacao']:'';
    $numero = isset($_POST['numero'])?$_POST['numero']:'';
    $email = isset($_POST['email'])?$_POST['email']:'';
    $aluno = isset($_POST['aluno'])?$_POST['aluno']:'';
    if ($nome != '' && $email != ''){
        //definicao de constantes para conexao com o banco de dados
        define('USUARIO', 'root');
        define('SENHA', '');
        define('HOST', 'localhost');
        define('porta', '3306');
        define('bd', 'escola');
        define('dsn', 'mysql:host=' . HOST . ';port=' . porta . ';dbname=' . bd);
        //conexao com o banco de dados
        $conexao = new PDO(dsn, USUARIO, SENHA);
        //montar sql
        $sql = 'INSERT INTO responsaveis (nome, ligacao, numero, email, aluno) values (:nome, :ligacao, :numero, :email, :aluno)';
        //preparar comando pra executar no banco de dados
        $comando = $conexao->prepare($sql);
        $comando->bindValue(':nome', "$nome");
        $comando->bindValue(':ligacao', "$ligacao");
        $comando->bindValue(':numero', "$numero");
        $comando->bindValue(':email', "$email");
        $comando->bindValue(':aluno', "$aluno");
        //executar o comando
        if ($comando->execute())
            echo 'dados inseridos com sucesso   <button type="button"><a href="responsaveis_cadastro.php">Voltar</a></button>';
            
        else 
            echo 'erro ao inserir dados ao banco de dados    <button type="button"><a href="responsaveis_cadastro.php">Voltar</a></button>';
    }
    else 
        echo 'informe um valor válido   <button type="button"><a href="responsaveis_cadastro.php">Voltar</a></button>';