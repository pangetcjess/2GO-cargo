<?php
include 'connection.php';
    // $firstname = 'ad';
    $password = 'admin123';

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and execute SQL query
    $stmt = $conn->prepare("UPDATE admin SET password = '$password' where  id = 1) ");
    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        echo "Password Change successfully. <a href='index.php'>Login here</a>.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

?>