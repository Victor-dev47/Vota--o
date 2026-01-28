<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votos Registrados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <table>
        <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Turma>
        
        </tr>
        <?php
        if(file_exists("votos.txt")){
            $linhas = file("votos.txt",FILE_IGNORE_NEW_LINES);
            foreach ($linhas as $linha); 
                    $dados = explode("|",$linha);
                    echo"<tr>";
                    foreach($dados as $d){
                        echo"<td>".trim($d)."<td>";

                    }
                    echo"</tr>";
        }else{
            echo"<tr><td colspan='5'>Nenhum agendamento encontrado.</td></tr>";
        }

        ?>
    </table>
    <a class="botao-lista""href="index.php">Voltar ao formulário</a>
    </div>
</body>
</html>