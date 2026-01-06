<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrueSuplements - Home</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="main.css">
</head>

    <header class="header">
    <a href="aboutus.php" class="logo">
            <i class="fas fa-dumbbell"></i> TrueSuplements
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
                    <?php echo htmlspecialchars($_SESSION["nome"]); ?>
                </a>
                <?php 
            } else {
                ?>
                <a href="login.php" class="custom-btn btn-7">Login</a>
                <a href="registo.php" class="custom-btn btn-7">Sign Up</a>
                <?php
            }
            ?>
        </nav>
    </header>
            <body>
                
                <br><br><br>
                <br><br><br><br><br><br><br><br>
                <h1>TRUESUPLEMENTS</h1>
                <br><br><br>
                <br><br><br><br>
                <h2>TrueSuplements foi criada no ano de 2024 em Tomar,
                    por dois adolescentes que nesse mesmo ano decidiram 
                    ingressar no caminho empresarial. Ambos conhecedores,
                    informados e interessados pela suplementação, decidiram
                    eles mesmo criar a sua marca.</h2>
                <br><br><br>
                <br><br><br><br><br><br>
                <h3>Esta impresa, fundada desde 2024,
                    pertence a Simao Joaquim e Gabriel Carvalho.</h3>
        
        </body>
        <br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
</html>

