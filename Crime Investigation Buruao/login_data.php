<?php
  session_start();
  $name = $_POST["userName"]; 
  $pass = $_POST["password"];
  $servername = "localhost";
  $username = "root";
  $password = "";
  $database = "dbms";
  $conn = mysqli_connect($servername, $username, $password, $database);

  if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
  }
  else{
  echo "Connected successfully";
  }
        $cmd = "SELECT `UnserName`, `PASSWORD` FROM `logininfo` WHERE UnserName = '".$name."' AND  PASSWORD = '".$pass."'";
        $DB_Query = mysqli_query($conn, $cmd);
        $rowNum = mysqli_num_rows($DB_Query);
        echo $cmd;
        echo $rowNum;
        if($rowNum > 0 )
        { 
            $_SESSION['User_Name'] = $name;
            header("location: adminProfile.php"); 
        }
        else
        {
            setcookie("wrongPass", "Access Denied!!! Wrong Password!", time()+10);
            header("location: LoginAdmin.php"); 
        }
?>




