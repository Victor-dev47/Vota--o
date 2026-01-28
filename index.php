<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Votação Representante</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro Votação Representante</h1>

         <form action="salvar.php" method="post">

        
        <label type="text">Nome completo:</label><br><br> 
        <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required><br><br>
         
        <label for="CPF">CPF:</label><br><br>
        <input type="text" name="CPF" id="CPF" placeholder="000.000.000-00" required><br><br> 

        <label type="text">Turma:</label><br><br>
        <input type="text" id="turma" name="turma" placeholder="Digite sua turma" required><br><br>
                
        <label for="Representante">Você deseja ser representante de turma?</label><br><br>
                        <select name="Representante" id="Representante" required>
                <option value="">Selecione..</option>
                <option >Sim</option>
                <option >Não</option>
                </select><br><br>

            <button type="submit">Enviar Cadastro</button>

            <button type="reset">Limpar</button>


        </div>  
        </body>
        </html>
         </form>