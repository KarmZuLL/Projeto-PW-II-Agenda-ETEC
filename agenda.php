<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$data = isset($_GET['data']) ? $_GET['data'] : date("Y-m-d");

$sql = "SELECT r.id, s.nome_sala, u.nome AS usuario, r.hora_inicio, r.hora_fim, r.status
        FROM reservas r
        JOIN salas s ON r.id_sala = s.id
        JOIN usuarios u ON r.id_usuario = u.id
        WHERE r.data_reserva = ?
        ORDER BY r.hora_inicio";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $data);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agenda do dia <?php echo $data; ?></title>
</head>
<body>
    <h2>Agenda - <?php echo $data; ?></h2>
    <form method="GET" action="">
        <label>Selecionar data:</label>
        <input type="date" name="data" value="<?php echo $data; ?>">
        <button type="submit">Buscar</button>
    </form>
    <br>
    <table border="1">
        <tr>
            <th>Sala</th>
            <th>Usuário</th>
            <th>Início</th>
            <th>Fim</th>
            <th>Status</th>
        </tr>
        <?php while ($linha = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $linha['nome_sala']; ?></td>
                <td><?php echo $linha['usuario']; ?></td>
                <td><?php echo $linha['hora_inicio']; ?></td>
                <td><?php echo $linha['hora_fim']; ?></td>
                <td><?php echo $linha['status']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
