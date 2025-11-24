<?php
include_once "config.php";
    switch($_REQUEST['acao']){
        case 'cadastrar':
            $nome = $_POST['nome_pacientes'];
            $idade = $_POST['idade_pacientes'];
            $telefone = $_POST['telefone_pacientes'];
            
            $sql = "INSERT INTO pacientes (
            nome_pacientes, idade_pacientes, telefone_pacientes)
            VALUES ( '{$nome}','{$idade}','{$telefone}')";

            $res = $conn ->query($sql);

            if($res == true){
                print "<script>alert('Cadastrou com Sucesso!');</script>";
                print "<script>location.href='?page=listar-paciente';</script>";
            }else{
                print "<script>alert('Não Cadastrou!');</script>";
                print "<script>location.href='?page=listar-paciente';</script>";
            }
            
            break;

        case 'editar':
            $id = $_POST['id_pacientes'];
            $nome = $_POST['nome_pacientes'];
            $idade = $_POST['idade_pacientes'];
            $telefone = $_POST['telefone_pacientes'];

            $sql = "UPDATE pacientes SET 
                        nome_pacientes = '$nome', 
                        idade_pacientes = '$idade', 
                        telefone_pacientes = '$telefone' 
                    WHERE id_pacientes = $id";

            $res = $conn->query($sql);

            if ($res == true) {
                print "<script>alert('Paciente atualizado com Sucesso!');</script>";
                print "<script>location.href='?page=listar-paciente';</script>";
            } else {
                print "<script>alert('Erro ao atualizar Paciente!');</script>";
                print "<script>location.href='?page=listar-paciente';</script>";
            }

            break;

        case 'remover':
                $id = $_GET['id'];

                $checkSql = "SELECT COUNT(*) as qtd FROM consultas WHERE id_pacientes = $id";
                $checkRes = $conn->query($checkSql);
                $checkRow = $checkRes->fetch_object();

                if ($checkRow && $checkRow->qtd > 0) {
                    print "<script>alert('Não é possível remover: existem vendas vinculadas a este Paciente. Remova as vendas primeiro.');</script>";
                    print "<script>location.href='?page=listar-paciente';</script>";
                    break;
                }

                $sql = "DELETE FROM pacientes WHERE id_pacientes = $id";
                $res = $conn->query($sql);

                if ($res == true) {
                    print "<script>alert('Paciente removido com Sucesso!');</script>";
                    print "<script>location.href='?page=listar-paciente';</script>";
                } else {
                    print "<script>alert('Erro ao remover Paciente!');</script>";
                    print "<script>location.href='?page=listar-paciente';</script>";
                }

                break;
    
    
    
    
        }