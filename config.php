<?php
$host="	sql313.infinityfree.com";
$user="if0_41327275";
$password="ghD5Dmg4Ok3ub5";
$database="if0_41327275_filsbee";

$conn=new sqli($host, $user, $password, $database);

if($conn->connect_error) {
    die("Connection failed:" .$conn->connect_error);
}else{
    echo "Database connected successfully";
}
?>