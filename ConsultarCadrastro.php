<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/ConsultarCadastro.css">
    <title>Consutar Meu Cadastro </title>
</head>
<body>
    <header> <h1>Novembro azul</h1></header>

    <?php
        if(!isset($_POST['cpf'])){
            echo "<main><section class='consutar'><form action='ConsultarCadrastro.php'  method='post'> <label for='cpf'> Qual e seu Cpf</label> <input type='text' name='cpf' placeholder='xxx-xxx-xxx-xx'> <input type='submit' value='Pesquisar'></form></section> </main>";
        
        }else{
            echo " <main>
                            <section class='mostrarCadastro'>
                                <h1> Seja Bem Vindo <?php echo $nome ?></h1>
                                <p> CPF: <?php echo $cpf ?></p>
                                <p> IDADE: <?php echo $idade ?></p>
                                <p> DATA DE ATENDIMENTO: <?php echo $data ?></p>
                            </section>
                        </main>";
        }
    
    ?>
        


     <footer>
        <span> feito por Gabriel,Marco Túlio, Emanuelly e João pedro</span>
    </footer>
</body>
</html>