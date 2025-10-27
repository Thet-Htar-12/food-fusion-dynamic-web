<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


    <script>
        window.onload = function () {
            <?php if (isset($_SESSION["error"])): ?>
                document.getElementById("popup2").style.display = "block";
            <?php endif; ?>
            <?php if (isset($_SESSION["errors"]) || isset($_SESSION["successful"])): ?>
            document.getElementById("popup1").style.display = "block";
            <?php endif; ?>
            <?php if (isset($_SESSION["reset-error"]) || isset($_SESSION["reset-success"])): ?>
            document.getElementById("popup3").style.display = "block";
            <?php endif; ?>
        };
    </script>
</head>
<body>
    <div class="popup" id="popup1">
        <form class="popupform" action="register.php" method="POST" enctype="multipart/form-data">
            <div class="btnclose" onclick="closepopup('popup1')">&times;</div>
            <h2>Sign Up Now</h2>

            <?php if (isset($_SESSION["successful"])): ?>
                <div class="successmessage">
                    <?php 
                        echo $_SESSION["successful"]; 
                        unset($_SESSION["successful"]);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION["errors"])): ?>
                <div class="errormessage">
                    <?php 
                        echo $_SESSION["errors"]; 
                        unset($_SESSION["errors"]);
                    ?>
                </div>
            <?php endif; ?>

            <div class="formcontent">
                <label for="firstname">First Name</label>
                <input type="text" name="firstname" placeholder="Enter First Name" required>
            </div>

            <div class="formcontent">
                <label for="lastname">Last Name</label>
                <input type="text" name="lastname" placeholder="Enter Last Name" required>
            </div>

            <div class="formcontent">
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Enter Email" required>
            </div>

            <div class="formcontent">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Enter Password" required>
            </div>

            <div class="formcontent">
                <label for="profilepicture">Profile Picture</label>
                <input type="file" name="profile picture">
            </div>
            <div class="formcontent">
                <button type="submit" class="formbtn">Register</button>
            </div>
            <div class="formcontent">
                <p>Already have an account? <a href="#" onclick="switchpopup('popup1', 'popup2')" class="formlink">Login now!</a> </p>
            </div>
        </form>
    </div>

    <div class="popup" id="popup2">
        <form class="popupform" action="login.php" method="POST">
            <div class="btnclose" onclick="closepopup('popup2')">&times;</div>
            <h2>Login</h2>

            <?php if (isset($_SESSION["error"])): ?>
                <div class="errormessage">
                    <?php 
                        echo $_SESSION["error"]; 
                        unset($_SESSION["error"]);
                    ?>
                </div>
            <?php endif; ?>

            <div class="formcontent">
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Enter Email" required>
            </div>
            <div class="formcontent">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Enter Password" required>
            </div>
            <div class="formcontent">
                <input type="checkbox" value="rememberme" id="rememberme"> <label for="remember-me">Remember me</label>
            </div>
            <div class="formcontent">
                <a href="#" onclick="switchpopup('popup2', 'popup3')" class="formlink">Forget Password?</a> 
            </div>
            <div class="formcontent">
                <button type="submit" class="formbtn" >Login</button>
            </div>
            <div class="formcontent">
                <p>Don't have an account? <a href="#" onclick="switchpopup('popup2', 'popup1')" class="formlink">Register now!</a> </p>
            </div>
        </form>
    </div>

    <div class="popup" id="popup3">
        <form class="popupform" action="passwordreset.php" method="POST">

            <div class="btnclose" onclick="closepopup('popup3')">&times;</div>
            <h2>Reset Your Password</h2>

            <?php if (isset($_SESSION["reset-error"])): ?>
                <div class="errormessage">
                    <?php 
                        echo $_SESSION["reset-error"]; 
                        unset($_SESSION["reset-error"]);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION["reset-success"])): ?>
                <div class="successmessage">
                    <?php 
                        echo $_SESSION["reset-success"]; 
                        unset($_SESSION["reset-success"]);
                    ?>
                </div>
            <?php endif; ?>

            <div class="formcontent">
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Enter Email" required>
            </div>
            <div class="formcontent">
                <label for="newpassword">New Password</label>
                <input type="password" name="newpassword" placeholder="Enter a New Password" required>
            </div>
            <div class="formcontent">
                <label for="confirmpassword">Confirm New Password</label>
                <input type="password" name="confirmpassword" placeholder="Confirm New Password" required>
            </div>
            <div class="formcontent">
                <button type="submit" class="formbtn">Reset</button> 
            </div>
            <div class="formcontent">
                <p>Go to <a href="#" onclick="switchpopup('popup3', 'popup2')" class="formlink">Login</a> </p>
            </div>
        </form>
    </div>

    <script>
        function openpopup(id) {
            document.getElementById(id).style.display = "block";
        }
        function closepopup(id) {
            document.getElementById(id).style.display = "none";
        }

        function switchpopup(closeId, openId) {
            closepopup(closeId);
            openpopup(openId);
        }

        window.addEventListener("click", (e) => {
            if (e.target.classList.contains("popup")) {
                e.target.style.display = "none";
            }
        });

    </script>
    
</body>
</html>