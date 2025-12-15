<?php
session_start();

if (isset($_SESSION['cliente_id'])) {
    unset($_SESSION['cliente_id']);
    unset($_SESSION['cliente_nombre']);
}

header("location: index.php?logout=success");
exit;
?>