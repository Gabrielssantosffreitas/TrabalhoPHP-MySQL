
<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <link rel="stylesheet" href="/css/index.css">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Novembro azul</title>
</head>
<body>
 <header> <h1>Novembro azul</h1></header>
    <?php 
            if (isset($_POST['cpf'])) {
            
                echo "  <div class='popAp'> <h1> Voce ja fez o seu cadastro </h1> <p> Para ver o seu cadastro vai ate a pagina <a href='ConsultarCadrastro.php'> CONSULTAR CADASTRO </a></p></div>";
            }
        ?>
    <main>
        
        <section>
            <form action="index.php" method="post"> 
                
                <label for="nome" name="nome">Nome</label>
                <input type="text" name="nome" placeholder="Coloque seu nome" required>
                
                
                <label for="cpf" name="cpf">Digite seu CPF </label>
                <input type="text" name="cpf" minlength="11" maxlength="11" placeholder="xxx-xxx-xxx-xx" required>
                <label for="idade"> Idade </label>
                <input type="number" name="idade" required>

                <label for="data_preferida"> Data do atendimento </label>
                <input type="date" name="data_preferida" required>
                
                <input type="submit" value="Enviar">
            </form>
        </section>
    </main>
    <footer>
        <span> feito por Gabriel,Marco Túlio, Emanuelly e João pedro</span>
    </footer>
 
</body>
</html>
