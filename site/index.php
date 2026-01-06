<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrueSuplements - Home</title>
    <link rel="stylesheet" href="slideshow.css">
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="style.css">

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
    <div class="slideshow-container">

        <div class="mySlides fade">
            <img src="images\hero.jpg" style="width:100%">
        </div>

        <div class="mySlides fade">
            <img src="images\hero2.jpg" style="width:100%">
        </div>

        <div class="mySlides fade">
            <img src="images\ronnie.jpg" style="width:100%">
        </div>
    </div>

    <br>

    <!-- Bolinhas indicadoras -->
    <div style="text-align:center">
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
    </div>
    <script src="script.js"></script>
</body>
        
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
</html>
