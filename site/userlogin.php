<?php
// Obtém os valores do formulário de login
$us=$_POST["email"];
$ps=$_POST["pass"];
// Inclui o arquivo de ligação à base de dados
include('ligar.php');
// Prepara a consulta SQL para verificar se o utilizador existe na base de dados
$existe="Select * from usuarios where email='".$us."' and senha='".$ps."'";
$faz_existe=mysqli_query($ligaBD,$existe);
// Conta o número de registos encontrados
$num_registos=mysqli_num_rows($faz_existe);
// Obtém os dados do utilizador encontrado
$registos_user=mysqli_fetch_array($faz_existe);
// Verifica se foi encontrado um utilizador com as credenciais fornecidas
if($num_registos==1)
{// Inicia a sessão
session_start();
// Limpa a sessão atual
$_SESSION = array();
// Define as variáveis de sessão com os dados do utilizador
$_SESSION["nome"]=$registos_user["nome"];
$_SESSION["email"]=$registos_user['email'];
$_SESSION["permisao"]=$registos_user['permisao'];
// Redireciona o utilizador para a página inicial
header('Location: index.php ');

}
else
{// Se as credenciais não forem válidas, redireciona o utilizador para a página de registo
header("Location: registo.php");
}
?>