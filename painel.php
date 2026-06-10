<?php
session_start();

// se nao estiver logado, joga pra tela de login
if (!isset($_SESSION['barbeiro_logado'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/conexao.php';

// onde marca a data
if (isset($_GET['data']) && !empty($_GET['data'])) {
    $data_filtro = $_GET['data'];
} else {
    $data_filtro = date('Y-m-d');
}

try {
    // Busca os agendamentos cruzando com a tabela de serviços para pegar o preço e o nome do serviço
    $sql = "SELECT a.*, s.nome AS servico_nome, s.preco 
            FROM agendamentos a
            JOIN servicos s ON a.servico_id = s.id
            WHERE a.data_agendada = :data
            ORDER BY a.horario_agendado ASC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':data', $data_filtro);
    $stmt->execute();
    $agendamentos = $stmt->fetchAll();

    // Calcula o faturamento total estimado para aquele dia
    $faturamento_total = 0;
    foreach ($agendamentos as $ag) {
        if ($ag['status'] !== 'Cancelado') {
            $faturamento_total += $ag['preco'];
        }
    }

} catch (PDOException $e) {
    die("Erro ao carregar o painel: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Controle - Cortes do Paulista</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="header-painel">
    <div>
        <h1>Painel Cortes do Paulista</h1>
        <p>Olá, admin! Gerencie seus clientes e horários.</p>
    </div>
    <a href="logout.php" class="btn-sair">Sair do Painel</a>
</div>

<div class="grid-topo">
    <div class="card-info">
        <h3>Agendamentos para o Dia</h3>
        <p><?php echo count($agendamentos); ?></p>
    </div>
    <div class="card-info">
        <h3>Faturamento Estimado</h3>
        <p id="faturamento-valor" class="faturamento-valor">R$ <?php echo number_format($faturamento_total, 2, ',', '.'); ?></p>
    </div>
</div>

<div class="filtro-box">
    <label style="font-weight: bold;">Visualizar agenda do dia:</label>
    <form method="GET" action="painel.php" id="form-filtro" style="display: flex; align-items: center; gap: 10px;">
        <input type="date" name="data" value="<?php echo $data_filtro; ?>" onchange="document.getElementById('form-filtro').submit();">
        <?php if ($data_filtro !== date('Y-m-d')): ?>
            <a href="painel.php" style="color: var(--gold); font-size: 0.9rem; font-weight: bold; text-decoration: underline;">Voltar para Hoje</a>
        <?php endif; ?>
    </form>
</div>

<div style="overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Horário</th>
                <th>Cliente</th>
                <th>Telefone</th>
                <th>Serviço</th>
                <th>Preço</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($agendamentos)): ?>
                <tr>
                    <td colspan="7" class="sem-agenda">Nenhum agendamento para este dia.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($agendamentos as $ag): ?>
                    <tr id="linha-<?php echo $ag['id']; ?>" data-preco="<?php echo $ag['preco']; ?>">
                        <td style="font-weight: bold; color: var(--gold);"><?php echo substr($ag['horario_agendado'], 0, 5); ?></td>
                        <td><?php echo htmlspecialchars($ag['cliente_nome']); ?></td>
                        <td><?php echo htmlspecialchars($ag['cliente_telefone']); ?></td>
                        <td><?php echo htmlspecialchars($ag['servico_nome']); ?></td>
                        <td>R$ <?php echo number_format($ag['preco'], 2, ',', '.'); ?></td>
                        <td>
                            <span id="badge-<?php echo $ag['id']; ?>" class="status-badge status-<?php echo $ag['status']; ?>">
                                <?php echo $ag['status']; ?>
                            </span>
                        </td>
                        <td>
                            <div id="acoes-<?php echo $ag['id']; ?>">
                                <?php if ($ag['status'] == 'Agendado'): ?>
                                    <button class="btn-acao btn-concluir" data-id="<?php echo $ag['id']; ?>" data-acao="Concluido">Concluir</button>
                                    <button class="btn-acao btn-cancelar" data-id="<?php echo $ag['id']; ?>" data-acao="Cancelado">Cancelar</button>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 0.85rem;">Fechado</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const botoes = document.querySelectorAll(".btn-acao");

    botoes.forEach(botao => {
        botao.addEventListener("click", function() {
            const idAgendamento = this.getAttribute("data-id");
            const acao = this.getAttribute("data-acao");
            const badge = document.getElementById("badge-" + idAgendamento);
            const containerAcoes = document.getElementById("acoes-" + idAgendamento);
            
            const linha = document.getElementById("linha-" + idAgendamento);
            
            let precoServico = parseFloat(linha.getAttribute("data-preco"));
            if (isNaN(precoServico)) precoServico = 0;

            fetch("atualiza_status_agenda.php?id=" + idAgendamento + "&status=" + acao)
                .then(response => response.text())
                .then(dados => {
                    if (dados.trim() === "sucesso") {
                        badge.className = "status-badge status-" + acao;
                        badge.textContent = acao;

                        if (acao === "Cancelado") {
                            const elementoFaturamento = document.getElementById("faturamento-valor");
                            if (elementoFaturamento) {
                                let textoLimpo = elementoFaturamento.textContent.replace(/[^\d,.-]/g, '').trim();
                                textoLimpo = textoLimpo.replace(/\./g, '').replace(',', '.');
                                
                                let faturamentoAtual = parseFloat(textoLimpo);
                                if (isNaN(faturamentoAtual)) faturamentoAtual = 0;
                                
                                let novoFaturamento = faturamentoAtual - precoServico;
                                if (novoFaturamento < 0) novoFaturamento = 0;

                                elementoFaturamento.textContent = novoFaturamento.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                            }
                        }

                        containerAcoes.innerHTML = '<span style="color: var(--text-muted); font-size: 0.85rem;">Fechado</span>';
                    } else {
                        alert("Erro ao atualizar o status do agendamento.");
                    }
                });
        });
    });
});
</script>

</body>
</html>