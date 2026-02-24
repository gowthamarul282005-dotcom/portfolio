<?php
session_start();
include("include/dbconnect.php");
extract($_REQUEST);
$uname=$_SESSION['uname'];

if($_REQUEST['act']=="yes")
{
$uid=$_REQUEST['uid'];
$regno=$_REQUEST['regno'];
$q2=mysqli_query($connect,"select * from cw_leave where registerno='$registerno'");
$r2=mysqli_fetch_array($q2);
mysqli_query($connect,"update cw_leave set status='Approved' where id=$uid");
$msg="success";

}
if($_REQUEST['act']=="no")
{
$uid=$_REQUEST['uid'];
$regno=$_REQUEST['regno'];
$q2=mysqli_query($connect,"select * from cw_leave where registerno='$registerno'");
$r2=mysqli_fetch_array($q2);
mysqli_query($connect,"update cw_leave set status='Not Approved' where id=$uid");
$msg="Error";

}

?>
<!DOCTYPE html>
<html>
<head>
<title><?php include("include/title.php"); ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {margin:0;font-family:Arial}

.topnav {
  overflow: hidden;
  background-color: #333;
}

.topnav a {
  float: left;
  display: block;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

.active {
  background-color: #4CAF50;
  color: white;
}

.topnav .icon {
  display: none;
}

.dropdown {
    float: left;
    overflow: hidden;
}

.dropdown .dropbtn {
    font-size: 17px;    
    border: none;
    outline: none;
    color: white;
    padding: 14px 16px;
    background-color: inherit;
    font-family: inherit;
    margin: 0;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
}

.dropdown-content a {
    float: none;
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    text-align: left;
}

.topnav a:hover, .dropdown:hover .dropbtn {
  background-color: #555;
  color: white;
}

.dropdown-content a:hover {
    background-color: #ddd;
    color: black;
}

.dropdown:hover .dropdown-content {
    display: block;
}

@media screen and (max-width: 600px) {
  .topnav a:not(:first-child), .dropdown .dropbtn {
    display: none;
  }
  .topnav a.icon {
    float: right;
    display: block;
  }
}

@media screen and (max-width: 600px) {
  .topnav.responsive {position: relative;}
  .topnav.responsive .icon {
    position: absolute;
    right: 0;
    top: 0;
  }
  .topnav.responsive a {
    float: none;
    display: block;
    text-align: left;
  }
  .topnav.responsive .dropdown {float: none;}
  .topnav.responsive .dropdown-content {position: relative;}
  .topnav.responsive .dropdown .dropbtn {
    display: block;
    width: 100%;
    text-align: left;
  }
}
</style>


<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<link rel="shortcut icon" href="favicon.ico">
	
	<!-- Animate.css -->
	<link rel="stylesheet" href="css/animate.css">
	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="css/icomoon.css">
	<!-- Simple Line Icons -->
	<link rel="stylesheet" href="css/simple-line-icons.css">
	<!-- Bootstrap  -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Owl Carousel  -->
	<link rel="stylesheet" href="css/owl.carousel.min.css">
	<link rel="stylesheet" href="css/owl.theme.default.min.css">
	<!-- Style -->
	<link rel="stylesheet" href="css/style.css">


	<!-- Modernizr JS -->
	<script src="js/modernizr-2.6.2.min.js"></script>

</head>
<body>

<?php include("link_home2.php"); ?>


<!--start content area-->
  
	 <?php
if($_REQUEST['success']=="success")
{
?>
<div class="alert alert-success">
  <strong>Added Successfully...</strong>
</div>
<?php
}
if($_REQUEST['success']=="Error")
{
?>

<div class="alert alert-warning">
  <strong>Warning!</strong> This Username already exist!
</div>
<?php
}
?>

	 
	 
	  <div class="col-lg-8">
              <div class="card">
                <div class="card-header d-flex align-items-center">
                  <h2 class="h5 display display">
                    <h2>Students</h2>
                  </h2>
                </div>
                <div class="card-block">
                 
                  <form name="name" method="post">
				   <div class="form-group">
                      <label>Department</label>
                      <select name="dept" class="form-control">
					  <option value="">-Department-</option>
					  <?php
					  $dq=mysqli_query($connect,"select * from cw_dept");
					  while($dr=mysqli_fetch_array($dq))
					  {
					  ?>
					  <option><?php echo $dr['department']; ?></option>
					  <?php
					  }
					  ?>
					  </select>
                    </div>
					<div class="form-group">
                      <label>Course</label>
                      <select name="course" class="form-control">
					  <option value="">-Course-</option>
					  <?php
					  $dq=mysqli_query($connect,"select * from cw_course");
					  while($dr=mysqli_fetch_array($dq))
					  {
					  ?>
					  <option><?php echo $dr['course']; ?></option>
					  <?php
					  }
					  ?>
					  </select>
                    </div>
                   
                    <div class="form-group">       
                      <input type="submit" name="btn" value="Submit" class="btn btn-primary">
                    </div>
                  </form>
                </div>
              </div>
	 </div>
	
	 
	 <div class="container">
			  <h3></h3>
			  <p></p>   
	
			  
			           
			  <table width="45%" class="table table-bordered">
				<thead>
				  <tr>
					
					<th width="5%">AppNo</th>
					
					<th>Name</th>
					<th>Regno</th>
					<th>Reason</th>
					<th>File</th>
					<th>Status</th>
					<th>Action</th>
				  </tr>
				</thead>
				<tbody>
				<?php
				$i=0;
				$qry=mysqli_query($connect,"select * from cw_leave where dept='$dept' && course='$course' ");
				while($row=mysqli_fetch_array($qry))
				{
				$i++;
				?>
				  <tr>
					<td><?php echo $row['id']; ?></td>
					<th width="13%"><?php echo $row['name']; ?></th>
					<th width="15%"><?php echo $row['registerno']; ?></th>
					<th width="15%"><?php echo $row['reason']; ?></th>
					<th width="15%"><?php 
	  if($row['file']!="")
	  {
	  echo '<a href="download.php?file1='.$row['file'].'&folder1=upload">'.$row['file'].'</a>';
	  }
	  ?></th>
					<th width="16%"><?php echo $row['status']; ?></th>
					 <td><?php
	  if($r1['status']==1)
	  {
	  echo "Approved";
	  }
	  else if($r1['status']==2)
	  {
	  echo "Rejected";
	  }
	  else
	  {
	  echo '<a href="Leave.php?act=yes&registerno='.$row['registerno'].'&uid='.$row['id'].'">Approve</a> /';
	  echo '<a href="Leave.php?act=no&registerno='.$row['registerno'].'&uid='.$row['id'].'">Reject</a>';
	  }
	  ?></td>
					
				  </tr>
				  <?php
				  }
				  ?>
				</tbody>
	   </table>
	  </div>
	 
</body>
</html>
