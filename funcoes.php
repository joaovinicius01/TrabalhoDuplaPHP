<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['transacoes'])) {
    $_SESSION['transacoes'] = [];
}

function calcularSaldo(array $transacoes): float {
    $saldo = 0.0;
    foreach ($transacoes as $t) {
        if ($t['tipo'] === 'Receita') {
            $saldo += $t['valor'];
        } else {
            $saldo -= $t['valor'];
        }
    }
    return $saldo;
}

function calcularTotalDespesas(array $transacoes): float {
    $total = 0.0;
    foreach ($transacoes as $t) {
        if ($t['tipo'] === 'Despesa') {
            $total += $t['valor'];
        }
    }
    return $total;
}

function formatarMoeda(float $valor): string {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function calcularPercentual(float $valorDespesa, float $totalDespesas): string {
    if ($totalDespesas <= 0) return '0%';
    $percentual = ($valorDespesa / $totalDespesas) * 100;
    return number_format($percentual, 1, ',', '.') . '%';
}