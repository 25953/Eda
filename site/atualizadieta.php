
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TrueSuplements </title>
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
    <br>
    <div class="container">
  <table class="table table-fixed">
  <?php
Include('ligar.php');
$procura="Select * from dicas_dieta ";
$faz_procura=mysqli_query($ligaBD,$procura);
$num_registos=mysqli_num_rows($faz_procura);
?>
    <thead>
      <tr>
      <?php
        for ($i=0; $i<$num_registos; $i++)
        {
        $registos=mysqli_fetch_array($faz_procura);
        
        ?>
        <table class="tabelas">
        <th><?php  echo '<br>' . $registos["titulo"];?><p><p> </th>
        <tr>
        <th><?php echo '<br style="font-size: 4px">' . $registos["dica"]; ?></th><p>
        <th><img height="300px" width="300px" src="images\<?php echo $registos["imagem"];?>"></th>
        <th class="col-xs-6"><?php echo '<td><a class="custom-btn btn-7" href="editadieta.php?id='.$registos['id'].'">Editar</a>';?></th>
        <tr>
        <th> <?php  echo '<br>' . $registos["data_publicacao"] ;?></th>
        
      </tr>
    </thead>
        </table>
    <tbody>
      <tr>

    <?php     
        }
        ?>
    </tbody>
  </table>
</div>
    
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