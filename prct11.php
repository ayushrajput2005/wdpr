<!DOCTYPE html>
<html>

<head>

    <title>String Manipulation</title>

</head>

<body>

    <h2>String Operations</h2>

    <form method="POST">

        Enter String:

        <input type="text"
               name="inputString">

        <br><br>

        <input type="submit"
               value="Process">

    </form>

    <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // Get input

            $str = $_POST["inputString"];

            echo "<h3>Results:</h3>";

            // Length

            echo "Length: "
                 . strlen($str)
                 . "<br>";

            // Reverse

            echo "Reverse: "
                 . strrev($str)
                 . "<br>";

            // Substring

            echo "Substring (0-5): "
                 . substr($str, 0, 5)
                 . "<br>";

            // Uppercase

            echo "Uppercase: "
                 . strtoupper($str)
                 . "<br>";

            // Lowercase

            echo "Lowercase: "
                 . strtolower($str);
        }

    ?>

</body>

</html>