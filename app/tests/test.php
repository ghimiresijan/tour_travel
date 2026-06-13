<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'tour_travel_system';

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn) {
    echo "❌ Connection Failed: " . mysqli_connect_error();
} else {
    echo "✅ Connection Successful!<br>";
    
    $result = mysqli_query($conn, "SELECT * FROM users");
    if(mysqli_num_rows($result) > 0) {
        echo "✅ Users table has data!<br>";
        while($row = mysqli_fetch_assoc($result)) {
            echo "Name: " . $row['name'] . " | Email: " . $row['email'] . "<br>";
        }
    } else {
        echo "❌ No users found!";
    }
    
    mysqli_close($conn);
}
?>
