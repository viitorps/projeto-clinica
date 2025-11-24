<?php
include "config.php";
?>

<h1>Editar Paciente</h1>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM pacientes WHERE id_pacientes = $id";
    $res = $conn->query($sql);
    $row = $res->fetch_object();

    if ($row) {
        ?>
        <form action="?page=salvar-paciente" method="POST">
            <input type="hidden" name="acao" value="editar">
            <input type="hidden" name="id_pacientes" value="<?php echo $row->id_pacientes; ?>">
            
            <div class="mb-3">
                <label>Nome:
                    <input type="text" name="nome_pacientes" class="form-control" value="<?php echo $row->nome_pacientes; ?>">
                </label>
            </div>
            
            <div class="mb-3">
                <label>Telefone:
                    <input type="text" name="telefone_pacientes" class="form-control" value="<?php echo $row->telefone_pacientes; ?>">
                </label>
            </div>
            
            <div class="mb-3">
                <label>Idade:
                    <input type="number" name="idade_pacientes" class="form-control" value="<?php echo $row->idade_pacientes; ?>">
                </label>
            </div>
            
            <div>
                <button type="submit" class="btn btn-primary">Atualizar</button>
                <a href="?page=listar-paciente" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
        <?php
    } else {
        echo "<p class='alert alert-danger'>paciente não encontrado!</p>";
    }
} else {
    echo "<p class='alert alert-danger'>ID do paciente não foi informado!</p>";
}
?>
