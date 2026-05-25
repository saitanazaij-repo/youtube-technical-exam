<?php

require_once 'config/core.php';

// destroy all session data
session_unset();
session_destroy();

// redirect to login page
header("Location: login.php");
exit;