<?php
    $nome = isset($_POST['nome'])?$_POST['nome']:'';
    $descricao = isset($_POST['descricao'])?$_POST['descricao']:'';
    $datta = isset($_POST['datta'])?$_POST['datta']:'';
    $coordenador = isset($_POST['coordenador'])?$_POST['coordenador']:'';
    $participantes = isset($_POST['participantes'])?$_POST['participantes']:'';
    if ($nome != '' && $descricao != ''){
        //definicao de constantes para conexao com o banco de dados
        define('USUARIO', 'root');
        define('SENHA', '');
        define('HOST', 'localhost');
        define('PORTA', '3306');
        define('DB', 'atv1');
        define('DSN', 'mysql:host=' . HOST . ';port=' . PORTA . ';dbname=' . DB);
        //conexao com o banco de dados
        $conexao = new PDO(DSN, USUARIO, SENHA);
        //montar sql
        $sql = 'INSERT INTO ocorrencias (nome, descricao, datta, coordenador, participantes) values (:nome, :descricao, :datta, :coordenador, :participantes)';
        //preparar comando pra executar no banco de dados
        $comando = $conexao->prepare($sql);
        $comando->bindValue(':nome', "$nome");
        $comando->bindValue(':descricao', "$descricao");
        $comando->bindValue(':datta', "$datta");
        $comando->bindValue(':coordenador', "$coordenador");
        $comando->bindValue(':participantes', "$participantes");
        //executar o comando
        if ($comando->execute())
            echo 'dados inseridos com sucesso   <button type="button"><a href="ocorrencias_cadastro.php">Voltar</a></button>';
            
        else 
            echo 'erro ao inserir dados ao banco de dados    <button type="button"><a href="ocorrencias_cadastro.php">Voltar</a></button>';
    }
    else 
        echo 'informe um valor válido   <button type="button"><a href="ocorrencias_cadastro.php">Voltar</a></button>';