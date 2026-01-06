<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TrueSuplements -</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style.css">

</head>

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
<body>
<br><br><br><br><br><br><br><br><br>
<table class="tabelas">
<form action="inserir_diets.php" method="POST">
<tr >
<td align="center" colspan="2" bgcolor="B83E05">Inserir dietas
</td>
<tr>
<tr>
<td>Titulo:</td>
<td>
<input type="text" name="titulo">
</td>
<tr>
<td>imagem:</td>
<td>
<input type="text" name="imagem">
</td>
<tr>
<td>dica:</td>
<td>
<textarea cols="100" rows="8" name="dica">
</textarea>
<tr>
<td>data publicacão:</td>
<td>
<input type="date" name="data_publicacao">
</td>
</td>
<tr>
</tr>
<td>
<input type="submit" value="Inserir" class="custom-btn btn-7">
</td>
</form>
</table>
        </body>
        <div class="info-box">
                    <div class="btn-container">
                    <form action="diets.php">
                        <button type="submit" class="custom-btn btn-7">voltar</button>
                    </form>
                </div>
            </div>  
            <br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
</html>