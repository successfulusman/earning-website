<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'get_faqs') {
    $faqs = getFaqList();
    echo json_encode($faqs);
}
