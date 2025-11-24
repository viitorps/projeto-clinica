<?php
// Arquivo: editar-consulta.php
include "config.php";

if (!isset($_GET['id'])) {
    echo "<p class='alert alert-danger'>ID da consulta não foi informado!</p>";
    exit;
}

$id = $_GET['id'];

// 1. Busca os dados da consulta
$sql_consulta = "SELECT * FROM consultas WHERE id_consulta = ?";
$stmt_consulta = $conn->prepare($sql_consulta);
$stmt_consulta->bind_param("i", $id);
$stmt_consulta->execute();
$res_consulta = $stmt_consulta->get_result();
$consulta = $res_consulta->fetch_object();
$stmt_consulta->close();

if (!$consulta) {
    echo "<p class='alert alert-danger'>Consulta não encontrada!</p>";
    exit;
}

// 2. Busca todos os pacientes para o dropdown
$sql_pacientes = "SELECT id_pacientes, nome_pacientes FROM pacientes ORDER BY nome_pacientes";
$res_pacientes = $conn->query($sql_pacientes);
?>

<h1>Editar Consulta</h1>

<form action="?page=salvar-consulta" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_consulta" value="<?php echo $consulta->id_consulta; ?>">
    
    <div class="mb-3">
        <label for="id_pacientes">Paciente:</label>
        <select name="id_pacientes" id="id_pacientes" class="form-control" required>
            <option value="">Selecione um Paciente</option>
            <?php while($row_paciente = $res_pacientes->fetch_object()): ?>
                <option value="<?php echo $row_paciente->id_pacientes; ?>" 
                    <?php echo ($row_paciente->id_pacientes == $consulta->id_pacientes) ? 'selected' : ''; ?>>
                    <?php echo $row_paciente->nome_pacientes; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="medico">Médico:</label>
        <input type="text" name="medico" id="medico" class="form-control" value="<?php echo htmlspecialchars($consulta->medico); ?>" required>
    </div>

    <div class="mb-3">
        <label for="motivo_consulta">Motivo da Consulta:</label>
        <textarea name="motivo_consulta" id="motivo_consulta" class="form-control" required><?php echo htmlspecialchars($consulta->motivo_consulta); ?></textarea>
    </div>

    <div class="mb-3">
        <label for="data_consulta">Data e Hora da Consulta:</label>
        <?php 
            // Formata a data do MySQL (YYYY-MM-DD HH:MM:SS) para o formato datetime-local (YYYY-MM-DDTHH:MM)
            $data_formatada = date('Y-m-d\TH:i', strtotime($consulta->data_consulta));
        ?>
        <input type="datetime-local" name="data_consulta" id="data_consulta" class="form-control" value="<?php echo $data_formatada; ?>" required>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Atualizar Consulta</button>
        <a href="?page=listar-consulta" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
