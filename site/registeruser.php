<?php
$nome=$_POST["username"];
$email=$_POST["email"];
$senha=$_POST["pass"];
include('ligar.php');
$existe="Select * from usuarios where email='".$email."'";
$faz_existe=mysqli_query($ligaBD, $existe);
$jaexiste=mysqli_num_rows($faz_existe);
if ($jaexiste==0)
{
$sql="INSERT INTO usuarios (nome, email, senha, permisao)
VALUES('$nome','$email','$senha','$permisao')";
if (!mysqli_query($ligaBD,$sql))
{
die('Erro: '. mysqli_error($ligaBD));
}
header('Location: login.php ');

}
else
{

?> 
<center>
<br>
<div style="width:400px">
<h1>Utilizador ja existe</h1>
<p> <button ><a style="text-decoration: none" href="login.php">LogIn</button></p>
<br>
</div>
<?php
}
?>