<?php
	$id=$_GET["id"];
	$nome=$_POST['nome'];
	$peso=$_POST['email'];
	$altura=$_POST['senha'];
	$permisao=$_POST['permisao'];
	include('ligar.php');

	$atualizar="update usuarios set nome='".$nome."', email='".$email."', senha='".$senha."', permisao='".$permisao"' 	where id='".$id."'";
	$faz_atualizar=mysqli_query($ligaBD,$atualizar);
	header("Location: logout.php");
?>