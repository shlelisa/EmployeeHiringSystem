<?php
session_start();
include("../connection.php");

// Function to decrypt data
function decryptData($data, $key) {
    $cipher = "aes-256-cbc";
    $data = base64_decode($data);
    $ivlen = openssl_cipher_iv_length($cipher);
    $iv = substr($data, 0, $ivlen);
    $ciphertext = substr($data, $ivlen);
    return openssl_decrypt($ciphertext, $cipher, $key, $options=0, $iv);
}

if(isset($_GET['id'])) {
    $fileId = $_GET['id'];
    $query = "SELECT name, mime_type, data FROM files WHERE id=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $fileId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $fileName, $mimeType, $encryptedContent);
    mysqli_stmt_fetch($stmt);
    
    $encryptionKey = 'lelisa'; // Change to your key
    $decryptedContent = decryptData($encryptedContent, $encryptionKey);

    // Serve the file to the user
    header("Content-Type: " . $mimeType);
    header("Content-Disposition: attachment; filename=" . $fileName);
    echo $decryptedContent;
}
?>
