<?php
session_start();
include("include/dbconnect.php");
extract($_POST);
$msg="";
if(isset($_POST['login']))
{
$uname=$_POST['uname'];
$pwd=$_POST['pwd'];

 if(trim($uname=="")) { $msg = "Enter the Username"; }
 else if(trim($pwd=="")) { $msg = "Enter the Password"; }
	else
	{
		if($uname=="admin")
		{
			$qry = "SELECT * FROM admin WHERE username='$uname' && password ='$pwd'";
			$exe=mysqli_query($connect,$qry)or die("admin check error </br>".mysqli_error());
			$num=mysqli_num_rows($exe);
				if($num==1)
				{
				$_SESSION['uname']=$uname;
				header("location:admin.php");
				}
				else
				{
				$msg="admin Login Incorrect!";
				}
		}
		else
		{
			$qry = "select * from register where username='$uname' && password='".md5($pwd)."'";
			$exe=mysqli_query($connect,$qry);
			$num=mysqli_num_rows($exe);
				if($num==1)
				{
				$_SESSION['uname']=$uname;
				header("location:user_page1.php");
				}
				else
				{
				$msg="Login Incorrect!";
				}	
		}
	}	
	
}
?>
<html>
<head>
<title><?php include("include/title.php"); ?></title>
<link href="style.css" rel="stylesheet" type="text/css">
<link rel="shortcut icon" href="site_img/book.png"/>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF" class="border">
    <tr>
      <td colspan="2" align="center" class="heading"><p>
        <?php include("include/title.php"); ?>
      </p>
        <p><img src="site_img/campus.jpg" alt="book" width="900" height="200" /> </p></td>
    </tr>
    <tr>
      <td colspan="2" align="center" class="subhead"><a href="index.php">HOME</a>&nbsp;&nbsp;|&nbsp;&nbsp; <a href="login.php">LOGIN</a>&nbsp;&nbsp;</td>
    </tr>
    <tr>
      <td width="60%" align="center"><p><br>
        </p>
        <table width="84%" height="420" border="0" cellpadding="0" cellspacing="0" class="border2">
          <tr>
            <td align="center"><img src="images/Lib-image2.jpg" width="212" height="206"></td>
          </tr>
          <tr>
            <td align="center"><img src="images/Lib-images1.jpg" width="275" height="183"></td>
          </tr>
        </table>
        <p>&nbsp;</p>
        <p class="style1">&nbsp;</p>
        <p>&nbsp;</p>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
      <p>&nbsp;</p></td>
      <td width="40%" align="center" valign="top"><p class="style1">&nbsp;</p>
        <p class="style1"><img src="site_img/1300629463_Login.png" alt="login" width="128" height="128"></p>
        <p class="style1"><?php echo $msg; ?></p>
        <table width="288" height="152" border="0" cellpadding="5" cellspacing="0" class="border2">
          <tr>
            <td colspan="2" align="center"><strong>Login</strong></td>
          </tr>
          <tr>
            <td width="94">Username</td>
            <td width="90"><input type="text" name="uname" /></td>
          </tr>
          <tr>
            <td>Password</td>
            <td><input type="password" name="pwd" /></td>
          </tr>
          <tr>
            <td colspan="2" align="center"><input type="submit" name="login" value="Login" /></td>
          </tr>
        </table>
      <p><a href="register.php"><span class="style1"><img src="site_img/sign_up_button.jpg" alt="sing up" width="192" height="141"></span></a></p>
      <p><a href="register.php"></a></p></td>
    </tr>
    <tr>
      <td colspan="2" align="center" class="subhead">&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>
