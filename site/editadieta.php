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
    <br><br><br><br><br><br><br><br><br><br>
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
        $registos=mysqli_fetch_array($faz_procura);
        
        ?>
        <?php
$pesquisa=$_GET['id'];
include('ligar.php');
$editar="Select * from dicas_dieta where id='".$pesquisa."'";
$faz_editar=mysqli_query($ligaBD,$editar);
$registos=mysqli_fetch_array($faz_editar);
?>

<form action="atualizadietas.php?id=<?php echo $pesquisa;?>" method="POST">
<table class="tabelas">
  <tr>
<th class="col-xs-6">imagem:<br><input type="text" name="imagem" value='<?php echo $registos["imagem"];?>'></th>
<tr>
<th class="col-xs-3">Titulo:<br><textarea cols="20" rows="2" name="titulo"><?php echo $registos["titulo"];?></textarea></th>
<tr>
        <th class="col-xs-3">Dica:<br><textarea  cols="100" rows="10" name="dica"> <?php echo $registos["dica"];?></textarea></th>
        <tr>
<th class="col-xs-3">Data de publicacao:<br><input type="text" name="data_publicacao" value='<?php echo $registos["data_publicacao"];?>'></th>
<tr>
<th class="col-xs-3"><input type="submit" value="Atualizar" class="custom-btn btn-7"  ></th>
</form>
    </thead>
    <tbody>
    </tbody>
  </table>
</div>
    
</body>
<div class="info-box">
                    <div class="btn-container">
                    <form action="atualizadieta.php">
                        <button type="submit" class="custom-btn btn-7">voltar</button>
                    </form>
                </div>
            </div> 
            
            <br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
</html>
