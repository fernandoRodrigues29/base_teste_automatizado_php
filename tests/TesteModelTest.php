<?php

namespace Tests;

use App\Models\Teste;
use PHPUnit\Framework\TestCase;

class TesteModelTest extends TestCase
{
    private $pdo;
    private $testeModel;

    protected function setUp(): void
    {
        // Configura o banco SQLite em memória para testes
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->testeModel = new Teste($this->pdo);
    }

    public function testCreateInsertsRecord()
    {
        // Dados de teste
        $nome = "João Silva";
        $email = "joao@example.com";
        $telefone = "123456789";

        // Executa o método create
        $result = $this->testeModel->create($nome, $email, $telefone);

        // Verifica se a inserção foi bem-sucedida
        $this->assertTrue($result);

        // Verifica se o registro foi realmente inserido
        $stmt = $this->pdo->query("SELECT * FROM teste WHERE email = 'joao@example.com'");
        $record = $stmt->fetch(\PDO::FETCH_ASSOC);

        $this->assertNotFalse($record);
        $this->assertEquals($nome, $record['nome']);
        $this->assertEquals($email, $record['email']);
        $this->assertEquals($telefone, $record['telefone']);
    }

    protected function tearDown(): void
    {
        // Limpa o banco após cada teste
        $this->pdo = null;
    }
}