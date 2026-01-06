<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrueSuplements - Diets</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="main.css">

    <header class="header">
    <a href="aboutus.php" class="logo">
            <i class="fas fa-dumbbell"></i>TrueSuplements
        </a>
        <nav class="navbar">
            <a href="index.php" class="custom-btn btn-7">Home</a>
            <a href="produtos.php" class="custom-btn btn-7">Produtos</a>
            <a href="diets.php" class="custom-btn btn-7">Dietas</a>
            <a href="#">|</a>
            
            <?php
            session_start();
            if (isset($_SESSION['nome'])) {
                ?>
                <a href="logout.php" class="custom-btn btn-7">
                    <?php echo $_SESSION["nome"]; ?>
                </a>
                <?php
            } else {
                ?>
                <a href="login.php" class="custom-btn btn-7">Login</a>
                <a href="Registo.php" class="custom-btn btn-7">Sign Up</a>
                <?php
            }
            ?>
        </nav>
    </header>
</head>
<body>
    
    <?php
    // Inclui o arquivo de ligação à base de dados
    include('ligar.php');
    // Seleciona todas as dicas de dieta da tabela 'dicas_dieta'
    $lista = "SELECT * FROM dicas_dieta";
    $faz_lista = mysqli_query($ligaBD, $lista);
    $num_registos = mysqli_num_rows($faz_lista);
    echo '<br><br>';
    // Percorre todos os registos e exibe-os
    for ($i = 0; $i < $num_registos; $i++) 
    {
        $registos = mysqli_fetch_array($faz_lista);
        ?>
        <!-- Tabela para exibir as dicas de dieta -->
        <table class="tabelas">
        <th><?php  echo '<br>' . $registos["titulo"];?><p><p> </th>
        <tr>
        <th><?php echo '<br style="font-size: 4px">' . $registos["dica"]; ?></th><p>
        <th><img height="300px" width="300px" src="images\<?php echo $registos["imagem"];?>"></th>
        <tr>
        
        
        <th> <?php  echo '<br>' . $registos["data_publicacao"] ;?></th>
        </div>
    </table>
    <?php
      
    }
   
   ?>
<?php
// Verifica se o utilizador tem permissão de administrador
if ($_SESSION['permisao']=="1") {
        ?>    <div class="info-box">
        <!-- Formulários para inserir, atualizar e eliminar dietas -->
        <div class="btn-container">
        <form action="inserirdiet.php" method="POST">
            <button type="submit" class="custom-btn btn-7">Inserir</button>
        </form>
        <form action="atualizadieta.php" method="POST">
            <button type="submit" class="custom-btn btn-7">Editar produto</button>
        </form>
        <form action="eliminadiets.php" method="POST">
            <button type="submit" class="custom-btn btn-7">Eliminar</button>
        </form>
    </div>
        </div> 
        <?php
    } else {
        // Caso o utilizador não tenha permissão de administrador, não mostra os botões
        
    }

           

    ?>
</body>
<br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
</html>
