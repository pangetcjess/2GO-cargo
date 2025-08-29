
<?php
include 'connection.php';
    // $firstname = 'ad';
    
    $username = 'admin@gmail.com';
    $password = 'admin123';

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and execute SQL query
    $stmt = $conn->prepare(" INSERT INTO admin (username, password) values (?,?)");
    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        echo "Insert successfully. <a href='index.php'>Login here</a>.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

?>