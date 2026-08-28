<?php
include_once 'connection.php';
session_start();

$user_id = $_SESSION['userID'];

$date = date("Y-m-d");
$feedbackerr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $feedback = $_POST['feedback'];

    if (empty($feedback)) {
        $feedbackerr = "Please enter your opinion";
    } else {
        $sql = "INSERT INTO feedback (user_id, date, description) VALUES ('$user_id', '$date', '$feedback')";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo "Error: " . mysqli_error($conn); // Handle insertion error if needed
        } else {
            header("Location: userhome.html");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>FEEDBACK</title>
    <link rel="stylesheet" type="text/css" href="css/feedback.css">
    <link href="https://fonts.googleapis.com/css?family=Quicksand&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0">
</head>
<body>
<?php
    include('userhome.html');
    ?>
    <div class="container">
        <div class="contact-box">
            <div class="left"></div>
            <div class="right">
                <h2><font color="white">FEEDBACK</h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
                    <textarea placeholder="Feedback" name='feedback' class="field"></textarea>
                    <span class="error">* <?php echo $feedbackerr; ?></span><br>
                    <input class="btn" type="submit" value="SEND">
                </form>
            </div>
        </div>
    </div>
</body>
</html>
