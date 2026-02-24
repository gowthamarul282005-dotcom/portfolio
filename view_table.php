<?php
session_start();
include("include/dbconnect.php");
extract($_REQUEST);
$uname=$_SESSION['uname'];

$q1=mysqli_query($connect,"select * from cw_student where uname='$uname'");	
$r1=mysqli_fetch_array($q1);	
$photo=$uname.".jpg";
$dept=$r1['dept'];
$course=$r1['course'];
$sem=$r1['semester'];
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

<?php include("link_home.php"); ?>
  <?php
if($_REQUEST['act']=="success")
{
?>
<div class="alert alert-success">
  <strong>Added Success!</strong>
</div>
<?php
}
?>

<!--start content area-->
 <div class="col-lg-6">
              <div class="card">
                <div class="card-header d-flex align-items-center">
                  <h2 class="h5 display">Time Table</h2>
                </div>
                <div class="card-block">
				<form name="name" method="post">
				
					
					<?php
					
  $q3=mysqli_query($connect,"select * from cw_time_table where dept='$dept' && course='$course' && semester='$sem'");
	$n3=mysqli_num_rows($q3);
	if($n3>0)
	{
	$r3=mysqli_fetch_array($q3);
	$a1=explode("|",$r3['day1']);
	$a2=explode("|",$r3['day2']);
	$a3=explode("|",$r3['day3']);
	$a4=explode("|",$r3['day4']);
	$a5=explode("|",$r3['day5']);
	$a6=explode("|",$r3['day6']);
	}
  ?>
                  <table width="79%" class="table table-striped table-sm">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th class="badge-success">Period/Days</th>
                        <th class="badge-success">T1<br>
                          08:45AM<br>
                          09:35AM</th>
                        <th class="badge-success">T2<br>
09:35AM<br>
10:25AM</th>
                        <th class="badge-success">T3<br>
10:40AM<br>
11:30AM</th>
                        <th class="badge-success">T4<br>
11:30AM<br>
12:20PM</th>
                        <th class="badge-success">T5<br>
01:30PM<br>
02:20PM</th>
                        <th class="badge-success">T6<br>
02:20PM<br>
03:10PM</th>
                        <th class="badge-success">T7<br>
03:10PM<br>
04:00PM</th>
                        <th class="badge-success">T8<br>
04:00PM<br>
04:40PM</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <th scope="row">&nbsp;</th>
                        <td>&nbsp;</td>
                        <td colspan="4" align="center">Session1</td>
                        <td colspan="4" align="center">Session2</td>
                      </tr>
                      <tr>
                        <th scope="row">1</th>
                        <td class="alert-info">Monday</td>
                        <th scope="row"><?php echo $a1[0]; ?></th>
                        <th scope="row"><?php echo $a1[1]; ?></th>
                        <th scope="row"><?php echo $a1[2]; ?></th>
                        <th scope="row"><?php echo $a1[3]; ?></th>
                        <th scope="row"><?php echo $a1[4]; ?></th>
                        <th scope="row"><?php echo $a1[5]; ?></th>
                        <td scope="row"><?php echo $a1[6]; ?></td>
                        <td scope="row"><?php echo $a1[7]; ?></td>
                      </tr>
                      <tr>
                        <th scope="row">2</th>
                        <td class="bg-warning">Tuesday</td>
                        <th scope="row"><?php echo $a2[0]; ?></th>
                        <th scope="row"><?php echo $a2[1]; ?></th>
                        <th scope="row"><?php echo $a2[2]; ?></th>
                        <th scope="row"><?php echo $a2[3]; ?></th>
                        <th scope="row"><?php echo $a2[4]; ?></th>
                        <th scope="row"><?php echo $a2[5]; ?></th>
                        <td scope="row"><?php echo $a2[6]; ?></td>
                        <td scope="row"><?php echo $a2[7]; ?></td>
                      </tr>
                      <tr>
                        <th scope="row">3</th>
                        <td class="alert-info">Wednesday</td>
                        <th scope="row"><?php echo $a3[0]; ?></th>
                        <th scope="row"><?php echo $a3[1]; ?></th>
                        <th scope="row"><?php echo $a3[2]; ?></th>
                        <th scope="row"><?php echo $a3[3]; ?></th>
                        <th scope="row"><?php echo $a3[4]; ?></th>
                        <th scope="row"><?php echo $a3[5]; ?></th>
                        <td scope="row"><?php echo $a3[6]; ?></td>
                        <td scope="row"><?php echo $a3[7]; ?></td>
                      </tr>
                      <tr>
                        <th scope="row">4</th>
                        <td class="bg-warning">Thursday</td>
                        <th scope="row"><?php echo $a4[0]; ?></th>
                        <th scope="row"><?php echo $a4[1]; ?></th>
                        <th scope="row"><?php echo $a4[2]; ?></th>
                        <th scope="row"><?php echo $a4[3]; ?></th>
                        <th scope="row"><?php echo $a4[4]; ?></th>
                        <th scope="row"><?php echo $a4[5]; ?></th>
                        <td scope="row"><?php echo $a4[6]; ?></td>
                        <td scope="row"><?php echo $a4[7]; ?></td>
                      </tr>
                      <tr>
                        <th scope="row">5</th>
                        <td class="alert-info">Friday</td>
                        <th scope="row"><?php echo $a5[0]; ?></th>
                        <th scope="row"><?php echo $a5[1]; ?></th>
                        <th scope="row"><?php echo $a5[2]; ?></th>
                        <th scope="row"><?php echo $a5[3]; ?></th>
                        <th scope="row"><?php echo $a5[4]; ?></th>
                        <th scope="row"><?php echo $a5[5]; ?></th>
                        <td scope="row"><?php echo $a5[6]; ?></td>
                        <td scope="row"><?php echo $a5[7]; ?></td>
                      </tr>
                      <tr>
                        <th scope="row">6</th>
                        <td class="bg-warning">Saturday</td>
                        <td scope="row"><?php echo $a6[0]; ?></td>
                        <td scope="row"><?php echo $a6[1]; ?></td>
                        <td scope="row"><?php echo $a6[2]; ?></td>
                        <td scope="row"><?php echo $a6[3]; ?></td>
                        <td scope="row"><?php echo $a6[4]; ?></td>
                        <td scope="row"><?php echo $a6[5]; ?></td>
                        <td scope="row"><?php echo $a6[6]; ?></td>
                        <td scope="row"><?php echo $a6[7]; ?></td>
                      </tr>
                    </tbody>
                  </table>
				 
				  
				 
					</form>
					
				  
                </div>
              </div>
            </div>
	 
	 
	 
 
 
 
</body>
</html>
