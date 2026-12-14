<?php
require_once __DIR__ . '/includes/functions.php';
if (logged_in()) redirect_dashboard();
header('Location: /UniConnect/login.php');
exit;
