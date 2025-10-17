<?php

namespace App\Controllers;

use App\Models\Teste;

class TesteController
{
    private $testeModel;

    public function __construct(Teste $testeModel)
    {
        $this->testeModel = $testeModel;
    }

    public function store($nome, $email, $telefone)
    {
        try {
            $this->testeModel->create($nome, $email, $telefone);
            return "Registro criado com sucesso!";
        } catch (\Exception $e) {
            return "Erro: " . $e->getMessage();
        }
    }

    public function index()
    {
        return $this->testeModel->findAll();
    }
}