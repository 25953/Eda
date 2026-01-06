<?php
$nome=$_POST["nome"];
$preco=$_POST["preco"];
$descricao=$_POST["descricao"];
$imagem=$_POST["imagem"];
include('ligar.php');
$existe="Select * from produtos_academia where nome='".$nome."'";
$faz_existe=mysqli_query($ligaBD, $existe);
$jaexiste=mysqli_num_rows($faz_existe);
if ($jaexiste==0)
{
$sql="INSERT INTO produtos_academia (nome, preco, descricao, imagem)
VALUES('$nome','$preco','$descricao','$imagem')";
if (!mysqli_query($ligaBD,$sql))
{
die('Erro: '. mysqli_error($ligaBD));
}
header('Location: produtos.php ');

}
else
{

?> 
<center>
<br>
<div style="width:400px">
<h1>Produto ja existe</h1>
<p> <button ><a style="text-decoration: none" href="produtos.php">Produtos</button></p>
<br>
</div>
<?php
}
?>