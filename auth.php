<?php

require_once __DIR__ . '/functions.php';

startSession();

if (!isAuthenticated()) {
    redirect(BASE_PATH . '/admin/login.php');
}

