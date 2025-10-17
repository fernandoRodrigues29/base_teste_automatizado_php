<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TesteController;
use App\Models\Teste;

// Configuração do SQLite
$pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Instanciando model e controller
$testeModel = new Teste($pdo);
$testeController = new TesteController($testeModel);

// Exemplo de uso
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    echo $testeController->store($nome, $email, $telefone);
}

// Listar todos os registros
$registros = $testeController->index();
foreach ($registros as $registro) {
    echo "ID: {$registro['id']}, Nome: {$registro['nome']}, Email: {$registro['email']}, Telefone: {$registro['telefone']}<br>";
}
?>