<?php
require_once('tcpdf/tcpdf.php');
include "connection.php";

if (isset($_GET['job_id'])) {
    $job_id = $_GET['job_id'];

    $sql = mysqli_query($conn, "SELECT * FROM candidate WHERE job_id='$job_id' AND status='selected'");
    
    // Create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Your Name');
    $pdf->SetTitle('Selected Candidates');
    $pdf->SetSubject('Selected Candidates');
    $pdf->SetKeywords('TCPDF, PDF, export, selected, candidates');
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    // Add a page
    $pdf->AddPage();
    
    // Set font
    $pdf->SetFont('helvetica', '', 10);
    
    // Header
    $content = '<h1>Candidates who are selected</h1>';
    
    // Table
    $content .= '<table border="1" cellspacing="0" cellpadding="5">';
    $content .= '<tr><th>First Name</th><th>Last Name</th><th>Email</th><th>Experience</th><th>Education Level</th><th>CGPA</th><th>Applied Date</th><th>Status</th></tr>';
    
    // Fetch and add data rows to the PDF
    while ($row = mysqli_fetch_array($sql)) {
        $selectInfo = mysqli_query($conn, "SELECT * FROM user WHERE user_id='" . $row['user_id'] . "'");
        
        while ($info = mysqli_fetch_array($selectInfo)) {
            $content .= '<tr>';
            $content .= '<td>' . $info['fname'] . '</td>';
            $content .= '<td>' . $info['lname'] . '</td>';
            $content .= '<td>' . $info['email'] . '</td>';
            $content .= '<td>' . $row['experience'] . '</td>';
            $content .= '<td>' . $row['education_level'] . '</td>';
            $content .= '<td>' . $row['cgpa'] . '</td>';
            $content .= '<td>' . $row['applied_date'] . '</td>';
            $content .= '<td>' . $row['status'] . '</td>';
            $content .= '</tr>';
        }
    }
    
    $content .= '</table>';
    
    // Print content
    $pdf->writeHTML($content, true, false, true, false, '');
    
    // Close and output PDF
    $pdf->Output('selected_candidates.pdf', 'D');
    
    // Stop execution
    exit;
}
?>
