<?php
include("header.php");
include("connection.php"); 
?>



<?php 

if(strlen(isset($_SESSION['alogin']))==0){
	echo'<script type="text/javascript">window.location="login.php?page=profile"; </script>';
}
include_once"connection.php";
// variable declaration
$message="";
$mess="";
$id="";
if(isset($_POST['update']))
{
$photo=$_FILES['photo']['name'];


if(empty($photo)){
	$selectPhoto=mysqli_query($conn,"select * from user WHERE user_id='".$_SESSION['alogin']."'");
	while($data=mysqli_fetch_array($selectPhoto)){
		$photo=$data['photo'];
		move_uploaded_file($_FILES["photo"]["tmp_name"],"NewsPhoto/".$_FILES["photo"]["name"]);
	}
}else{
	    move_uploaded_file($_FILES["photo"]["tmp_name"],"NewsPhoto/".$_FILES["photo"]["name"]);
}

$fname=mysqli_real_escape_string($conn,$_POST["fullname"]);
$gender=mysqli_real_escape_string($conn,$_POST["sel"]);
$phone=mysqli_real_escape_string($conn,$_POST["phone"]);
$email=mysqli_real_escape_string($conn,$_POST["email"]);
$username=mysqli_real_escape_string($conn,$_POST["username"]);

$updateq="UPDATE user SET fname='$fname',photo='$photo',gender='$gender',phone='$phone',username='$username',email='$email' WHERE user_id='".$_SESSION['alogin']."'";
	$run_updateq=mysqli_query($conn,$updateq);
	if($run_updateq)
	{
		$message="UPDATED";
		
	}
	else
	{
		$mess="NOT UPDATE ".mysqli_connect_error($run_updateq);
	}
	
}
?>



<?php  
						$queryselect=mysqli_query($conn,"SELECT * FROM user WHERE user_id='".$_SESSION['alogin']."'");
						while($row=mysqli_fetch_array($queryselect)){
						?>
<form method="post" enctype="multipart/form-data">
<div style="margin-left:100px;"class="row">
					<div style="margin-top:60px"class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30">
						
						<div class="pd-30 card-box height-150-p">
							<div class="profile-photo">
								
								<img id="image" style="border-radius:50%;width:100%;height:90%" src="NewsPhoto/<?php if($row['photo']==""){echo "noimage.png";}else{echo $row['photo'];} ?>" alt="profile picture">
								 <br>
								 <input type="file" accept="image/*" capture="user" name="photo"><br>
								
							
							</div>
							
							<h2 class="text-center h2 mb-0"><?php echo $row['fname']?></h2>
							
							<div class="profile-info">
								<h5 class="mb-20 h5 text-blue">Contact Information</h5>
								<ul>
									<li>
										<span>Email Address:</span>
										<?php echo $row['email'] ?>
									</li>
									<li>
										<span>Phone Number:</span>
										<?php echo $row['phone'] ?>
									</li>
									
								</ul>
							</div>
						
						
						</div>
					</div>
					<div style="margin-top:60px"class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
					
						<div class="card-box height-100-p overflow-hidden">
							<div class="col-md-12 col-sm-4">
								<div class="form-group">
									<label>Full Name</label>
									<input type="text" name="fullname" class="form-control"required value="<?php echo $row['fname']?>">
								</div>
								</div>
									<div class="col-md-12 col-sm-4">
								<div class="form-group">
									<label>Gender</label>
									<select name="sel" class="form-control">
									  <option value="Male" <?php if($row['gender']=="male"){echo"selected";}?>>Male</option>
									  <option value="Female" <?php if($row['gender']=="female"){echo"selected";}?>>Female</option>
									  <option value="Other" <?php if($row['gender']=="Other"){echo"selected";}?>>Other</option>
									</select>
									
								</div>
							</div>	
							<div class="col-md-12 col-sm-4">
								<div class="form-group">
									<label>Phone number</label>
									<input type="text" name="phone" class="form-control" required value="<?php echo $row['phone']?>">
								</div>
								</div>
									<div class="col-md-12 col-sm-4">
								<div class="form-group">
									<label>E-mail</label>
									<input type="email" name="email" class="form-control" required value="<?php echo $row['email']?>">
								</div>
								</div>
								<div class="col-md-12 col-sm-4">
								<div class="form-group">
									<label>Username</label>
									<input type="text" name="username" class="form-control" required value="<?php echo $row['username']?>">
								</div>
							</div>	
							
							<div class="col-md-6 col-sm-12">
							<input class="btn btn-primary btn-lg btn-block" type="submit" name="update" value="Save and Change">
							</div>
							<span><?php echo $mess; ?></span>
							<span><?php echo $message; ?></span>
						</div>
						
					</div>
				</div>
</form>
						<?php } ?>
	<style>
.getAbout{
	
	 background-color:white;
	 padding: 20px 20px;
	 margin: 50px 50px;
	 border-radius:20px;
}

</style>	
			
			<?php 
			
			$selectFromCand=mysqli_query($conn,"SELECT * FROM candidate WHERE user_id='".$_SESSION['alogin']."'");
			if($selectFromCand)
			{
				$num=mysqli_num_rows($selectFromCand);
				if($num>0)
				{
					
			
			
			?>
			
			<div class="getAbout">
			<h3 style="text-align:center;">You applied For the below Job</h3>
			<table class="table hover multiple-select-row data-table-export nowrap">
						
							<thead>
							
								<tr>
									<th>Position</th>
									<th>CGPA</th>
									<th>Educational Level</th>
									<th>Experience</th>
									<th>cover_letter</th>
									<th>resume</th>
									<th>applied_date</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
<?php

$select=mysqli_query($conn,"SELECT * FROM candidate WHERE user_id='".$_SESSION['alogin']."'");

if($select)
{
	$numRow=mysqli_num_rows($select);
	if($numRow>0){
		
		while($row=mysqli_fetch_array($select)){
		
		?>
		<tr>
		
		  <td>
		  
		  <?php 

              $selectPosition=mysqli_query($conn,"SELECT * FROM job WHERE job_id='".$row['job_id']."'");
			  if( $selectPosition)
			  {
				  $selectPos=mysqli_fetch_array($selectPosition);
				  echo $selectPos['position'];
			  }else{
				  $mess=mysqli_error($selectPosition);
			  }
		  ?>
		  
		  </td>
		    <td><?php echo htmlentities($row['cgpa']); ?></td>
			  <td><?php echo htmlentities($row['education_level']); ?></td>
			    <td><?php echo htmlentities($row['experience']); ?></td>
				  <td>
				  
				   <?php
        if ($row['cover_letter'] == "") {
            echo "Cover letter not found";
        } else {
            $coverLetterPath = "userResumes/".$row['cover_letter'];
            echo '<a href="' . $coverLetterPath . '" target="_blank">' . $row['cover_letter'] . '</a>';
        }
        ?>
				  
				  
				  </td>
				  
				    <td>
					
					 <?php
        if ($row['cover_letter'] == "") {
            echo "Cover letter not found";
        } else {
            $coverLetterPath = "userResumes/".$row['resume'];
            echo '<a href="' . $coverLetterPath . '" target="_blank">' . $row['resume'] . '</a>';
        }
        ?>
					
					</td>
					  <td><?php echo htmlentities($row['applied_date']); ?></td>
					    <td><?php echo htmlentities($row['status']); ?></td>
		
		
		
		
		
		</tr>
		
		
		
		
	<?php	
	}
	}
}else{
	
	$mess=mysqli_error($select);
}

?>											
			</tbody>
			</table>
			
			
			
			
			<h3 style="text-align:center;">Exam Status </h3>
			<table class="table hover multiple-select-row data-table-export nowrap">
						
							<thead>
							
								<tr>
									<th>Position</th>
									<th>Exam Date</th>
									<th>Exam Mark</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
<?php

$select=mysqli_query($conn,"SELECT * FROM selected_candidate_for_exam WHERE user_id='".$_SESSION['alogin']."'");

if($select)
{
	$numRow=mysqli_num_rows($select);
	if($numRow>0){
		
		while($row=mysqli_fetch_array($select)){
		
		?>
		<tr>
		
		  <td>
		  
		  <?php 

              $selectPosition=mysqli_query($conn,"SELECT * FROM job WHERE job_id='".$row['job_id']."'");
			  if( $selectPosition)
			  {
				  $selectPos=mysqli_fetch_array($selectPosition);
				  echo $selectPos['position'];
			  }else{
				  $mess=mysqli_error($selectPosition);
			  }
		  ?>
		  
		  </td>
		    <td><?php echo htmlentities($row['exam_date']); ?></td>
			  <td><?php echo htmlentities($row['exam']); ?></td>
					    <td><?php echo htmlentities($row['status']); ?></td>
		
		</tr>
		
		
		
		
	<?php	
	}
	}
}else{
	
	$mess=mysqli_error($select);
}

?>											
			</tbody>
			</table>
			
			
			
				<h3 style="text-align:center;">Interview Status </h3>
			<table class="table hover multiple-select-row data-table-export nowrap">
						
							<thead>
							
								<tr>
									<th>Position</th>
									<th>Interview Date</th>
									<th>Interview Mark</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
<?php

$select=mysqli_query($conn,"SELECT * FROM interview WHERE user_id='".$_SESSION['alogin']."'");

if($select)
{
	$numRow=mysqli_num_rows($select);
	if($numRow>0){
		
		while($row=mysqli_fetch_array($select)){
		
		?>
		<tr>
		
		  <td>
		  
		  <?php 

              $selectPosition=mysqli_query($conn,"SELECT * FROM job WHERE job_id='".$row['job_id']."'");
			  if( $selectPosition)
			  {
				  $selectPos=mysqli_fetch_array($selectPosition);
				  echo $selectPos['position'];
			  }else{
				  $mess=mysqli_error($selectPosition);
			  }
		  ?>
		  
		  </td>
		    <td><?php echo htmlentities($row['interview_date']); ?></td>
			<td><?php echo htmlentities($row['interview_mark']); ?></td>
			<td><?php echo htmlentities($row['status']); ?></td>
		
		</tr>
		
		
		
		
	<?php	
	}
	}
}else{
	
	$mess=mysqli_error($select);
}

?>											
			</tbody>
			</table>
			
			
			</div>


			<?php 	
			}
			}else{
				$mess=mysqli_error($selectFromCand);
			}
			?>
				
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

<?php  include"footer.php";  ?>