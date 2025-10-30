<?php
include "connection.php";

if (isset($_GET['job_id'])) {
    $job_id = $_GET['job_id'];

    $sql = mysqli_query($conn, "SELECT * FROM candidate WHERE job_id='$job_id' AND status='selected'");
    
    // Set the headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="selected_candidates.csv"');

    // Create a file pointer connected to the output stream
    $output = fopen('php://output', 'w');
    
    // Write the CSV header
    fputcsv($output, array('First Name', 'Last Name', 'Email', 'Experience', 'Education Level', 'CGPA', 'Applied Date', 'Status'));
    
    // Fetch and write data rows to the CSV file
    while ($row = mysqli_fetch_array($sql)) {
        $selectInfo = mysqli_query($conn, "SELECT * FROM user WHERE user_id='" . $row['user_id'] . "'");
        
        while ($info = mysqli_fetch_array($selectInfo)) {
            fputcsv($output, array($info['fname'], $info['lname'], $info['email'], $row['experience'], $row['education_level'], $row['cgpa'], $row['applied_date'], $row['status']));
        }
    }
    
    // Close the file pointer
    fclose($output);
    exit;
}
?>
