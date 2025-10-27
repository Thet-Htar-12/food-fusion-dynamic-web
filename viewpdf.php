<?php
include 'connectdb.php';

if (isset($_GET['file'])) {
    $file = urldecode($_GET['file']); 
    $filePath = __DIR__ . "//resource/" . basename($file); 

    if (file_exists($filePath)) {
        header("Content-Type: application/pdf");
        header("Content-Disposition: inline; filename=" . basename($filePath));
        header("Content-Length: " . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        echo "File not found: " . htmlspecialchars($filePath);
    }
} else {
    echo "No file specified.";
}
?>

