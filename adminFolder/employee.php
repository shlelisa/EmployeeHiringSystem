
<?php  include"adminHeader.php"; ?>
				
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="vendors/images/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="vendors/images/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="vendors/images/favicon-16x16.png">


	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">

	
</head>
			<?php  
			 include("connection.php");
			 $mess="";
			 $message="";
			 
if(isset($_GET['notification'])){
	$id=$_GET['notification'];
	$query=mysqli_query($conn,"UPDATE employee SET see='yes' WHERE id='$id'");
                
}			 
			 
if(isset($_GET['id']))
{
	$id=$_GET['id'];
	$deletequery="DELETE FROM employee WHERE id='$id'";
	$rundeletequery=mysqli_query($conn,$deletequery);
	if($rundeletequery){
	  $message="Employee ".$id." Data deleted";
	}else{
		 $mess=mysqli_error($rundeletequery);
		}
} 


if(isset($_POST['updateEmployee']))
{
	$id=$_POST['id'];
	$startDate=$_POST['start_date'];
	$endDate=$_POST['end_date'];
	
	
	$updateQuery=mysqli_query($conn,"UPDATE employee SET start_date='$startDate', end_date='$endDate' WHERE id='$id'");
	 
	if($updateQuery)
	{
		  $message="Employee ".$id." Data Updated";
	}else{
		$mess=mysqli_error($updateQuery);
	}
	
}




			?>

			
			<!-- Export Datatable start -->
				<br><br><br>
				<div style="margin-left:300px;padding:50px;margin-right:30px;margin-top:30px"class="card-box mb-20">
					
					<div class="pd-2">
						<h4 style="text-align:center" class="text-blue h4">Employee Details</h4>
						<span style="color:red"><?php echo $mess; ?></span>
						<span style="color:green"><?php echo $message; ?></span>
					</div>
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
						
							<thead>
								<tr>

	
	
		
									<th>Employee id</th>
									<th>User id</th>
									<th>candidate id</th>
									<th>Job id</th>
									<th>Work in</th>
									<th>photo</th>
									<th>Position</th>
									
									<th>Start Date</th>
									<th>End date</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
							
<?php
$sql=mysqli_query($conn,"select * from employee");

while($row=mysqli_fetch_array($sql))
{

  ?>	
	
								<tr>
								<td><?php echo htmlentities($row['id']);?></td>
									<td><?php echo htmlentities($row['user_id']);?></td>
									<td><?php echo htmlentities($row['candidate_id']);?></td>
									<td><?php echo htmlentities($row['job_id']);?></td>
									
									<td><?php echo htmlentities($row['work_in']);?></td>
									
									<td><?php echo htmlentities($row['photo']);?></td>
									
									<td><?php echo htmlentities($row['role']);?></td>
									
									<td><?php echo htmlentities($row['start_date']);?></td>
									
									<td><?php echo htmlentities($row['end_date']);?></td>
									<td>
              						<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
											    <a class="dropdown-item" data-toggle="modal" type="button" data-target="#update_modal<?php echo $row['id']?>"><p style="color: royalblue;"><i class="fa fa-edit"></i> Edit</p></a> 
												<a class="dropdown-item" href="?id=<?php echo $row['id']?>"><i class="dw dw-delete"></i>Delete</a>
													
											</div>
										</div>
										</td>
										
								<!-- modal edit class-->
		<div style="margin-left:300px" class="modal fade bs-example-modal-xl" id="update_modal<?php echo $row['id']?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-xl modal-dialog-centered">
						<form name="dept" method="post" enctype="multipart/form-data">
						<div style="width:800px" class="modal-content">
						
						  <div style="width:800px" class="modal-body">
						  <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		                  <div class="container">
			              <div class="row align-items-center">
				<div class="col-md-12">
					<div class="pd-20 card-box mb-30">
					
					<div class="pull-center">
						<center><h4><p class="mb-30">Update Employee Information</p></h4></center>
						</div>
						
						<div class="row">
						<input type="hidden" name="id" value="<?php echo $row['id']?>">
							
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>Start Date</label><br>
									<input type="date" name="start_date" class="form-control"  value="<?php echo $row['start_date']?>">
								</div>
							</div>	
							<div class="col-md-4 col-sm-12">
								<div class="form-group">
									<label>End Date</label><br>
									<input type="date" name="end_date" class="form-control"  value="<?php echo $row['end_date']?>">
								</div>
							</div>	
							
                             
						</div>
							
							
					</div>
							
				</div>
			</div>
		</div>
	</div>
		</div>
		
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" name="updateEmployee" class="btn btn-primary">Save changes</button>
				
						</div>
				<span style="color:green"><?php echo $mess; ?></span>
				<span style="color:red"><?php echo $message; ?></span>
						</div>
						</div>
						</div>
						</form>
									
								</tr>
								
<?php }?>
								
							</tbody>
						</table>
					</div>
				</div>
				<!-- Export Datatable End -->
					<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script></body>

<?php  include"adminfooter.php"; ?>