<?php
include_once __DIR__ . '/../config/session.php';

unset($_SESSION['admin']);

header("Location: login.php");
exit();
