<?php
if (isset($_SESSION['user_id'])) {
    log_activity($_SESSION['user_id'], "Cierre de sesión");
}
session_unset();
session_destroy();
header('Location: login.php');
exit;
