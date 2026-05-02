<?php
require_once 'funcoes.php';

if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$transacoes = $_SESSION['transacoes'] ?? [];
$totalDespesas = calcularTotalDespesas($transacoes);
?>
<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Histórico - Gestor Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <h3 class="fw-bold mb-0">Histórico de Transações</h3>
                        <div class="d-flex gap-2">
                            <button id="btn-tema" class="btn btn-outline-secondary btn-sm">🌓 Tema</button>
                            <a href="logout.php" class="btn btn-outline-danger btn-sm">Sair</a>
                        </div>
                    </div>

                    <div class="mb-4">
                        <a href="index.php" class="btn btn-outline-primary btn-sm me-2">Painel Principal</a>
                        <a href="historico.php" class="btn btn-primary btn-sm">Ver Histórico</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Descrição</th>
                                    <th>Tipo</th>
                                    <th>Valor</th>
                                    <th>Relevância (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($transacoes)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Nenhuma transação no histórico.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($transacoes as $t): ?>
                                        <tr>
                                            <td class="fw-semibold"><?php echo $t['nome']; ?></td>
                                            <td>
                                                <span class="badge <?php echo ($t['tipo'] == 'Receita') ? 'bg-success' : 'bg-danger'; ?>">
                                                    <?php echo $t['tipo']; ?>
                                                </span>
                                            </td>
                                            <td class="<?php echo ($t['tipo'] == 'Receita') ? 'text-success fw-bold' : 'text-danger fw-bold'; ?>">
                                                <?php echo ($t['tipo'] == 'Receita' ? '+' : '-') . ' ' . formatarMoeda($t['valor']); ?>
                                            </td>
                                            <td>
                                                <?php 
                                                if ($t['tipo'] == 'Despesa') {
                                                    echo calcularPercentual($t['valor'], $totalDespesas);
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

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