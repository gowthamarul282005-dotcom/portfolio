<div class="topnav" id="myTopnav">
  <a href="admin.php" class="active">News</a>
  <div class="dropdown">
    <button class="dropbtn">Student
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">
      <a href="add_dept.php">Department</a>
      <a href="add_course.php">Course</a>
      <a href="add_subject.php">Subject</a>
	  <a href="register.php">New Student</a>
	  <a href="view_student.php">View Students</a>

	  <a href="change_pass.php">Change Password</a>
    </div>
  </div> 
  <div class="dropdown">
    <button class="dropbtn">Academics 
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">
      <a href="add_table.php">Timetable</a>
      <a href="addexam.php">Exam</a>
      <a href="addfees.php">Fees</a>
     
	  <!--<a href="add_eva.php">Evaluation</a>-->
    </div>
  </div> 
  <a href="logout.php">Logout</a>
  <a href="javascript:void(0);" style="font-size:15px;" class="icon" onClick="myFunction()">&#9776;</a>
</div>


<script>
function myFunction() {
    var x = document.getElementById("myTopnav");
    if (x.className === "topnav") {
        x.className += " responsive";
    } else {
        x.className = "topnav";
    }
}
</script>