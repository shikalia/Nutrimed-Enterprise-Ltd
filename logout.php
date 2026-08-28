<?php
session_start();
session_unset();
session_destroy();

// Redirect back to login with a message
header("Location: login.php?message=loggedout");
exit();
?>
