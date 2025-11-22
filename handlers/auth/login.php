<?php 

include "../../core/functions.php";


if ($_SERVER['REQUEST_METHOD']==="POST") {
    
    $email = $_POST['email'];
    $password = $_POST['password'];

    userLogin($email, $password);

    

}