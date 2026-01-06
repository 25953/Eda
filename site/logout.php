<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrueSuplements - logout</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style.css">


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
            if ($_SESSION['permisao']=="1") {
        ?>    <a href="eliminarconta.php" class="custom-btn btn-7">Eliminar contas</a>
        <?php
    } else {
    }

           

    ?>
			<a href="sair.php" class="custom-btn btn-7">Log Out</a>
        </nav>
        </head>
</header>
<body>
</body>
        <img  class="areapessoal"  src="images\area.png">
        <br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>

</html>
