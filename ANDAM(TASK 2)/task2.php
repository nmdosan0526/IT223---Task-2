<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "andam_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>   
<title>Users Table</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: sans-serif; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

<h2>Registered Accounts</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Contact</th>
            <th>Gender</th>
        </tr>
    </thead>

    
    <tbody>
    <?php
    $sql = "SELECT id, Name, Email, Password, Contact, Gender FROM usertbl"; 

    $result = $conn->query($sql);


    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["id"] . "</td>
                    <td>" . $row["Name"] . "</td>
                    <td>" . $row["Email"] . "</td>
                    <td>" . $row["Password"] . "</td>
                    <td>" . $row["Contact"] . "</td>
                    <td>" . $row["Gender"] . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No results found</td></tr>";
    }
    $conn->close();
    ?>
</tbody>
</table>

</body>
</html>
</body>
</html>

