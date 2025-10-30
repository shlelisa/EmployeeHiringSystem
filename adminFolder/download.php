<?php
session_start(); // Start the session if not already started
require 'connection.php'; // Include your database connection

function decryptData($data, $key) {
  $cipher = "aes-256-cbc";
  $data = base64_decode($data);
  $ivlen = openssl_cipher_iv_length($cipher);
  $iv = substr($data, 0, $ivlen);
  $ciphertext = substr($data, $ivlen);
  return openssl_decrypt($ciphertext, $cipher, $key, 0, $iv);
}

// Retrieve the file type (resume or cover_letter) and candidate ID
$fileType = $_GET['file'] ?? '';
$candidateId = $_GET['id'] ?? 0;

if ($fileType && $candidateId) {
  // Get the encryption key
  $encryptionKey = '2024-software-engineering-GC';

  // Fetch the encrypted content from the database
  $query = "SELECT $fileType FROM candidate WHERE candidate_id = ?";
  $stmt = mysqli_prepare($conn, $query);
  mysqli_stmt_bind_param($stmt, 'i', $candidateId);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_bind_result($stmt, $encryptedContent);
  mysqli_stmt_fetch($stmt);
  mysqli_stmt_close($stmt);

  if ($encryptedContent) {
    // Decrypt the content
    $decryptedContent = decryptData(file_get_contents("../userResumes/".$encryptedContent), $encryptionKey);

    // Determine the file extension and MIME type
    $extension = pathinfo($encryptedContent, PATHINFO_EXTENSION);
    $mimeType = mime_content_type("../userResumes/".$encryptedContent);

    // Serve the file
    header("Content-Type: $mimeType");
    header("Content-Disposition: inline; filename=\"$fileType.$extension\"");
    echo $decryptedContent;
  } else {
    echo 'File not found.';
  }
} else {
  echo 'Invalid request.';
}
?>
