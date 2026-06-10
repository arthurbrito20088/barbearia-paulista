<?php
// Puxa a conexão com o banco para listar os serviços no formulário
require_once 'config/conexao.php';

try {
    $stmt = $pdo->query("SELECT * FROM servicos");
    $servicos = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erro ao carregar serviços: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbearia Cortes do Paulista - Agendamento</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const telInput = document.getElementById("telefone");

    telInput.addEventListener("input", function(e) {
        let x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,5})(\d{0,4})/);
        e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
    });
});
</script>

<body>

<div class="container">
    <h1>Cortes do Paulista</h1>
    <p class="subtitle">Reserve seu horário em poucos segundos</p>

    <?php if (isset($_GET['sucesso'])): ?>
        <div class="alert alert-success">✅ Agendamento realizado com sucesso!</div>
    <?php endif; ?>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alert alert-error">❌ <?php echo htmlspecialchars($_GET['erro']); ?></div>
    <?php endif; ?>

    <form action="processa_agendamento.php" method="POST">
        <div class="form-group">
            <label for="nome">Seu Nome:</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: João Silva" pattern="^[A-Za-Za-yA-YáéíóúÁÉÍÓÚâêîôûÂÊÎÔÛãõÃÕçÇ\s]{3,}$" title="O nome deve conter apenas letras e ter no mínimo 3 caracteres." required>
        </div>

        <div class="form-group">
            <label for="telefone">Seu Celular/WhatsApp:</label>
            <input type="tel" id="telefone" name="telefone" placeholder="Ex: (11) 99999-9999" required>
        </div>

        <div class="form-group">
            <label for="servico">Escolha o Serviço:</label>
            <select id="servico" name="servico" required>
                <option value="">Selecione um serviço...</option>
                <?php foreach ($servicos as $s): ?>
                    <option value="<?php echo $s['id']; ?>">
                        <?php echo $s['nome']; ?> - R$ <?php echo number_format($s['preco'], 2, ',', '.'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="data">Escolha o Dia:</label>
            <input type="date" id="data" name="data" min="<?php echo date('Y-m-d'); ?>" max="2030-12-31" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label for="horario">Escolha o Horário:</label>
            <select id="horario" name="horario" required>
                <option value="">Selecione o horário...</option>
                <option value="09:00">09:00</option>
                <option value="10:00">10:00</option>
                <option value="11:00">11:00</option>
                <option value="13:00">13:00</option>
                <option value="14:00">14:00</option>
                <option value="15:00">15:00</option>
                <option value="16:00">16:00</option>
                <option value="17:00">17:00</option>
                <option value="18:00">18:00</option>
            </select>
        </div>

        <button type="submit">Confirmar Agendamento</button>
    </form>
</div>

</body>
</html>