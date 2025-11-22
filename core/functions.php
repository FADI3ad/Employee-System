<?php 


session_start();


function setMessage($type,$message) {

    $_SESSION[$type]=$message;
}

function getMessage($type) {

    if(isset($_SESSION[$type])){
        
        return $_SESSION[$type];
       
    }
}




function userRegister($name , $email , $phone , $password)  {

    $path = __DIR__ . "/../data/users.json";
    $users = json_decode(file_get_contents(__DIR__ . "/../data/users.json"),true);
    $user = [
        "name"=>$name,
        "email"=>$email,
        "password"=>$password
    ];
    $users[] = $user;
    $users = json_encode($users);
    file_put_contents($path , $users);


    
}

function userLogin($email , $password) {

    $users = json_decode(file_get_contents(__DIR__ . "/../data/users.json"),true);
    foreach ($users as  $user) {
        if ($user['email'] === $email && $user['password'] === $password) {
            return true;
        }
    }
    return false; 
}

