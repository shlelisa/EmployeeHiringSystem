
 <style>
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        caption {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .button-container {
            margin-top: 20px;
        }

        .button {
            padding: 10px 20px;
            margin-right: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .button.print {
            background-color: #008CBA;
        }

        .button.csv {
            background-color: #f44336;
        }
    </style>

<table style="border: 1;">
    <thead>
        <caption>Candidates who are selected for Exam</caption>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Experience</th>
            <th>Education Level</th>
            <th>CGPA</th>
            <th>Applied Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include "connection.php";
$job_id ="";
        if (isset($_GET['job_id'])) {
            $job_id = $_GET['job_id'];

            $sql = mysqli_query($conn, "SELECT * FROM candidate WHERE job_id='$job_id' AND status='selected'");

            while ($row = mysqli_fetch_array($sql)) {
                $selectInfo = mysqli_query($conn, "SELECT * FROM user WHERE user_id='" . $row['user_id'] . "'");

                while ($info = mysqli_fetch_array($selectInfo)) {
        ?>
                    <tr>
                        <td><?php echo htmlentities($info['fname']); ?></td>
                        <td><?php echo htmlentities($info['lname']); ?></td>
                        <td><?php echo htmlentities($info['email']); ?></td>
                        <td><?php echo htmlentities($row['experience']); ?></td>
                        <td><?php echo htmlentities($row['education_level']); ?></td>
                        <td><?php echo htmlentities($row['cgpa']); ?></td>
                        <td><?php echo htmlentities($row['applied_date']); ?></td>
                        <td><?php echo htmlentities($row['status']); ?></td>
                    </tr>
        <?php
                }
            }
        }
        ?>
    </tbody>
</table>
<div class="button-container">
    <button class="button print" onclick="window.print()">Print</button>
    <a href="export_csv.php?job_id=<?php echo $job_id; ?>" class="button csv">Export to CSV</a>
    <a href="export_pdf.php?job_id=<?php echo $job_id; ?>" class="button pdf">Export to PDF</a>
</div>

