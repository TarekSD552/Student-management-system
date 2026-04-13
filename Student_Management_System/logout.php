<?php
session_start();

// সব session variable remove
$_SESSION = [];

// session destroy
session_destroy();

// browser cache clear (important)
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// redirect to login
header("Location: login.php");
exit();
?>