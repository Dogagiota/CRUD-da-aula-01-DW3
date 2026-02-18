<?php
        $nome = isset($_POST['nome'])?$_POST['nome']:'';
        $email = isset($_POST['email'])?$_POST['email']:'';
        $email = isset($_POST['matricula'])?$_POST['matricula']:'';
        $email = isset($_POST['senha'])?$_POST['senha']:'';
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
            $sql = 'INSERT INTO aluno (nome, email) values (:nome, :email)';
            //preparar comando pra executar no banco de dados
            $comando = $conexao->prepare($sql);
            $comando->bindValue(':nome', "$nome");
            $comando->bindValue(':email', "$email");
            $comando->bindValue(':matricula', "$matricula");
            $comando->bindValue(':senha', "$senha");
            //executar o comando
            if ($comando->execute())
                echo 'dados inseridos com sucesso   <button type="button"><a href="index.html">Voltar</a></button>';
            else 
                echo 'erro ao inserir dados ao banco de dados    <button type="button"><a href="index.html">Voltar</a></button>';
        }
        else 
            echo 'informe um valor válido   <button type="button"><a href="index.html">Voltar</a></button>';