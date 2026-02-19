<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $pdo = new PDO("mysql:host=localhost;dbname=atv1", "root", "");
    echo "Conectou.";
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
