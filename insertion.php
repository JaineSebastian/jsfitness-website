<?php
include_once 'connection.php';

function validateInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = array();
    $usertype="customer";
    // Validate and sanitize each input field
    $user_firstname = validateInput($_POST['Firstname']);
    if (empty($user_firstname)) {
        $errorsname = "Firstname is required";
    } else if (!preg_match("/^[a-zA-Z-' ]*$/", $user_firstname)) {
        $errorsname = "Only letters and white space allowed in Firstname";
    }

    $user_lastname = validateInput($_POST['Lastname']);
    if (empty($user_lastname)) {
        $errors[] = "Lastname is required";
    } else if (!preg_match("/^[a-zA-Z-' ]*$/", $user_lastname)) {
        $errors[] = "Only letters and white space allowed in Lastname";
    }

    $user_weight = validateInput($_POST['Weight']);
    if (empty($user_weight)) {
        $errors[] = "Weight is required";
    } else if (!is_numeric($user_weight)) {
        $errors[] = "Please enter a valid weight";
    }

    $user_height = validateInput($_POST['Hight']);
    if (empty($user_height)) {
        $errors[] = "Height is required";
    } else if (!is_numeric($user_height)) {
        $errors[] = "Please enter a valid height";
    }

    $user_phone = validateInput($_POST['Phone']);
    if (empty($user_phone)) {
        $errors[] = "Phone number is required";
    }
    // You can add further validation for the phone number if needed

    $user_DOB = validateInput($_POST['DOB']);
    if (empty($user_DOB)) {
        $errors[] = "Date of Birth is required";
    }
    // You can add more specific validation for date of birth if needed

    $user_email = validateInput($_POST['Email']);
    if (empty($user_email)) {
        $errors[] = "Email is required";
    } else if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    $user_password = validateInput($_POST['Password']);
    if (empty($user_password)) {
        $errors[] = "Password is required";
    }
    // You can add additional validation for password strength if needed

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
        // Handle errors (e.g., redirect back to the form with error messages)
         header("location: login.php?error=true");
        exit();
    }else{
        $sql="insert into user (name,dob,phno,email,password,height,weight,lname) values
    ('$user_firstname','$user_DOB','$user_phone','$user_email','$user_password','$user_weight','$user_height','$user_lastname')";
    $result=mysqli_query($conn,$sql);
    $sql="insert into login(uname,password,usertype) values('$user_email','$user_password','$usertype')";
    $result=mysqli_query($conn,$sql);
   
    header("location:login.php");
    }

    // Insert data into the database if validation passes
    // ... (your database insertion code)
}
?>
