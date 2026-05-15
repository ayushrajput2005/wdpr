<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>storing stuff into array</title>
</head>
<body> 
    <form method = "POST">
        enter values seprated by comma
        <input 
        type="text"
         placeholder = "enter fruits"
          name ="fruits">
        <br><br>
        <input 
        type = "submit"
         value = "store">
    </form>

    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $input = $_POST["fruits"];

            $array = explode("," , $input);

            echo "stored values :";

            foreach ($array as $fruit) {
                echo $fruit . "<br>";
            }
        }
    ?>
</body>
</html>