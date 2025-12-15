<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q3</title>
</head>
<body>
    <?php
    function calculateArea($width, $height) {
        $area = $width * $height;
        return $area;
    }

    // Call the function with sample values [cite: 64]
    $width = 4;
    $height = 2;
    $result = calculateArea($width, $height);

    echo "<b>The area of a rectangle with a width of $width and $height is $result</b>";
    ?>
</body>
</html>