<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        $name = "Yap Che Kang";
        $MatricNumber = "AI230152";
        $course = "BIC21203 - Web Development";
        $year = "3";
        $address = "123, Jalan AI, 43000 Kajang, Selangor";
    ?>
    <table>
        <tr>
            <td>Name</td>
            <td><?php echo "$name"; ?></td> 
        </tr>
        <tr>
            <td>Matric Number</td>
            <td><?php echo "$MatricNumber"; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo "$course"; ?></td>   
        </tr>
        <tr>
            <td>Year</td>
            <td><?php echo "$year"; ?></td> 
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo "$address"; ?></td>  
        </tr>
    </table>
</body>
</html>
