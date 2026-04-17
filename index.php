<?php
$inserted = false;
if(isset($_POST['name'])){

    $server = "localhost";
    $username = "root";
    $password = "";

    $con = mysqli_connect($server, $username, $password);
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $desc = $_POST['desc'];
    
    $sql = "INSERT INTO `trip`.`trip` (`name`, `age`, `gender`, `email`, `phone`, `desc`) VALUES ('$name', '$age', '$gender', '$email', '$phone', '$desc')";
    if ($con->query($sql) === TRUE) {
        $inserted = true;
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }   
    $con->close();  
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="cont">
        <form action="index.php" method="post">
            <fieldset>
                <legend>IIT Kharagpur - US Form</legend>

                <input type="text" name="name" id="name" placeholder="Enter your name" required>
                <input type="number" name="age" id="age" placeholder="Enter your age" required>
                <label>Gender:</label>
                <div class="gender">
                    <label><input type="radio" name="gender" value="male" required> Male</label>
                    <label><input type="radio" name="gender" value="female"> Female</label>
                    <label><input type="radio" name="gender" value="other"> Other</label>
                </div>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>
                <input type="tel" name="phone" id="phone" placeholder="Enter your phone number" required>
                <textarea name="desc" id="desc" placeholder="Enter your description" required></textarea>
                <?php
                    if($inserted) echo "<p>Submitted Succesfully !</p>";
                ?>
                <button>Submit</button>
                <button>Reset</button>
            </fieldset>
        </form>
    </div>
    <script src="index.js"></script>
</body>

</html>