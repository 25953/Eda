<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TrueSuplements -</title>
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
			<a href="logout.php" class="custom-btn btn-7">Voltar</a>
			<a href="sair.php" class="custom-btn btn-7">Log Out</a>
        </nav>
    </header>
</head>
<body>
    <br><br><br>
<?php
Include('ligar.php');
$procura="Select * from usuarios ";
$faz_procura=mysqli_query($ligaBD,$procura);
$num_registos=mysqli_num_rows($faz_procura);
if($num_registos==0)
{
echo "Não existem registos ";
exit;} ?>
<table class="tabelas">
<?php
for ($i=0; $i<$num_registos; $i++)
{
    $registos=mysqli_fetch_array($faz_procura);
    if($registos['nome']!="Admin")
    {
        echo '<tr>';
        echo '<td>'.$registos['id'];
        echo '<td>'.$registos['nome'];
        echo '<td>'.$registos['email'];
        echo '<td>'.$registos['senha'];
        echo '<td><a class="custom-btn btn-7" href="eliminarusuario.php?id='.$registos['id'].'">eliminar</a>';
     }

}
?>
</table>
</body>
<br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
   
</html>