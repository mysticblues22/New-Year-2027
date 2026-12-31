<?php
session_start();
unset($_SESSION['midnight_admin']);
header('Location: admin.php');
exit;
