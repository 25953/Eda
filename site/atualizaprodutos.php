<?php
	$id=$_GET["id"];
	$nome=$_POST['nome'];
	$preco=$_POST['preco'];
	$descricao=$_POST['descricao'];
	$imagem=$_POST['imagem'];
	include('ligar.php');

	$atualizar="update produtos_academia set nome='".$nome."',preco='".$preco."',descricao='".$descricao."', imagem='".$imagem."'
	where id='".$id."'";
	$faz_atualizar=mysqli_query($ligaBD,$atualizar);
	header("Location: produtos.php");
?>
