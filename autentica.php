<?php
session_start();
require_once 'config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);

    try {
        // Verifica no banco usando a criptografia hash SHA2 de 256 bits
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND senha = SHA2(:senha, 256)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':senha', $senha);
        $stmt->execute();

        $user = $stmt->fetch();

        if ($user) {
            // Cria a sessão de segurança
            $_SESSION['barbeiro_logado'] = $user['usuario'];
            header("Location: painel.php");
            exit;
        } else {
            header("Location: login.php?erro=1");
            exit;
        }
    } catch (PDOException $e) {
        die("Erro no sistema: " . $e->getMessage());
    }
} else {
    header("Location: login.php");
    exit;
}