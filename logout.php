<?php
session_start();
session_destroy();
header("Location: Myproject.php");
exit();
?>
