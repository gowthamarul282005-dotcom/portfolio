<?php
session_start();
include("include/dbconnect.php");
extract($_REQUEST);

$uname = $_SESSION['uname'];

if (isset($btn2)) {
    $mq = mysqli_query($connect, "SELECT MAX(id) AS max_id FROM cw_attendance");
    $mr = mysqli_fetch_array($mq);
    $id = ($mr['max_id']) ? $mr['max_id'] + 1 : 1;

    $dp = date('d-m-Y');
    $dd = explode("-", $adate);
    $day = $dd[0];
    $month = $dd[1];
    $year = $dd[2];

    if (!isset($st_status) || empty($st_status)) {
        die("No attendance data received.");
    }

    foreach ($st_status as $i => $st_statuss) {
        $student_id = $gid[$i];

        $q1 = mysqli_query($connect, "SELECT * FROM cw_attendance WHERE rollno='$student_id' AND stat_date='$dp'");
        $n1 = mysqli_num_rows($q1);

        if ($n1 == 0) {
            $stat = mysqli_query($connect, "INSERT INTO cw_attendance(id,dept,semester,course,details,rollno,adate,aday,amonth,ayear,stat_date) 
            VALUES('$id','$dept','$sem','$course','$st_statuss','$student_id','$adate','$day','$month','$year','$dp')");

            if (!$stat) {
                die("Error: " . mysqli_error($connect));
            }
        }
    }

    echo '<script>alert("Attendance Taken Successfully!"); window.location.href= "add_att.php";</script>';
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
if($_REQUEST['act']=="success")
{
?>
<div class="alert alert-success">
  <strong>Added Success!</strong>
</div>
<?php
}
if($_REQUEST['act']=="wrong")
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
                    <h2>Attendance</h2>
                  </h2>
                </div>
                <div class="card-block">
                  <p></p>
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
					  <option <?php if($dept==$dr['department']) echo "selected"; ?>><?php echo $dr['department']; ?></option>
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
					  <option <?php if($course==$dr['course']) echo "selected"; ?>><?php echo $dr['course']; ?></option>
					  <?php
					  }
					  ?>
					  </select>
                    </div>
					<div class="form-group">
                      <label>Semester</label>
                      <select name="sem" class="form-control">
					  <option>-Semester-</option>
					  <option value="1" <?php if($sem=="1") echo "selected"; ?>>Semester1</option>
					  <option value="2" <?php if($sem=="2") echo "selected"; ?>>Semester2</option>
					  <option value="3" <?php if($sem=="3") echo "selected"; ?>>Semester3</option>
					  <option value="4" <?php if($sem=="4") echo "selected"; ?>>Semester4</option>
					  <option value="5" <?php if($sem=="5") echo "selected"; ?>>Semester5</option>
					  <option value="6" <?php if($sem=="6") echo "selected"; ?>>Semester6</option>
					  </select>
					  
                    </div>
                   
                    <div class="form-group">       
                      <input type="submit" name="btn" value="Submit" class="btn btn-primary">
                    </div>
					<?php
					if(isset($btn))
					{
				$q33=mysqli_query($connect,"select * from cw_attendance where dept='$dept' && semester='$sem' && course='$course' && adate='$adate'");
				$n33=mysqli_num_rows($q33);
				
				$q3=mysqli_query($connect,"select * from cw_student where dept='$dept' && semester='$sem' && course='$course' order by id");
  ?>
  <div class="form-group">
                      <label</label>
                      <input type="text" name="adate" placeholder="DD-MM-YYYY" value="<?php if($adate) echo $adate; else echo date("d-m-Y"); ?>" class="form-control">
                    </div>
  <table border="1" align="center" width="60%" class="table table-striped table-sm">
    <tr>
      <th scope="row">Regno</th>
      <th>Name</th>
      <th>Attendance</th>
    </tr>
	<?php
	$i=0;
	$radio = 0;

	while($r3=mysqli_fetch_array($q3))
	{
	$i++;
	?>
    <tr>
      <th align="left" scope="row"><?php echo $r3['regno']; ?></th>
      <td align="left"><?php echo $r3['name']; ?></td>
      <td align="left"><input name="st_status[<?php echo $radio; ?>]" type="radio" value="P" checked="checked" />
      Present
      <input name="st_status[<?php echo $radio; ?>]" type="radio" value="A" />
      Absent
	  <input type="hidden" name="gid[]" value="<?php echo $r3['regno']; ?>" />
	  </td>
    </tr>
	<?php
	        $radio++;

	}
	?>
  </table>
					<div class="form-group">       
                      <input type="submit" name="btn2" value="Submit" class="btn btn-primary">
                    </div>
					
                  </form>
                </div>
              </div>
	 </div>
	 <?php
					}
					?>
	 
</body>
</html>
