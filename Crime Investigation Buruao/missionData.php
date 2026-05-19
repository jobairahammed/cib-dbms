<?php
    $Mname = $_POST["MissionName"]; $Mcode = $_POST["MissionCode"]; $sdate = $_POST["Sdate"]; $cdate = $_POST["Cdate"];
    $teamName = $_POST["TeamName"]; $criminalName = $_POST["CriminalName"]; $remarks = $_POST["Remarks"];

    $con = mysqli_connect("localhost","root","","dbms");
    $cmd1 = "INSERT INTO `mission_details`(`Mission_Code`, `Name`, `Start_Date`, `Closing_Date`) VALUES ('".$Mcode."','".$Mname."','".$sdate."','".$cdate."')";
    echo "<br/>".$cmd1;
    $cmd2 = "INSERT INTO `mission_feed_back`(`Mission_Code`, `Mission_Name`, `Team_Name`, `Main_Criminal`, `Remarks`) VALUES ('".$Mcode."','".$Mname."','".$teamName."','".$criminalName."','".$remarks."')";
    echo "<br/>".$cmd2;
    mysqli_query($con, $cmd1); mysqli_query($con, $cmd2); 
    header("location: missions.php");
?>