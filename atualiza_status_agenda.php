<?php
session_start();

// area do barbeiro so ele pode 
if (!isset($_SESSION['barbeiro_logado'])) {
    http_response_code(403);
    echo "Não autorizado";
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    require_once 'config/conexao.php';
    $id = $_GET['id'];
    $status = $_GET['status']; // marca como concluido ou cancelado'

    // Garante que só vão injetar os status certos no banco
    if ($status !== 'Concluido' && $status !== 'Cancelado') {
        echo "Status inválido";
        exit;
    }

    try {
        $sql = "UPDATE agendamentos SET status = :status WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        echo "sucesso";
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Erro: " . $e->getMessage();
        exit;
    }
}

echo "Dados incompletos";
exit;