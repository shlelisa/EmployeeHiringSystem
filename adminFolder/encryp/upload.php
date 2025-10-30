<?php
session_start();
include("../connection.php");

// Function to encrypt data
function encryptData($data, $key) {
    $cipher = "aes-256-cbc";
    $ivlen = openssl_cipher_iv_length($cipher);
    $iv = openssl_random_pseudo_bytes($ivlen);
    $ciphertext = openssl_encrypt($data, $cipher, $key, $options=0, $iv);
    return base64_encode($iv.$ciphertext);
}

if(isset($_POST["submit"])) {
    $target_file = $_FILES["fileToUpload"]["tmp_name"];
    $fileName = basename($_FILES["fileToUpload"]["name"]);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $uploadOk = 1;

    // Check if file is a valid file type (you can add more checks here)
    if($fileType != "txt" && $fileType != "pdf" && $fileType != "jpg" && $fileType != "png") {
        echo "Sorry, only TXT, PDF, JPG, and PNG files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        // Read file content
        $fileContent = file_get_contents($target_file);

        // Encrypt file content
        $encryptionKey = 'your-encryption-key'; // Change to your key
        $encryptedContent = encryptData($fileContent, $encryptionKey);

        // Generate a unique name for the encrypted file
        $encryptedFileName = uniqid() . '.' . $fileType;
        $encryptedFilePath = "../adminFolder/userResumes/" . $encryptedFileName;

        // Ensure the directory exists
        $directory = dirname($encryptedFilePath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // Save the encrypted content to a new file
        if (file_put_contents($encryptedFilePath, $encryptedContent) !== false) {
            // Store in database
            $mimeType = $_FILES["fileToUpload"]["type"];
            $query = "INSERT INTO files (name, mime_type, path) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $query);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'sss', $fileName, $mimeType, $encryptedFilePath);

                if (mysqli_stmt_execute($stmt)) {
                    echo "The file has been uploaded and encrypted successfully.";
                } else {
                    echo "Sorry, there was an error uploading your file: " . mysqli_stmt_error($stmt);
                }

                mysqli_stmt_close($stmt);
            } else {
                echo "Failed to prepare the statement: " . mysqli_error($conn);
            }
        } else {
            echo "Sorry, there was an error saving the encrypted file.";
        }
    }
}
?>
