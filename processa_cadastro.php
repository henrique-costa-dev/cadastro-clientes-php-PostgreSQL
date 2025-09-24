<?php
// processa_cadastro.php

// 1. Inclui o arquivo de configuração
require_once 'config.php';

// CORREÇÃO: Redireciona para o arquivo de formulário correto (cadastro.php)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.php");
    exit();
}

// 2. Coleta e sanitiza os dados do formulário
$nome = trim($_POST['nome']);
$cpf = trim($_POST['cpf']); 
$email = trim($_POST['email']);
$data_nascimento = $_POST['data_nascimento'];

// Validação simples
if (empty($nome) || empty($cpf) || empty($email) || empty($data_nascimento)) {
    // CORREÇÃO: Redireciona para o arquivo de formulário correto (cadastro.php)
    header("Location: cadastro.php?status=erro&msg=Campos obrigatórios não preenchidos.");
    exit();
}

// 3. Conexão com o Banco de Dados (PostgreSQL via PDO)
try {
    // String de Conexão (DSN - Data Source Name)
    $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
    
    // Cria uma nova instância PDO
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    
    // Configura o PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 4. Preparação e Execução da Instrução SQL
    $sql = "INSERT INTO clientes (nome_completo, cpf, email, data_nascimento) VALUES (:nome, :cpf, :email, :data_nascimento)";
    $stmt = $pdo->prepare($sql);
    
    // Faz o bind dos valores
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':data_nascimento', $data_nascimento);
    
    // Executa a instrução
    $stmt->execute();

    // 5. Encerramento
    $stmt = null;
    $pdo = null;

    // CORREÇÃO: Redirecionamento em caso de sucesso para o arquivo correto
    header("Location: cadastro.php?status=sucesso");
    exit();

} catch (PDOException $e) {
    // Redirecionamento em caso de erro para o arquivo correto
    // Passa a mensagem de erro da exceção para debug
    header("Location: cadastro.php?status=erro&msg=" . urlencode($e->getMessage()));
    exit();
}