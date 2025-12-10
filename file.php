<?php
include "config.php";
$user = "";
$pass = "";
$flag = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["email"])) { 
        $email = $_POST["email"]; 
    }
    if (isset($_POST["password"])) {
        $pass = $_POST["password"];
    }
  $sql = "Select * from account where email= '$email' and password = '$pass'"; 
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        session_start();
        if ($row['role_id'] == "1") { 
            $_SESSION["username"] = $row['user_name'];
            $_SESSION["email"] = $email; 
            $_SESSION["roleId"] = $row['role_id'];
            $_SESSION["userId"] = $row['account_id'];
              header("Location: admin.php");
             } 
        else if ($row['role_id'] == "2") { 
            $_SESSION["username"] = $row['user_name'];
            $_SESSION["email"] = $email; 
            $_SESSION["roleId"] = $row['role_id'];
            $_SESSION["userId"] = $row['account_id'];
              header("Location: StudentPage.php");
        }
    }
}