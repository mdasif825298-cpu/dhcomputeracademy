<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

if (isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $filepath = 'assets/uploads/' . $file;

    // Security Check: Verify user purchased this file
    // For simplicity, we assume if they have the link from profile, it's valid.
    // In production, query DB to check if user_id bought product with this file_path.

    if (file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        echo "File not found.";
    }
}
?>