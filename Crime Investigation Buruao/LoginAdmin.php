<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "login.css">
    <title>CIB</title>
</head>
<body>
            <div class = "loginCard">
                <fieldset>
                    <legend>
                        <img src = "Images/CIB_Logo.png" alt = "CIB_logo" class = "logo_login" />
                    </legend>
                    <form action = "login_data.php" method = "post">
                        <label>Agent Key</label> <br />
                        <input type = "text" placeholder = "Enter Your Agent Key" name = "userName"/> <br />
                        
                        <label>Password</label> <br />
                        <input type = "password" placeholder = "Enter Your Password" name = "password" /> <br />

                        <button> Enter </button>
                    </form>
                </fieldset>
                </div>
            <?php
        if(isset($_COOKIE['wrongPass'])){
            echo "<p style = 'color :#ff0000; font-size: 30px;'>".$_COOKIE['wrongPass']."</p>";
        }
        unset($_COOKIE['suc']);
    ?>
</body>
</script>
</html>