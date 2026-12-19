
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["fullname"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $dob = htmlspecialchars($_POST["dob"]);
    $gender = htmlspecialchars($_POST["gender"]);
    $course = htmlspecialchars($_POST["course"]);
    $college = htmlspecialchars($_POST["college"]);
    $address = htmlspecialchars($_POST["address"]);

} else {
    die("Please submit the registration form first.");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Registration Successful!</h1>

    <p>Your details have been submitted successfully.</p>

    <h3>Student Details</h3>

    <div class="details">

        <p><b>Full Name:</b> <?php echo $name; ?></p>
        <p><b>Email:</b> <?php echo $email; ?></p>
        <p><b>Phone:</b> <?php echo $phone; ?></p>
        <p><b>Date of Birth:</b> <?php echo $dob; ?></p>
        <p><b>Gender:</b> <?php echo $gender; ?></p>
        <p><b>Course:</b> <?php echo $course; ?></p>
        <p><b>College:</b> <?php echo $college; ?></p>
        <p><b>Address:</b> <?php echo nl2br($address); ?></p>

    </div>

    <a href="index.html">
        <button type="button">Back to Registration</button>
    </a>

</div>

</body>
</html>
