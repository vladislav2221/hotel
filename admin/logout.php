<?php
include_once '../includes/config.php';

$_SESSION = [];
session_destroy();
redirect('/admin/index.php');
?>