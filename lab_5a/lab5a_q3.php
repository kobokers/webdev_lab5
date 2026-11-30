<!DOCTYPE html>
<html lang="en">

<head>
    <title>Lab 5a Q3</title>
</head>

<body>
    <?php
    function calculateArea($width, $length)
    {
        return $width * $length;
    }

    $width = 4;
    $length = 2;
    $area = calculateArea($width, $length);
    ?>
    <h4>The area of a rectangle with a width of <?php echo $width; ?> and <?php echo $length; ?> is <?php echo $area; ?>
    </h4>
</body>

</html>