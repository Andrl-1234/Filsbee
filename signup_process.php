<?php
require "config.php"; // Database Connection

if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $username= trim($_POST["username"]);
    $email=trim($_POST["email"]);
    $phone=trim($_POST["phone"]);
    $password=trim($_POST["password"]);
    
    // Prepare SQL statement to prevent SQL Injection
    $stmt=$conn->prepare("INSERT INTO users(username,email,phone,password)VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$username,$email,$phone,$password);
    
    // EXECUTE STATEMENT
    if($stmt->execute()){
        echo "Signup Successful";
        //OPTIONAL REDIRECT TO LOGIN PAGE
        //HEADER("LOCATION: login.html")
        //EXIT
    }else{
        echo "Error:".$stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>