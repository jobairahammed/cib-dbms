<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $con = mysqli_connect("localhost", "root", "", "dbms");
        $cmd = "Select * from `logininfo`";
        $result = mysqli_query($con, $cmd);
        if(mysqli_num_rows($result) > 0){
            while($row = $result -> fetch_assoc()){
                echo "<tr><td>".$row["UnserName"]."</td><td>".$row["PASSWORD"]."</td></tr>";
            }
        }
    ?>
    
</body>
</html>