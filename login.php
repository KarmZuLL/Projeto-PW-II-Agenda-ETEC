<?php
session_start();
include("conexao.php");

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    // Consulta no banco
    $sql = "SELECT * FROM usuarios WHERE email = ? AND senha = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email, $senha);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($usuario = mysqli_fetch_assoc($resultado)) {
        // Criar sessão
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['tipo'] = $usuario['tipo'];

        // Debug (se quiser ver antes de redirecionar)
        // echo "Login OK! Usuário: " . $_SESSION['nome'] . " | ID: " . $_SESSION['id_usuario'];
        // exit();

        // Redireciona para agenda
        header("Location: agenda.php");
        exit();
    } else {
        // Caso não encontre usuário
        echo "<p style='color:red;'>Email ou senha incorretos!</p>";
        echo "<a href='login.html'>Tentar novamente</a>";
    }
} else {
    // Caso alguém tente acessar login.php direto pela URL
    header("Location: login.html");
    exit();
}
?>
