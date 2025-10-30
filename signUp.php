<?php
include "connection.php";
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';



$mess="";
 if(isset($_POST['register'])){
		  
		  $username=mysqli_real_escape_string($conn,$_POST['user']);
		  $email=mysqli_real_escape_string($conn,$_POST['email']);
		  $phone=mysqli_real_escape_string($conn,$_POST['phon']);
		  $fname=mysqli_real_escape_string($conn,$_POST['fname']);
		  $lname=mysqli_real_escape_string($conn,$_POST['lname']);
		  $city=mysqli_real_escape_string($conn,$_POST['city']);
		  $country=mysqli_real_escape_string($conn,$_POST['country']);
		  
		  $birthdate=$_POST['birthdate'];
		  $created_at=date('y-m-d');
		  
		  
		  $photo=$_FILES['photo']['name'];
		  
		  $gender=$_POST['gen'];
		  $pass=md5(mysqli_real_escape_string($conn,$_POST['pass']));
		  $cpass=md5(mysqli_real_escape_string($conn,$_POST['cpass']));
  
		  $selectQuery=mysqli_query($conn,"select * from user WHERE username='$username'");
		  if($selectQuery){
		  $row1=mysqli_num_rows($selectQuery);
		  }
		  $selectQuery=mysqli_query($conn,"select * from user WHERE email='$email'");
		  if($selectQuery){
		  $row=mysqli_num_rows($selectQuery);
		  }
		    if($pass!=$cpass){
			    $mess="Password not match!";
				 header("Location: signUp.php");
				exit();
			} 
			
			if($row>0){
			    $mess="This E-mail is Already Exist!";
				 header("Location: signUp.php");
				exit();
			} 
			if($row1>0){
			    $mess="This Username is Already Exist!";
			}else{
			  move_uploaded_file($_FILES["photo"]["tmp_name"],"userPhoto/".$_FILES["photo"]["name"]);
			  
			  $random_number = rand(100000, 999999);
			  		  
			 $query="INSERT INTO user( role,code,see,fname,lname,username,password,email,gender,phone,city,country,birthdate,created_at,status,photo)
			 VALUES ('user','$random_number','no','$fname','$lname','$username','$pass','$email','$gender','$phone','$city','$country','$birthdate','$created_at','in_active','$photo')";
			 $runquery=mysqli_query($conn,$query);
			 if($runquery){		 
	
	$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'cpalelisa@gmail.com';
    $mail->Password = 'xjasjwrafopzzafx';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // or 'ssl'
    $mail->Port = 465;

    //Recipients
    $mail->setFrom('cpalelisa@gmail.com', 'Your Name');
    $mail->addAddress($email);

    //Content
    $mail->isHTML(true);
    $mail->Subject = 'Verification Code';
    $mail->Body = 'Your Verification Code is: ' . $random_number;

    // Enable verbose debug output
    $mail->SMTPDebug = 2;

    // Send email
    if ($mail->send()) {
        header("Location: userVerification.php?email=$email");
        exit();
    } else {
        $mess='Email not sent. Error: ' . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    $mess= "Message could not be sent. PHPMailer Error: {$mail->ErrorInfo}";
}
	 
			  }else{
				 $mess=mysqli_error($runquery);
			
			  } 
			  }
			  }

?>




<!DOCTYPE html>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Bule Hora University Employee Hiring System</title>
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
	<link rel="stylesheet" href="adminFolder/assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
	<link rel="stylesheet" href="adminFolder/assets/css/ready.css">
	<link rel="stylesheet" href="adminFolder/assets/css/demo.css">
<style>
body{
	background-color:whitesmoke;
}
	.center-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
   
}

.form-container {
    max-width: 90%; /* Adjust the maximum width as needed */
    width: 800px; /* Set your desired width */
    padding: 20px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
	margin: 20px 20px;
}

/* Adjustments for smaller screens */
@media (max-width: 768px) {
    .form-container {
        width: 100%;
        border-radius: 0;
    }
}

</style>
</head>

<body>
<div class="center-wrapper" style="align-items-center;  tabindex="-1" >
						
						<div style="width:800px" class="form-container">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		   
		   <form name="dept" method="post" enctype="multipart/form-data">
		   <div class="container">
			 <div class="row align-items-center">
				<div class="col-md-20">
					<div class="pd-30 card-box mb-30">
					
					
						
						

					                          
					        	<div class="row">                                               
								<h1 style="margin-left:30px;color:black"> Register New User</h1>
								
								<div class="col-md-6 col-sm-8">
								<div class="form-group">
									<label>First Name</label>
                                 <input type="text" minlength="3" maxlength="40" autocomplete="off" name="fname" required class="form-control" placeholder="First name" pattern="^\s*[^\s]{3,}\s*$">
								</div>
								</div>
								
							<div class="col-md-6 col-sm-8">
								<div class="form-group">
									<label>Last Name</label>
									<input type="text" minlength="3" maxlength="40" autocomplete="off" name="lname"required pattern="^\s*[^\s]{3,}\s*$" class="form-control" placeholder="Last name">
								</div>
								</div>
								
								 <div class="col-md-12 col-sm-12">
								 	<div class="form-group row align-items-center">
											<label style="font-size:18px" class="col-sm-1 col-form-label">Gender</label>
											<div class="col-sm-12">
												<div class="custom-control custom-radio custom-control-inline pb-0">
													<input type="radio" id="male" name="gen"  value="male" class="custom-control-input" required>
													<label class="custom-control-label" for="male">Male</label>
												</div>
												<div class="custom-control custom-radio custom-control-inline pb-0">
													<input type="radio" id="female" name="gen" value="female" class="custom-control-input" required>
													<label class="custom-control-label" for="female">Female</label>
												</div>
												<div class="custom-control custom-radio custom-control-inline pb-0">
													<input type="radio" id="other" name="gen" value="other" class="custom-control-input" required>
													<label class="custom-control-label" for="other">Other</label>
												</div>
											</div>
										</div>
								 </div>
								 


								 
							<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Phone number</label>
<input type="text" pattern="(\+251[0-9]{9}|09[0-9]{8})" autocomplete="off" name="phon" required class="form-control" placeholder="phone number">
								</div>
								</div>
								<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>E-mail</label>
<input type="email" pattern="^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\.[a-zA-Z]{2,}$" autocomplete="off" name="email" required class="form-control" placeholder="E-mail">
								</div>
								</div>
								<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Username</label>
									<input type="text" name="user" minlength="3" maxlength="40" pattern="^\s*[^\s]{3,}\s*$" class="form-control" required placeholder="Username">
								</div>
							</div>	
								<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Password</label>
									<input type="password" name="pass" class="form-control" autocomplete="off" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" minlength="8" maxlength="16" required  placeholder="Password">
								</div>
							</div>		
							<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Confirm Password</label>
									<input type="password" name="cpass" class="form-control" autocomplete="off" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" minlength="8" maxlength="16" required  placeholder="Confirm Password">
								</div>
							</div>	
							
								<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>City</label>
									<input type="text" name="city" required autocomplete="off" placeholder="City of user" class="form-control" >
								</div>
							</div>	
							
								<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label>Country</label>
									<input type="text" name="country" required autocomplete="off" placeholder="Country of user"class="form-control" >
								</div>
							</div>	
							
										<script>
        document.addEventListener('DOMContentLoaded', function () {
            const birthdateInput = document.querySelector('input[name="birthdate"]');
            
            const today = new Date();
            const year = today.getFullYear() - 20;
            const month = (today.getMonth() + 1).toString().padStart(2, '0');
            const day = today.getDate().toString().padStart(2, '0');
            const maxDate = `${year}-${month}-${day}`;

            birthdateInput.setAttribute('max', maxDate);
        });
    </script>
							
		<div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Birthdate</label>
                    <input type="date" name="birthdate"  autocomplete="off" class="form-control">
                </div>
            </div>
        </div>
    </div>
							
							
							
									
								<div class="col-md-12 col-sm-12">
								<div class="form-group">
									<label>Photo</label>
									<input type="file" name="photo" accept="image/*" class="form-control" >
								</div>
							</div>
							
							
							
						</div>
							
				    <button style="margin-left:250px;display: flex; justify-content: center; align-items: center; width: 200px; height: 50px; background-color: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer;" type="submit" name="register" class="btn btn-primary">Register</button>

					<span style="color:red"><?php echo $mess; ?></span>
						
					
							
				</div>
				
			</div>
		</div>
	</div>
	</form>
		</div>
		
		
						</div>
						</div>
						
						</div>
						
						
						
						
	<script src="adminFolder/vendors/scripts/core.js"></script>
	<script src="adminFolder/vendors/scripts/script.min.js"></script>
	<script src="adminFolder/vendors/scripts/process.js"></script>
	<script src="adminFolder/vendors/scripts/layout-settings.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="adminFolder/src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="adminFolder/src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="adminFolder/vendors/scripts/datatable-setting.js"></script></body>
						
						
						
						
						
						
						
						
						
						
						</body>
						</html>