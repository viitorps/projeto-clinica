<?php

include "config.php";

$sql_pacientes = "SELECT id_pacientes, nome_pacientes FROM pacientes ORDER BY nome_pacientes";
$res_pacientes = $conn->query($sql_pacientes);
?>

<h1>Cadastrar Consulta</h1>
<form action="?page=salvar-consulta" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label for="id_pacientes">Paciente:</label>
        <select name="id_pacientes" id="id_pacientes" class="form-control" required>
            <option value="">Selecione um Paciente</option>
            <?php while($row_paciente = $res_pacientes->fetch_object()): ?>
                <option value="<?php echo $row_paciente->id_pacientes; ?>">
                    <?php echo $row_paciente->nome_pacientes; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="medico">Médico:</label>
        <input type="text" name="medico" id="medico" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="motivo_consulta">Motivo da Consulta:</label>
        <textarea name="motivo_consulta" id="motivo_consulta" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label for="data_consulta">Data e Hora da Consulta:</label>
        <!-- O tipo datetime-local é ideal para o campo DATETIME do MySQL -->
        <input type="datetime-local" name="data_consulta" id="data_consulta" class="form-control" required>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Salvar Consulta</button>
    </div>
</form>
