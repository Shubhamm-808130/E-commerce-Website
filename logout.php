<?php
include_once __DIR__ . '/config/session.php';

unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['recently_viewed']);

header("Location: Myproject.php");
exit();