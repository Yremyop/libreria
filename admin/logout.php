<?php
session_start();
session_destroy();
header('Location: /4bim/libreria2/index.php');
exit;
?>