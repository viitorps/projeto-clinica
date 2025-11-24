<h1>Listar Paciente</h1>
<?php
    $sql = "SELECT * FROM pacientes";
    $res = $conn-> query($sql);
    $qtd = $res ->num_rows;

    print "<p> Encontrou <b>$qtd </b> resultado(s). </p>";

    if($res == true){
        print "<table class = 'table table-bordered table-striped table-hover'>";
    }
        print "<tr>";
        print "<th>#</th>";
        print "<th>Nome</th>";
        print "<th>idade</th>";
        print "<th>Telefone</th>";
        print "<th>Ações</th>";
        print "<tr>";
        while( $row = $res -> fetch_object() ){
            print "<tr>";
            print "<td>".$row -> id_pacientes."</td>";
            print "<td>".$row -> nome_pacientes."</td>";
            print "<td>".$row -> idade_pacientes."</td>";
            print "<td>".$row -> telefone_pacientes."</td>";
            print "<td><a href='?page=editar-paciente&id=" . $row->id_pacientes . "' class='btn btn-sm btn-primary'>Editar</a> <a href='?page=salvar-paciente&acao=remover&id=" . $row->id_pacientes . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Tem certeza?\")'>Remover</a></td>";
            print "<tr>";
        }
