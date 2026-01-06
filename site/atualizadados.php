<?php
$pesquisa=$_GET['id'];
include('ligar.php');
$editar="Select * from produtos_academia where id='".$pesquisa."'";
$faz_editar=mysqli_query($ligaBD,$editar);
$registos=mysqli_fetch_array($faz_editar);
?>
<table>
<form action="apagar.php?id=<?php echo $pesquisa;?>" method="POST">
<tr >
<td align="center" colspan="2" bgcolor="#FFFF00">Editar produto
</td>
<tr>
<tr>
<td>Nome:</td>
<td>
<input type="text" name="nome" value='<?php echo $registos["nome"];?>'>
</td>
<tr>
<td>preço:</td>
<td>
<input type="text" name="preco" value='<?php echo $registos["preco"];?>'>
</td>
<tr>
<td>descricao:</td>
<td>
<textarea cols="30" rows="5" name="descricao"><?php echo $registos["descricao"];?>
</textarea>
</td>
<tr>
</tr>
<td>
<input type="submit" value="eliminar">
</td>
</form>
</table>