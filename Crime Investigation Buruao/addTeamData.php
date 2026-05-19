<?php
    $name = $_POST["TName"]; $ID = $_POST["ID"];
    $con = mysqli_connect("localhost","root","","dbms");
    $cmd1 = "INSERT INTO `teams`(`Team_Name`, `Agent_Key`) VALUES ('".$name."','".$ID."')";
    echo $cmd1;
    mysqli_query($con, $cmd1);
    header("location: teams.php");
?>