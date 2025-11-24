<?php
// Arquivo: salvar-consulta.php
include "config.php";

switch ($_REQUEST['acao']) {
    case 'cadastrar':
        $id_pacientes = $_POST['id_pacientes'];
        $medico = $_POST['medico'];
        $motivo_consulta = $_POST['motivo_consulta'];
        $data_consulta = $_POST['data_consulta']; 

        
        $sql = "INSERT INTO consultas (id_pacientes, medico, motivo_consulta, data_consulta) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        $stmt->bind_param("isss", $id_pacientes, $medico, $motivo_consulta, $data_consulta);

        if ($stmt->execute()) {
            print "<script>alert('Consulta cadastrada com Sucesso!');</script>";
            print "<script>location.href='?page=listar-consulta';</script>";
        } else {
            print "<script>alert('Não foi possível cadastrar a Consulta! Erro: " . $stmt->error . "');</script>";
            print "<script>location.href='?page=listar-consulta';</script>";
        }
        $stmt->close();
        break;

    case 'editar':
        $id_consulta = $_POST['id_consulta'];
        $id_pacientes = $_POST['id_pacientes'];
        $medico = $_POST['medico'];
        $motivo_consulta = $_POST['motivo_consulta'];
        $data_consulta = $_POST['data_consulta'];

        // Prepared Statement para UPDATE
        $sql = "UPDATE consultas SET 
                    id_pacientes = ?, 
                    medico = ?, 
                    motivo_consulta = ?, 
                    data_consulta = ? 
                WHERE id_consulta = ?";
        $stmt = $conn->prepare($sql);
        // 'isssi' significa: integer, string, string, string, integer
        $stmt->bind_param("isssi", $id_pacientes, $medico, $motivo_consulta, $data_consulta, $id_consulta);

        if ($stmt->execute()) {
            print "<script>alert('Consulta atualizada com Sucesso!');</script>";
            print "<script>location.href='?page=listar-consulta';</script>";
        } else {
            print "<script>alert('Erro ao atualizar Consulta! Erro: " . $stmt->error . "');</script>";
            print "<script>location.href='?page=listar-consulta';</script>";
        }
        $stmt->close();
        break;

    case 'remover':
        $id_consulta = $_GET['id'];

        $sql = "DELETE FROM consultas WHERE id_consulta = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_consulta);

        if ($stmt->execute()) {
            print "<script>alert('Consulta removida com Sucesso!');</script>";
            print "<script>location.href='?page=listar-consulta';</script>";
        } else {
            print "<script>alert('Erro ao remover Consulta! Erro: " . $stmt->error . "');</script>";
            print "<script>location.href='?page=listar-consulta';</script>";
        }
        $stmt->close();
        break;
}
?>
