<!DOCTYPE html>
<head>
	<title>Register</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<link rel="stylesheet"  href="main.css">
	<link rel="stylesheet"  href="style.css">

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
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<!-- Área de imagem com efeito tilt -->
				<div class="login100-pic js-tilt" data-tilt>
					<!-- Imagem de login -->
					<img src="images/img-01.png" alt="IMG">
				</div>
                <!-- Formulário de registo -->
				<form class="login100-form validate-form" method="post" action="registeruser.php">
					<!-- Título do formulário -->
					<span class="login100-form-title">
						Member Regist
					</span>
					<!-- Campo de entrada para o nome de utilizador -->
					<div class="wrap-input100 validate-input" data-validate = "Valid email is required: ex@abc.xyz">
						<input class="input100" type="text" name="username" placeholder="username">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-envelope" aria-hidden="true"></i>
						</span>
					</div>
					<!-- Campo de entrada para o email -->
					<div class="wrap-input100 validate-input" data-validate = "Valid email is required: ex@abc.xyz">
						<input class="input100" type="text" name="email" placeholder="Email">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-envelope" aria-hidden="true"></i>
						</span>
					</div>
					<!-- Campo de entrada para a palavra-passe -->
					<div class="wrap-input100 validate-input" data-validate = "Password is required">
						<input class="input100" type="password" name="pass" placeholder="Password">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-lock" aria-hidden="true"></i>
						</span>
					</div>
					<!-- Botão de submissão do formulário -->
					<div class="container-login100-form-btn">
						<button class="login100-form-btn">
							Regist
						</button>
					</div>

					
				</form>
				<!-- Fim do formulário de registo -->
			</div>
		</div>
	</div>

</body>

        <footer>
        <p>----2024----todos os direitos reservados----</p>
    </footer>
</html>