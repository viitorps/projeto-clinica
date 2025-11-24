<?php
// Arquivo: listar-consulta.php
include "config.php";

// Query para listar consultas, fazendo JOIN com pacientes para mostrar o nome
$sql = "SELECT 
            c.id_consulta, 
            p.nome_pacientes, 
            c.medico, 
            c.motivo_consulta, 
            c.data_consulta 
        FROM consultas c
        INNER JOIN pacientes p ON c.id_pacientes = p.id_pacientes
        ORDER BY c.data_consulta DESC";

$res = $conn->query($sql);
$qtd = $res->num_rows;
?>

<h1>Listar Consultas</h1>
<p>Encontrou <b><?php echo $qtd; ?></b> resultado(s).</p>

<?php if ($qtd > 0): ?>
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Paciente</th>
                <th>Médico</th>
                <th>Motivo</th>
                <th>Data/Hora</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $res->fetch_object()): ?>
                <tr>
                    <td><?php echo $row->id_consulta; ?></td>
                    <td><?php echo $row->nome_pacientes; ?></td>
                    <td><?php echo $row->medico; ?></td>
                    <td><?php echo $row->motivo_consulta; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row->data_consulta)); ?></td>
                    <td>
                        <a href="?page=editar-consulta&id=<?php echo $row->id_consulta; ?>" class="btn btn-sm btn-primary">Editar</a>
                        <a href="?page=salvar-consulta&acao=remover&id=<?php echo $row->id_consulta; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja remover esta consulta?')">Remover</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="alert alert-info">Nenhuma consulta cadastrada.</p>
<?php endif; ?>
