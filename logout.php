<?php
require_once 'config.php';

if (!isPost()) {
    http_response_code(405);
    exit('Method Not Allowed');
}

verifyCsrf();
logoutAll();
session_unset();
session_destroy();
session_start();
regenerateSession();
flash('success', 'You have been logged out.');
redirect('index.php');
?>
