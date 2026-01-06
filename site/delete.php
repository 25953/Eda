<head>
    <meta charset="UTF-8">
    <title>TrueSuplements -</title>
    <link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="style.css">
</head>
<body>
    
	
	
	<?php Include('ligar.php'); // faz a ligação à base de dados
				$lista="Select * from produtos_academia";
				$faz_lista=mysqli_query($ligaBD,$lista);
				$num_registos=mysqli_num_rows($faz_lista); 
				echo '<br><br>';
				for ($i=0; $i<$num_registos; $i++)
					{
					$registos=mysqli_fetch_array($faz_lista);
						
					echo  '<br><h2><br>'.$registos["nome"];	
					echo  '<br style=" font-size:4px">'.$registos["preco"];
					echo  '<br><p>'.$registos["descricao"].'<br>';
					?>
					<form action="apagar" method="post" class="btn" action="delete.php">
						<input type="submit" value="delete">
					</form>
					<?php
					}
					
				?>

<br><br><br><br><br><br>
        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
				
</body>