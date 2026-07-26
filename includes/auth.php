<?php
require_once 'functions.php';

if (!isLoggedIn()) {
    setFlash('error', 'Pehle login karein.');
    redirect('login.php');
}

$user = getCurrentUser();
if ($user && $user['is_blocked']) {
    session_destroy();
    setFlash('error', 'Aapka account block kar diya gaya hai.');
    redirect('login.php');
}
