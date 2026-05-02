<?php
require_once 'funcoes.php';

if (isset($_SESSION['logado'])) {
    header('Location: index.php');
    exit;
}

$usuario_valido = "admin";
$senha_hash_valido = password_hash("123456", PASSWORD_DEFAULT); 
$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($usuario === $usuario_valido && password_verify($senha, $senha_hash_valido)) {
        $_SESSION['logado'] = true;
        header('Location: index.php');
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Login - Gestor Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h3 class="fw-bold mb-0">Gestor Financeiro</h3>
                            <button id="btn-tema" class="btn btn-sm btn-outline-secondary">🌓 Tema</button>
                        </div>
                        
                        <p class="text-muted mb-4" style="font-size: 0.9rem;">Entre com suas credenciais</p>
                        
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger py-2 text-center" style="font-size: 0.85rem;"><?php echo $erro; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Usuário</label>
                                <input type="text" name="usuario" class="form-control" placeholder="admin" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Senha</label>
                                <input type="password" name="senha" class="form-control" placeholder="123456" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold">Entrar</button>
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