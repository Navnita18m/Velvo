<?php
require_once '../includes/functions.php';
unset($_SESSION['admin_id'], $_SESSION['admin_name']);
session_destroy();
header('Location: admin_login.php');
exit();
