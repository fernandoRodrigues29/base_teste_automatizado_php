<?php

namespace App\Models;

use PDO;

class Teste
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->createTable();
    }

    private function createTable()
    {
        $sql = "CREATE TABLE IF NOT EXISTS teste (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            telefone TEXT
        )";
        $this->pdo->exec($sql);
    }

    public function create($nome, $email, $telefone)
    {
        $sql = "INSERT INTO teste (nome, email, telefone) VALUES (:nome, :email, :telefone)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':telefone' => $telefone
        ]);
    }

    public function findAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM teste");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}