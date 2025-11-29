<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q3</title>
</head>
<body>
    <h2>Rectangle Area Calculator</h2>

    <?php
        function calculateArea($length, $width) {
            return $length * $width;
        }

        $length = 10;
        $width = 5;
        $area = calculateArea($length, $width);
    ?>
    <p><strong>The area of a rectangle with a width of <?php echo $length ?> and <?php echo $width ?> is <?php echo $area ?></strong></p>
</body>
</html>