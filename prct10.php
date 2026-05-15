<!DOCTYPE html>
<html>

<head>

    <title>POST Method Form</title>

</head>

<body>

    <h2>User Form</h2>

    <form method="POST">

        Name:
        <input type="text" name="name">

        <br><br>

        Email:
        <input type="email" name="email">

        <br><br>

        <input type="submit" value="Submit">

    </form>

    <?php

        // Check if form submitted

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // Get form data

            $name = $_POST["name"];

            $email = $_POST["email"];

            // Display data

            echo "<h3>Submitted Data:</h3>";

            echo "Name: " . $name . "<br>";

            echo "Email: " . $email;
        }

    ?>

</body>

</html>