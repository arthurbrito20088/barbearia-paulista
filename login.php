<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cortes do Paulista - Acesso Restrito</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container" style="max-width: 400px;">
    <h1>Acesso Restrito</h1>
    <p class="subtitle">Área exclusiva para gerenciamento da agenda</p>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alert alert-error">❌ Usuário ou senha incorretos!</div>
    <?php endif; ?>

    <form action="autentica.php" method="POST">
        <div class="form-group">
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required placeholder="Digite seu usuário">
        </div>

        <div class="form-group">
            <label for="senha">Senha:</label>
            <div style="position: relative; display: flex; align-items: center;">
                <input type="password" id="senha" name="senha" required placeholder="Digite sua senha" style="padding-right: 40px;">
                
                <a href="javascript:void(0);" id="toggle-senha" style="position: absolute; right: 10px; display: flex; align-items: center; text-decoration: none; opacity: 0.6; transition: 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.6'">
                    <img id="icone-olho" src="https://img.icons8.com/material-rounded/20/f59e0b/invisible.png" alt="Mostrar Senha" style="width: 20px; height: 20px;">
                </a>
            </div>
        </div>

        <button type="submit">Entrar no Painel</button>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const campoSenha = document.getElementById("senha");
    const botaoToggle = document.getElementById("toggle-senha");
    const iconeOlho = document.getElementById("icone-olho");

    const iconeOcultar = "https://img.icons8.com/material-rounded/20/f59e0b/invisible.png";
    const iconeMostrar = "https://img.icons8.com/?size=20&id=KJa1vG6vZTIQ&format=png&color=f59e0b";

    botaoToggle.addEventListener("click", function() {
        if (campoSenha.type === "password") {
            campoSenha.type = "text";
            iconeOlho.src = iconeMostrar;
        } else {
            campoSenha.type = "password";
            iconeOlho.src = iconeOcultar;
        }
    });
});
</script>

</body>
</html>