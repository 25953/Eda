<?php
	$id=$_GET["id"];
	$titulo=$_POST['titulo'];
	$dica=$_POST['dica'];
	$imagem=$_POST['imagem'];
	$data_publicacao=$_POST['data_publicacao'];
	include('ligar.php');

	$atualizar="update dicas_dieta set titulo='".$titulo."',dica='".$dica."',data_publicacao='".$data_publicacao."',imagem='".$imagem."'
	where id='".$id."'";
	$faz_atualizar=mysqli_query($ligaBD,$atualizar);
	header("Location: diets.php");
?>