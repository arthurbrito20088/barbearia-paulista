<?php
require_once 'config/conexao.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // coleta os dados
    $nome = trim($_POST['nome']);
    $telefone = trim($_POST['telefone']);
    $servico_id = $_POST['servico'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];

    // verificando so pra nao enviar vazio
    if (empty($nome) || empty($telefone) || empty($servico_id) || empty($data) || empty($horario)) {
        header("Location: index.php?erro=Por favor, preencha todos os campos.");
        exit;
    }

    // --- VALIDAÇÃO EXTRA DO ANO (Evita erro 1525 no MySQL) ---
    // Quebra a data no formato YYYY-MM-DD para verificar o ano
    $partes_data = explode('-', $data);
    $ano_digitado = $partes_data[0];

    // limite até 2030
    if (strlen($ano_digitado) !== 4 || (int)$ano_digitado > 2030) {
        header("Location: index.php?erro=Data inválida. Por favor, escolha uma data correta com o ano de 4 dígitos.");
        exit;
    }


    // verificacao de numeros no campo de nome ou caracteres especiais
    if (!preg_match("/^[A-Za-zāēīōūÁÉÍÓÚâêîôûÂÊÎÔÛãõÃÕçÇ\s]+$/", $nome)) {
        header("Location: index.php?erro=O nome deve conter apenas letras, sem números ou símbolos.");
        exit;
    }

    try {
        // Conta quantos agendamentos ativos já existem para a MESMA data e MESMO horário
        $sql_check = "SELECT COUNT(*) FROM agendamentos 
                      WHERE data_agendada = :data 
                      AND horario_agendado = :horario 
                      AND status = 'Agendado'";
        
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->bindParam(':data', $data);
        $stmt_check->bindParam(':horario', $horario);
        $stmt_check->execute();
        
        $horario_ocupado = $stmt_check->fetchColumn();

        if ($horario_ocupado > 0) {
            // Se o horário já estiver pego, joga o erro na URL e para a execução
            header("Location: index.php?erro=Este horário já foi preenchido por outro cliente. Escolha outro!");
            exit;
        }

        // --- GRAVAÇÃO NO BANCO ---
        // Se passou pela validação, insere o novo agendamento
        $sql_insert = "INSERT INTO agendamentos (cliente_nome, cliente_telefone, servico_id, data_agendada, horario_agendado) 
                       VALUES (:nome, :telefone, :servico_id, :data, :horario)";
        
        $stmt_insert = $pdo->prepare($sql_insert);
        $stmt_insert->bindParam(':nome', $nome);
        $stmt_insert->bindParam(':telefone', $telefone);
        $stmt_insert->bindParam(':servico_id', $servico_id);
        $stmt_insert->bindParam(':data', $data);
        $stmt_insert->bindParam(':horario', $horario);
        
        $stmt_insert->execute();

        // Redireciona com sucesso!
        header("Location: index.php?sucesso=1");
        exit;

    } catch (PDOException $e) {
        // Caso aconteça algum erro de banco de dados
        header("Location: index.php?erro=Erro no sistema: " . $e->getMessage());
        exit;
    }
} else {
    // se tentar acessar o arquivo direto pela url, volta para a tela inicial
    header("Location: index.php");
    exit;
}