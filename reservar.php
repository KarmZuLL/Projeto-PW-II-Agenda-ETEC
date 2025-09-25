<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_sala = $_POST['id_sala'];
    $data = $_POST['data'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fim = $_POST['hora_fim'];
    $id_usuario = $_SESSION['id_usuario'];

    // Verifica se já existe reserva para a sala nesse horário
    $sql = "SELECT * FROM reservas 
            WHERE id_sala = ? AND data_reserva = ? 
            AND ((hora_inicio < ? AND hora_fim > ?) OR (hora_inicio < ? AND hora_fim > ?))";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssss", $id_sala, $data, $hora_fim, $hora_inicio, $hora_inicio, $hora_fim);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) == 0) {
        // Inserir reserva
        $sql = "INSERT INTO reservas (id_sala, id_usuario, data_reserva, hora_inicio, hora_fim, status) 
                VALUES (?, ?, ?, ?, ?, 'pendente')";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iisss", $id_sala, $id_usuario, $data, $hora_inicio, $hora_fim);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "Reserva solicitada com sucesso! (Status: pendente)";
        } else {
            echo "Erro ao salvar a reserva.";
        }
    } else {
        echo "Esse horário já está reservado para essa sala!";
    }
}
?>
