<?php
	$id=$_GET["id"];
	include('ligar.php');

	$eliminar="delete from usuarios where id='".$id."'";
	$faz_eliminar=mysqli_query($ligaBD,$eliminar);
	header('Location: eliminarconta.php ');

?>