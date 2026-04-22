<?php

$file = basename($_GET['file']); // prevent hacking
$filePath = "../uploads/receipts/" . $file;

if (file_exists($filePath)) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $file . '"');
    readfile($filePath);
} else {
    echo "File not found";
}
?>