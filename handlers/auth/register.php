<?php

include "../../core/validation.php";
include "../../core/functions.php";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirmation = $_POST['password_confirmation'];

    
    //$error=registerValidation($name , $email , $phone , $password , $password_confirmation);
    $errors=[];
    if(!empty($error)){
        setMessage('error' , $error);
        header("Location: ../../views/auth/register.php");
        exit;
    }

    userRegister($name , $email , $phone , $password);



}
