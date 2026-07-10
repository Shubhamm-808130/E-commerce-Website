<?php
include_once __DIR__ . '/../config/session.php';
session_destroy();
header("location:login.php");
