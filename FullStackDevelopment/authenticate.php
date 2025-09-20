<?php
require_once './database/config.php';
 
$is_validate = false;
$databaseconn = new Database();
$connecton = $databaseconn->GetConnection();

if($_SERVER["REQUEST_METHOD"] === "POST") 
    {

    $checkIfExist = sprintf("SELECT * FROM useraccounts WHERE email = '%s'", 
                                    $connecton->real_escape_string($_POST["email"]));
                                    
    $result = $connecton->query($checkIfExist);
    $useraccounts = $result->fetch_assoc();
  
    if($useraccounts)
    {
        if(password_verify($_POST["password"], $useraccounts["password"]))
        {
            session_start();
            session_regenerate_id();
            $_SESSION['user_email'] = $useraccounts['email'];
            header("Location: ./dashboard/");
            exit;
        }
    }
    $is_validate = true;  









    }    

?>