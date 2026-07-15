<?php
include_once __DIR__ . '/config/session.php';

unset($_SESSION['user_id']);
unset($_SESSION['user_name']);

header("Location: Myproject.php");
exit();
