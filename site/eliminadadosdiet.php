<?php
	$id=$_GET["id"];
	include('ligar.php');

	$eliminar="delete from dicas_dieta where id='".$id."'";
	$faz_eliminar=mysqli_query($ligaBD,$eliminar);
	header('Location: diets.php ');

?>