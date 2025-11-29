<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q3</title>
</head>
<body>
    <?php
        function calculateArea($width, $height) {
            return $width * $height;
        }

        $width = 4;
        $height = 3;
        $area = calculateArea($width, $height);

        echo "<h3>The area of a rectangle with a width of $width and $height is $area</h3>";
    ?>
</body>
</html>
