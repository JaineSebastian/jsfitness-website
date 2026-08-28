
<html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/loginstyle.css" type="text/css">
    <title>Ludiflex | Login & Registration</title>
</head>
<body style="background-image:url('img/hero/hero-2.jpg');">
 <div class="wrapper">
    <nav class="nav">
        <div class="nav-logo">
            <P><br><img src="img/JS  FITNESS-2.png" alt="" width="300" hight="700"></P>
        </div>
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a href="#" class="link active">Home</a></li>
                <li><a href="#" class="link">Blog</a></li>
                <li><a href="#" class="link">Services</a></li>
                <li><a href="#" class="link">About</a></li>
            </ul>
        </div>
        <div class="nav-button">
            <button class="btn white-btn" id="loginBtn" onclick="login()">Sign In</button>
            <button class="btn" id="registerBtn" onclick="register()">Sign Up</button>
        </div>
        <div class="nav-menu-btn">
            <i class="bx bx-menu" onclick="myMenuFunction()"></i>
        </div>
    </nav>

<!----------------------------- Form box ----------------------------------->    
    <div class="form-box">
        
        <!------------------- login form -------------------------->

        <div class="login-container" id="login">
            <div class="top">
                <span>Don't have an account? <a href="#" onclick="register()">Sign Up</a></span>
                <header>Login</header>
            </div>
            <form method="POST" action="logincheck.php">
            <div class="input-box">
                <input type="text" name="username" class="input-field" placeholder="Username or Email">
                <i class="bx bx-user"></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" class="input-field" placeholder="Password">
                <i class="bx bx-lock-alt"></i>
            </div>
            <div class="input-box">
                <input type="submit" class="submit" value="Sign In">
            </div>
        </form>
            <div class="two-col">
                <div class="one">
                    <input type="checkbox" id="login-check">
                    <label for="login-check"> Remember Me</label>
                </div>
                <div class="two">
                    <label><a href="email.php">Forgot password?</a></label>
                </div>
            </div>
        </div>

        <!------------------- registration form -------------------------->
        <div class="register-container" id="register">
            <div class="top">
               
                <header>Sign Up</header>
            </div> 
             
            <div class="two-forms">
                <div class="input-box">
                    <form action="insertion.php" method="POST">
                    <input type="text" class="input-field" placeholder="Firstname" id="Firstname" name="Firstname">
                    <i class="bx bx-user"></i>
                    <?php
                
                    if (isset($errors) && in_array("Firstname is required", $errors)) {
                        echo "<span class='error'>Firstname is required</span>";
                    } elseif (isset($errors) && in_array("Only letters and white space allowed in Firstname", $errors)) {
                        echo "<span class='error'>Only letters and white space allowed in Firstname</span>";
                    }
                
                ?>
                </div>
                <div class="input-box">
                    <input type="text" class="input-field" placeholder="Lastname" id="Lastname" name="Lastname">
                    <i class="bx bx-user"></i>
                    <?php
                // Error message for Lastname field
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if (isset($errors) && in_array("Lastname is required", $errors)) {
                        echo "<span class='error'>Lastname is required</span>";
                    } elseif (isset($errors) && in_array("Only letters and white space allowed in Lastname", $errors)) {
                        echo "<span class='error'>Only letters and white space allowed in Lastname</span>";
                    }
                }
                ?>
                </div>
            </div>
            <div class="two-forms">
                <div class="input-box">
                    <input type="text" class="input-field" placeholder="Weight" id="Weight" name="Weight">
                    <i class="bx bx-user"></i>
                    <?php
                // Error message for Weight field
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if (isset($errors) && in_array("Weight is required", $errors)) {
                        echo "<span class='error'>Weight is required</span>";
                    } elseif (isset($errors) && in_array("Please enter a valid weight", $errors)) {
                        echo "<span class='error'>Please enter a valid weight</span>";
                    }
                }
                ?>
                </div>
                <div class="input-box">
                    <input type="text" class="input-field" placeholder="Hight" id="Hight" name="Hight">
                    <i class="bx bx-user"></i>
                    <?php
                // Error message for Height field
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if (isset($errors) && in_array("Height is required", $errors)) {
                        echo "<span class='error'>Height is required</span>";
                    } elseif (isset($errors) && in_array("Please enter a valid height", $errors)) {
                        echo "<span class='error'>Please enter a valid height</span>";
                    }
                }
                ?>
                </div>
            </div>
            <div class="two-forms">
                <div class="input-box">
                    <input type="text" class="input-field" placeholder="Phone" id="Phone" name="Phone">
                    <i class="bx bx-user"></i>
                    <?php
                // Error message for Phone field (Add your specific validation checks if any)
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if (isset($errors) && in_array("Phone number is required", $errors)) {
                        echo "<span class='error'>Phone number is required</span>";
                    }
                }
                ?>
                </div>
                <div class="input-box">
                    <input type="date" class="input-field" placeholder="DOB" id="DOB" name="DOB">
                    <i class="bx bx-user"></i>
                    
                    <?php
                // Error message for DOB field (Add your specific validation checks if any)
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if (isset($errors) && in_array("Date of Birth is required", $errors)) {
                        echo "<span class='error'>Date of Birth is required</span>";
                    }
                }
                ?>
                </div>
            </div>
            <div class="input-box">
                <input type="text" class="input-field" placeholder="Email" id="Email" name="Email">
                <i class="bx bx-envelope"></i>
                <?php
            // Error message for Email field
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (isset($errors) && in_array("Email is required", $errors)) {
                    echo "<span class='error'>Email is required</span>";
                } elseif (isset($errors) && in_array("Invalid email format", $errors)) {
                    echo "<span class='error'>Invalid email format</span>";
                }
            }?>
            </div>
            <div class="input-box">
                <input type="password" class="input-field" placeholder="Password" id="Password" name="Password">
                <i class="bx bx-lock-alt"></i>
                <?php
            // Error message for Password field
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (isset($errors) && in_array("Password is required", $errors)) {
                    echo "<span class='error'>Password is required</span>";
                }
            }
            ?>
            </div>
            <?php
    if (isset($_GET['error']) && $_GET['error'] === 'true') {
        echo "<span class='error'>There was an error during registration. Please try again.</span>";
    }
    ?>
            
            <input type="submit" name="submit" id="submit" value="register">
            
            
            </form>
            <div class="two-col">
                <div class="one">
                    <input type="checkbox" id="register-check">
                    <label for="register-check"> Remember Me</label>
                </div>
                <div class="two">
                    <label><a href="#">Terms & conditions</a></label>
                </div>
            </div>
        </div>
    </div>
</div>   


<script>
   
   function myMenuFunction() {
    var i = document.getElementById("navMenu");

    if(i.className === "nav-menu") {
        i.className += " responsive";
    } else {
        i.className = "nav-menu";
    }
   }
 
</script>

<script>

    var a = document.getElementById("loginBtn");
    var b = document.getElementById("registerBtn");
    var x = document.getElementById("login");
    var y = document.getElementById("register");

    function login() {
        x.style.left = "4px";
        y.style.right = "-520px";
        a.className += " white-btn";
        b.className = "btn";
        x.style.opacity = 1;
        y.style.opacity = 0;
    }

    function register() {
        x.style.left = "-510px";
        y.style.right = "5px";
        a.className = "btn";
        b.className += " white-btn";
        x.style.opacity = 0;
        y.style.opacity = 1;
    }

</script>

</body>
</html>