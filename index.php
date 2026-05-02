<?php
require_once 'funcoes.php';

if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_transacao'])) {
    $nome = trim($_POST['nome'] ?? '');
    $valor = (float)($_POST['valor'] ?? 0);
    $tipo = $_POST['tipo'] ?? 'Receita';

    if (!empty($nome) && $valor > 0) {
        $_SESSION['transacoes'][] = [
            'nome' => $nome,
            'valor' => $valor,
            'tipo' => $tipo
        ];
    }
    header('Location: index.php');
    exit;
}

if (isset($_POST['limpar'])) {
    $_SESSION['transacoes'] = [];
    header('Location: index.php');
    exit;
}

$saldoAtual = calcularSaldo($_SESSION['transacoes']);
$classeSaldo = ($saldoAtual >= 0) ? 'text-success' : 'text-danger';
?>
<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestor Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <h2 class="h4 mb-0 fw-bold">Painel Financeiro</h2>
                        <div class="d-flex gap-2">
                            <button id="btn-tema" class="btn btn-outline-secondary btn-sm">🌓 Tema</button>
                            <a href="logout.php" class="btn btn-outline-danger btn-sm">Sair</a>
                        </div>
                    </div>

                    <div class="mb-4">
                        <a href="index.php" class="btn btn-primary btn-sm me-2">Dashboard</a>
                        <a href="historico.php" class="btn btn-outline-primary btn-sm">Ver Histórico</a>
                    </div>

                    <div class="text-center my-4 py-3 bg-body border rounded">
                        <span class="text-muted text-uppercase small">Saldo Disponível</span>
                        <h1 class="display-5 fw-bold <?php echo $classeSaldo; ?>">
                            <?php echo formatarMoeda($saldoAtual); ?>
                        </h1>
                    </div>

                    <div class="card bg-body-secondary border-0 mb-3">
                        <div class="card-body">
                            <h5 class="card-title mb-3 fw-bold">Nova Operação</h5>
                            <form method="POST">
                                <div class="row g-2">
                                    <div class="col-md-5">
                                        <input type="text" name="nome" class="form-control" placeholder="Ex: Salário, Mercado" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" name="valor" class="form-control" placeholder="R$ 0,00" required>
                                    </div>
                                    <div class="col-md-4">
                                        <select name="tipo" class="form-select">
                                            <option value="Receita">Receita (+)</option>
                                            <option value="Despesa">Despesa (-)</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" name="add_transacao" class="btn btn-success w-100 mt-3 fw-bold">Registrar</button>
                            </form>
                        </div>
                    </div>

                    <form method="POST" class="text-center mt-4">
                        <button type="submit" name="limpar" onclick="return confirm('Tem certeza que deseja zerar os dados?')" class="btn btn-link text-danger btn-sm text-decoration-none">
                            Zerar Sistema e Recomeçar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const botaoTema = document.getElementById('btn-tema');
    const html = document.documentElement;

    const temaSalvo = localStorage.getItem('tema') || 'light';
    html.setAttribute('data-bs-theme', temaSalvo);

    botaoTema.addEventListener('click', () => {
        const novoTema = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', novoTema);
        localStorage.setItem('tema', novoTema);
    });
</script>

</body>
</html>