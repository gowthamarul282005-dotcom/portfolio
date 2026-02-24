<?php
session_start();
include("include/dbconnect.php");
extract($_REQUEST);
$uname=$_SESSION['uname'];
$month=date("m");
$year=date("Y");
$q1=mysqli_query($connect,"select * from cw_student where uname='$uname'");	
$r1=mysqli_fetch_array($q1);
$regnum=$r1['regno'];	

$photo=$uname.".jpg";
$dept=$r1['dept'];
$course=$r1['course'];
$semester=$r1['semester'];
$sem=$r1['semester'];
$q33=mysqli_query($connect,"select * from cw_student where dept='$dept' && semester='$semester' && course='$course' order by id");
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


<!--start content area-->
<div class="row">
    <!-- Left Column -->
    <div class="col-lg-4">
        <!-- Student Profile Card -->
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Admission No.: <?php echo $r1['id']; ?></h4>
            </div>
            <div class="card-body text-center">
                <img src="photo/<?php echo $photo; ?>" width="120" height="150" class="mb-3" />
                <h5><?php echo $r1['name']; ?></h5>
                <p><?php echo $r1['dept'] . " - " . $r1['course']; ?></p>
                <p><strong>Reg No.:</strong> <?php echo ($r1['regno']) ? $r1['regno'] : "-"; ?></p>
                <p><strong>Ref:</strong> <?php echo $r1['uname']; ?></p>
            </div>
        </div>

        <!-- Time Table Card -->
        <div class="card mt-3">
            <div class="card-header d-flex align-items-center">
                <h4>Time Table</h4>
            </div>
            <div class="card-body">
                <p>
                <?php
                  $day = date("D");
                  $day_orders = array(
                      "Mon" => "First Day Order",
                      "Tue" => "Second Day Order",
                      "Wed" => "Third Day Order",
                      "Thu" => "Fourth Day Order",
                      "Fri" => "Fifth Day Order",
                      "Sat" => "Sixth Day Order"
                  );

                  // Check if the key exists in the array before accessing it
                  echo isset($day_orders[$day]) ? $day_orders[$day] : "No Classes Today";
                  ?>

                </p>
            </div>
        </div>
    </div>

    <!-- Middle Column -->
    <div class="col-lg-4">
        <!-- Attendance Card -->
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Attendance</h4>
            </div>
            <div class="card-body">
                <?php
                $q111 = mysqli_query($connect, "SELECT * FROM cw_student WHERE uname='$uname'");
                $r12 = mysqli_fetch_array($q111);

                $rollno = $r12['regno'];
                $sem = $r12['semester'];
                $dept = $r12['dept'];
                $course = $r12['course'];
                $current_month = date('m');

                // Fetch attendance
                $total_days = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM cw_attendance WHERE semester='$sem' AND dept='$dept' AND course='$course' AND rollno='$rollno'"));
                $present_days = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM cw_attendance WHERE semester='$sem' AND dept='$dept' AND course='$course' AND rollno='$rollno' AND details='P'"));
                $total_month_days = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM cw_attendance WHERE semester='$sem' AND dept='$dept' AND course='$course' AND rollno='$rollno' AND amonth='$current_month'"));
                $present_month_days = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM cw_attendance WHERE semester='$sem' AND dept='$dept' AND course='$course' AND rollno='$rollno' AND details='P' AND amonth='$current_month'"));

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
            </div>
        </div>

        <!-- Exam Results Card -->
        <div class="card mt-3">
            <div class="card-header d-flex align-items-center">
                <h4>Exam Results</h4>
            </div>
            <div class="card-body">
                <?php
                $q3 = mysqli_query($connect, "SELECT * FROM cw_test WHERE regno='$rollno'");
                if (mysqli_num_rows($q3) > 0) {
                    $r3 = mysqli_fetch_array($q3);
                    echo "Result: <a href='getresult.php?regno=" . $r3['regno'] . "' target='_blank'>Click Here</a>";
                } else {
                    echo "No Results Available.";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
        <!-- News / Events Card -->
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>News / Events</h4>
            </div>
            <div class="card-body">
                <?php
                $q4 = mysqli_query($connect, "SELECT * FROM cw_news WHERE dept='$dept' ORDER BY id DESC");
                if (mysqli_num_rows($q4) > 0) {
                    while ($r4 = mysqli_fetch_array($q4)) {
                        echo "<h5>" . $r4['title'] . "</h5>";
                        echo "<p>" . $r4['news'] . "</p>";
                        echo "<small class='text-muted'>" . $r4['rdate'] . "</small><hr>";
                    }
                } else {
                    echo "No News or Events Available.";
                }
                ?>
            </div>
        </div>
    </div>
</div>


</body>
</html>
