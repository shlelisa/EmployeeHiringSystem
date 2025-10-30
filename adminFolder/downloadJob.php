<?php

require_once('tcpdf/tcpdf.php'); // Adjust the path if you are not using Composer

// Include your database connection file
include('connection.php');

// Retrieve job details from the database
$job_id = $_GET['download']; // Get the job ID from the request
$query = "SELECT * FROM job WHERE job_id = '$job_id' AND status='posted'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($row) {
    // Create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('BHU Employee Hiring System');
    $pdf->SetTitle('Job Vacancy Details');
    $pdf->SetSubject('Job Vacancy');
    $pdf->SetKeywords('TCPDF, PDF, job, vacancy, details');

    // Set default header data
    $pdf->SetHeaderData('../assets/images/logo.png', 0, 'Job Vacancy Details', 'BHU Employee Hiring System');

    // Set header and footer fonts
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

    // Set default monospaced font
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    // Set margins
    $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

    // Set auto page breaks
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    // Set image scale factor
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    // Add a page
    $pdf->AddPage();

    // Set some content to print
    $html = '
	
	<p><img style="text-align:center; width:80px; height:80px" src="../assets/images/bhuLogo.png" alt="BHU Logo" ></p>
	<p style="text-align:right;">Ref. No: ' . $row['refNumber'] . ' </p>
	<p style="text-align:right;">Date:</span> ' . $row['posted_date'] . '</p>
    <h2 style="text-align:center;">Job Vacancy</h2>
    <p style="text-align:center;">More Details About Vacancy Job</p>
    <h3>Job Title: ' . $row['job_title'] . '</h3>
    <p><b>Job Description</b><br>' . $row['job_description'] . '</p>
    <h3>Requirement Details-</h3>
    <ul>
        <li><span>Position:</span> ' . $row['position'] . '</li>
        <li><span>Job Time:</span> ' . $row['job_time'] . '</li>
        <li><span>Job Type:</span> ' . $row['job_type'] . '</li>
        <li><span>Place of Work:</span> ' . $row['place_of_work'] . '</li>
        <li><span>Education Level:</span> ' . ($row['education_level'] == 1 ? "HighSchool Diploma" : ($row['education_level'] == 2 ? "Associate Degree" : ($row['education_level'] == 3 ? "Bachelor\'s Degree" : ($row['education_level'] == 4 ? "Masters Degree" : "Doctorate(Ph.D)")))) . '</li>
        <li><span>Experience:</span> ' . $row['experience'] . '</li>
        <li><span>Salary Details:</span> ' . $row['salary_details'] . '</li>
        <li><span>Started Date:</span> ' . $row['posted_date'] . '</li>
        <li><span>Expired Date:</span> ' . $row['expired_date'] . '</li>
		
    </ul>';

    // Print text using writeHTMLCell()
    $pdf->writeHTML($html, true, false, true, false, '');

    // Add the logo under the content and center horizontally
  
    // Close and output PDF document
    $pdf->Output('job_details_' . $job_id . '.pdf', 'D');
} else {
    echo "Job details not found.";
}
?>
