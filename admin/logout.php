<?php
session_start();
session_unset();
session_destroy();
header('Location: /JCMOTODrive/admin/login.php');
exit;
