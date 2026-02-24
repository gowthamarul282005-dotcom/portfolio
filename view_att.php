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

$q33=mysqli_query($connect,"select * from cw_student where dept='$dept' && semester='$sem' && course='$course' order by id");
while($r33=mysqli_fetch_array($q33))
{
$su++;
	if($uname==$r33['uname'])
	{
	$sid=$su;
	}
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
<style type="text/css">
.box1
{
background-color:#CCCCCC;
width:50px;
height:50px;
border:#000000 1px solid;
}
.box2
{
background-color:#99CCFF;
width:50px;
height:50px;
border:#000000 1px solid;
}
.box3
{
background-color:#EAEAEA;
width:50px;
height:50px;
border:#000000 1px solid;
}
.box4
{
background-color:#99CC99;
width:50px;
height:50px;
border:#000000 1px solid;
}
.box5
{
background-color:#FF0000;
width:50px;
height:50px;
border:#000000 1px solid;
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

    <style type="text/css">
<!--
.box6 {background-color:#FFFF33;
width:50px;
height:50px;
border:#000000 1px solid;
}
-->
    </style>
</head>
<body>

<?php include("link_home.php"); ?>

<center>
<!--start content area-->
<div class="col-lg-4">
    <!-- Attendance Card -->
    <div class="card">
        <div class="card-header d-flex align-items-center">
            <h4>Attendance</h4>
        </div>
        <div class="card-body">
            <?php
            // Fetch student details
            $q111 = mysqli_query($connect, "SELECT regno, semester, dept, course FROM cw_student WHERE uname='$uname'");
            $r12 = mysqli_fetch_assoc($q111);

            $rollno = $r12['regno'];
            $sem = $r12['semester'];
            $dept = $r12['dept'];
            $course = $r12['course'];
            $current_month = date('m');
            $year = date('Y');

            // Fetch attendance details
            $attendance_query = "SELECT details, amonth FROM cw_attendance WHERE semester='$sem' AND dept='$dept' AND course='$course' AND rollno='$rollno'";
            $attendance_result = mysqli_query($connect, $attendance_query);

            $total_days = 0;
            $present_days = 0;
            $total_month_days = 0;
            $present_month_days = 0;

            while ($row = mysqli_fetch_assoc($attendance_result)) {
                $total_days++;
                if ($row['details'] == 'P') {
                    $present_days++;
                }
                if ($row['amonth'] == $current_month) {
                    $total_month_days++;
                    if ($row['details'] == 'P') {
                        $present_month_days++;
                    }
                }
            }

            // Calculate Attendance Percentage
            $semester_attendance = ($total_days > 0) ? round(($present_days / $total_days) * 100, 2) : 0;
            $month_attendance = ($total_month_days > 0) ? round(($present_month_days / $total_month_days) * 100, 2) : 0;
            ?>

            <table class="table text-center">
                <tr><th>Month</th><td><?php echo $total_month_days; ?> days</td></tr>
                <tr><th>Present</th><td><?php echo $present_month_days; ?> days</td></tr>
                <tr><th>Monthly Attendance</th><td><?php echo $month_attendance; ?>%</td></tr>
                <tr><th>Semester</th><td><?php echo $total_days; ?> days</td></tr>
                <tr><th>Present</th><td><?php echo $present_days; ?> days</td></tr>
                <tr><th>Semester Attendance</th><td><?php echo $semester_attendance; ?>%</td></tr>
            </table>

            <h5 class="mt-3 text-center">Attendance Calendar</h5>
            <div class="calendar">
                <?php
$month = isset($_REQUEST['month']) ? $_REQUEST['month'] : date('m');
$year = isset($_REQUEST['year']) ? $_REQUEST['year'] : date('Y');

                $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                $first_day_of_month = date('w', strtotime("$year-$month-01"));

                echo "<table class='table table-bordered text-center'>";
                echo "<tr><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>";

                $day_count = 1;
                echo "<tr>";
                for ($i = 0; $i < $first_day_of_month; $i++) {
                    echo "<td></td>"; 
                }

                for ($day = 1; $day <= $days_in_month; $day++) {
                    $date_check = "$year-$month-" . str_pad($day, 2, '0', STR_PAD_LEFT);
					$query = "SELECT details FROM cw_attendance WHERE semester='$sem' AND dept='$dept' AND course='$course' AND rollno='$rollno' AND aday='$day' AND amonth='$month' AND ayear='$year'";
					$result = mysqli_query($connect, $query);
					
					if (!$result) {
						die("Query Error: " . mysqli_error($connect)); // Debugging step
					}
					
					$row = mysqli_fetch_assoc($result);
					$attendance_status = isset($row['details']) ? $row['details'] : null; // Works in all PHP versions
					
                    $class = "bg-danger"; // Default for absent
                    if ($attendance_status == 'P') {
                        $class = "bg-success";
                    } elseif ($attendance_status == 'H') {
                        $class = "bg-warning";
                    }

                    echo "<td class='$class'>$day</td>";
                    if (($day + $first_day_of_month) % 7 == 0) {
                        echo "</tr><tr>";
                    }
                }
                echo "</tr></table>";
                ?>
            </div>

            <h5 class="mt-3 text-center">Legend</h5>
            <table class="table table-bordered text-center">
                <tr><td class="bg-success">Present</td><td class="bg-warning">Half Day</td><td class="bg-danger">Absent</td></tr>
            </table>
        </div>
    </div>
</div>


</body>
</html>
