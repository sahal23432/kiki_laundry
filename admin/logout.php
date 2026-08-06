<?php
session_start();
session_unset();
session_destroy();
header('Location: /kiki_laundry/admin/login.php');
exit;
?>
