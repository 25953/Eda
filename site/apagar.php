<?php
	$id=$_GET["id"];
	$nome=$_POST['nome'];
	$preco=$_POST['preco'];
	$descricao=$_POST['descricao'];
	include('ligar.php');

	$eliminar="delete from produtos_academia where id='".$id."'";
	$faz_eliminar=mysqli_query($ligaBD,$eliminar);
	header('Location: produtos.php ');
?>