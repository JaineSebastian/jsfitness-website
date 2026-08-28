<?php
$nameErr = $qtyErr = $photoErr = $desErr = ""; // Initialize error variables

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $quantity = $_POST["quantity"];
    $description = $_POST["description"];
    $flag = 1;

    // Validation for name (only alphabetic characters and spaces)
    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $flag = 0;
        $nameErr = "Invalid name. Please use only letters and spaces.";
    }

    // Validation for quantity (numeric and positive)
    if (!is_numeric($quantity) || $quantity < 0) {
        $flag = 0;
        $qtyErr = "Invalid quantity. Please enter a positive number.";
    }

    // Handle uploaded photo
    if (empty($_FILES["photo"]["name"])) {
        $flag = 0;
        $photoErr = "Choose an image";
    } else {
        if ($_FILES["photo"]["error"] != 0) {
            $flag = 0;
            $photoErr = "Error uploading photo.";
        } else {
            $photoName = $_FILES["photo"]["name"];
            move_uploaded_file($_FILES["photo"]["tmp_name"], "image/machinery/" . $photoName);
        }
    }

    // Validation for description (you can adjust this based on your requirements)
    if (empty($description)) {
        $flag = 0;
        $desErr = "Description is required.";
    }

    if ($flag == 1) {
        include_once('connection.php');
        $sql = "INSERT INTO machine(machine_name, machine_qty, photo, description) VALUES
            ('$name', '$quantity', '$photoName', '$description')";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            // Handle database insertion error
            // Example: echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Machine Registration</title>
    <style>
    /* Basic form styling */
    form {
        width: 70%;
        margin: auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background-color: #f9f9f9;
        font-family: Arial, sans-serif;
    }

    label {
        display: inline-block;
        width: 120px;
        font-weight: bold;
    }

    input[type="text"],
    input[type="tel"],
    input[type="email"],
    input[type="number"],
    input[type="file"],
    input[type="submit"] {
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #ccc;
        margin-bottom: 10px;
        width: calc(100% - 130px); /* Adjust width to fit within labels */
    }

    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }

    .error {
        color: red;
        font-size: 14px;
    }
</style>
</head>
<body>
<?php
    include('adminhome.html');
    ?>  

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" enctype="multipart/form-data">
    <h4><center>Machine Registration</center></h4>
        <label for="name">Name:</label>
        <input type="text" name="name" required><br><br>
        <span class="error"> * <?php echo $nameErr; ?> </span>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" required><br><br>
        <span class="error"> * <?php echo $qtyErr; ?> </span>

        <label for="photo">Photo:</label>
        <input type="file" name="photo" accept="image/*" required><br><br>
        <span class="error"> * <?php echo $photoErr; ?> </span>

        <label for="description">Description:</label>
        <textarea name="description" required></textarea><br><br>
        <span class="error"> * <?php echo $desErr; ?> </span>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
