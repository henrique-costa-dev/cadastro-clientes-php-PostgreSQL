<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Cadastro de Clientes</h1>

    <form action="processa_cadastro.php" method="POST">

        <div class="mb-3">
            <label for="nome" class="form-label">Nome Completo</label>
            <input type="text" class="form-control" id="nome" name="nome" 
                   required 
                   maxlength="255"
                   placeholder="Seu nome completo">
            <div class="form-text">Obrigatório. Máximo 255 caracteres.</div>
        </div>

        <div class="mb-3">
            <label for="cpf" class="form-label">CPF (Apenas Números)</label>
            <input type="text" class="form-control" id="cpf" name="cpf" 
                   required 
                   pattern="[0-9]{11}" 
                   maxlength="11" 
                   title="Digite apenas os 11 números do CPF.">
            <div class="form-text">Obrigatório. Digite apenas os 11 números, sem pontos ou traços.</div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" 
                   required 
                   maxlength="255"
                   placeholder="nome@exemplo.com">
            <div class="form-text">Obrigatório. Deve ser um e-mail válido.</div>
        </div>

        <div class="mb-3">
            <label for="data_nascimento" class="form-label">Data de Nascimento</label>
            <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" 
                   required>
            <div class="form-text">Obrigatório.</div>
        </div>

        <button type="submit" class="btn btn-primary">Cadastrar Cliente</button>
        <a href="lista_clientes.php" class="btn btn-secondary">Ver Clientes Cadastrados</a>

    </form>

    <?php 
    // Exibe mensagens de sucesso ou erro que podem ser passadas pelo script PHP após o redirecionamento
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'sucesso') {
            echo '<div class="alert alert-success mt-3" role="alert">Cliente cadastrado com sucesso!</div>';
        } elseif ($_GET['status'] == 'erro') {
            echo '<div class="alert alert-danger mt-3" role="alert">Erro ao cadastrar cliente. Tente novamente.</div>';
        }
    }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>