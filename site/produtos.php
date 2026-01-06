<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrueSuplements - Products</title>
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
    include('ligar.php');
    $lista = "SELECT * FROM produtos_academia";
    $faz_lista = mysqli_query($ligaBD, $lista);
    $num_registos = mysqli_num_rows($faz_lista);
    echo '<br><br>';
    for ($i = 0; $i < $num_registos; $i++) 
    {
        $registos = mysqli_fetch_array($faz_lista);
        ?>
        <table class="tabelas">
        <th><?php  echo '<br>' . $registos["nome"];?><p> </th>
        <tr>
        <th><img height="300px" width="300px" src="images\<?php echo $registos['imagem'];?>"></th>
        <th> <?php  echo '<br>' . $registos["descricao"] . '<br>';?> </th>
        
        <tr>
        <th><?php echo '<br>' . $registos["preco"]; ?><br></th>
    </table>
            </div><?php
       
      
    }
    if ($_SESSION['permisao']=="1") {
        ?>    <div class="info-box">
        <div class="btn-container">
        <form action="inserir.php" method="POST">
            <button type="submit" class="custom-btn btn-7">Inserir</button>
        </form>
        <form action="atualiza.php" method="POST">
            <button type="submit" class="custom-btn btn-7">Editar produto</button>
        </form>
        <form action="elimina.php" method="POST">
            <button type="submit" class="custom-btn btn-7">Eliminar</button>
        </form>
    </div>
        </div> 
        <?php
    } else {
        
    }

           

    ?>

    </body>

    <br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
   
</html>


