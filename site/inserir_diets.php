<?php
$titulo=$_POST["titulo"];
$dica=$_POST["dica"];
$data_publicacao=$_POST["data_publicacao"];
$imagem=$_POST["imagem"];
include('ligar.php');
$existe="Select * from dicas_dieta where titulo='".$titulo."'";
$faz_existe=mysqli_query($ligaBD, $existe);
$jaexiste=mysqli_num_rows($faz_existe);
if ($jaexiste==0)
{
$sql="INSERT INTO dicas_dieta (titulo, dica, data_publicacao,imagem)
VALUES('$titulo','$dica','$data_publicacao','$imagem')";
if (!mysqli_query($ligaBD,$sql))
{
die('Erro: '. mysqli_error($ligaBD));
}
header('Location: diets.php ');

}
else
{

?> 
<center>
<br>
<div style="width:400px">
<h1>Produto ja existe</h1>
<p> <button ><a style="text-decoration: none" href="diets.php">Produtos</button></p>
<br>
</div>
<?php
}
?>