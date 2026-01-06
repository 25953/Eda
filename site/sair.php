<?php
Session_start();
unset($_SESSION['nome']); 
header( "Refresh:1; url=index.php", true, 303);
?>