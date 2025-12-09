<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q1</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f4f4f4;
            padding: 30px;
        }

        table{
            border-collapse: collapse;
            width: 60%;
            margin: auto;
            background: white;
        }

        th, td{
            padding: 12px;
            border: 1px solid #333;
        }

        th{
            background: #79a3e2ff;
            color: white;
            text-align: left;
        }

        tr:nth-child(even){
            background: #f0f0f0;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }
    </style>
</head>
<body>

<?php
$name   = "Abdulkadir Feisal Mohamud";
$matric = "AI230259";
$course = "Web Development";
$year_of_study = "3rd Year";
$address = "JALAN PINTAS JAYA 3, TAMAN PINTAS JAYA, PARIT RAJA, BATU PAHAT, JOHOR";
?>

<h2>Student Information</h2>

<table>
    <tr>
        <th>Name</th>
        <td><?php echo $name; ?></td>
    </tr>

    <tr>
        <th>Matric</th>
        <td><?php echo $matric; ?></td>
    </tr>

    <tr>
        <th>Course</th>
        <td><?php echo $course; ?></td>
    </tr>

    <tr>
        <th>Year of Study</th>
        <td><?php echo $year_of_study; ?></td>
    </tr>

    <tr>
        <th>Address</th>
        <td><?php echo $address; ?></td>
    </tr>
</table>

</body>
</html>
