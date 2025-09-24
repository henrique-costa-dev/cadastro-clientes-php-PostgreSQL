<?php
// lista_clientes.php

require_once 'config.php';

$clientes = []; // Array para armazenar os clientes

try {
    // 1. Conexão com o Banco de Dados
    $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Consulta SQL
    $sql = "SELECT id, nome_completo, cpf, email, data_nascimento FROM clientes ORDER BY nome_completo ASC";
    
    // Prepara e executa a consulta
    $stmt = $pdo->query($sql);
    
    // Pega todos os resultados como um array associativo
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erro = "Erro ao listar clientes: " . $e->getMessage();
}

$pdo = null; // Encerra a conexão
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Clientes Cadastrados</h1>

    <?php if (isset($erro)): ?>
        <div class="alert alert-danger" role="alert"><?php echo $erro; ?></div>
    <?php elseif (empty($clientes)): ?>
        <div class="alert alert-info" role="alert">Nenhum cliente cadastrado ainda.</div>
    <?php else: ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome Completo</th>
                    <th>CPF</th>
                    <th>E-mail</th>
                    <th>Data de Nascimento</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['nome_completo']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['cpf']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($cliente['data_nascimento'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="cadastro.php" class="btn btn-primary">Voltar ao Cadastro</a>
</div>
</body>
</html>