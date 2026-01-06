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
    <br><br><br><br>
<?php
Include('ligar.php');
$procura="Select * from produtos_academia ";
$faz_procura=mysqli_query($ligaBD,$procura);
$num_registos=mysqli_num_rows($faz_procura);
if($num_registos==0)
{
echo "Não existem registos ";
echo "<a href='produtos.php'>Faça nova pesquisa";
exit;} ?>
<table class="tabelas">


<?php
for ($i=0; $i<$num_registos; $i++)
{
$registos=mysqli_fetch_array($faz_procura);
echo '<tr>';
echo '<th>'.$registos['nome'];
echo '<th>'.$registos['preco'].'$';
echo '<th>'.$registos['descricao'];
echo '<th>'?><img height="300px" width="300px" src="images\<?php echo $registos['imagem'];?>"><?php
echo '<br><th><a class="custom-btn btn-7" href="apagar.php?id='.$registos['id'].'">eliminar</a>';
}
?>
</table>
</body>
<div class="info-box">
                    <div class="btn-container">
                    <form action="produtos.php">
                        <button type="submit" class="custom-btn btn-7">voltar</button>
                    </form>
                </div>
            </div> 
            <br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
</html>
