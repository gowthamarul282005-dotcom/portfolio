<div class="topnav" id="myTopnav">
  <a href="staffhome.php" class="active">Staff Home</a>
  <a href="add_att.php" >Take Attendance</a>
  <a href="Leave.php" >Approve Leave</a>
  <a href="add_eva.php" >Result</a>
 <a href="logout.php">Logout</a>
  </div> 
  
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