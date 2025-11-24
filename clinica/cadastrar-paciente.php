<h1>Cadastrar Paciente</h1>
<form action= "?page=salvar-paciente" method= "POST">
    <input type="hidden" name="acao" value= "cadastrar"></input>
    <div class = "mb-3">
        <label>Nome:
            <input type = "text" name="nome_pacientes"
            class="form-control"><label>
</div>
     <div class = "mb-3">
        <label>Telefone:
            <input type = "text" name="telefone_pacientes"
            class="form-control"><label>
</div>
<div class = "mb-3">
        <label>Idade:
            <input type = "number" name="idade_pacientes"
            class="form-control"><label>
</div>
<div class= "mb-3">
    <button type = "submit" class="btn btn-primary">Enviar</button>
</div>
</form>