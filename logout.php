<?php
session_start();      // session start
session_destroy();    // destroy session

header("Location: index.php"); // redirect to home
exit();
?>