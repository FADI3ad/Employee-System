<?php 

function requiredValidation($fieldName , $value) {
    return empty($value) ? "$fieldName is required" : null;
}
function lengthValidation($fieldName , $value , $length) {
    return strlen(trim($value))<$length ? "$fieldName must be at least $length characters" : null;
}
function nameValidation($name) {
    return !preg_match("/^[a-zA-Z-' ]*$/",$name) ? "Only letters and white space allowed" : null;
}

function emailValidation($email) {
    return !filter_var($email, FILTER_VALIDATE_EMAIL)
        ? "email is not a valid email address"
        : null;
}



function passwordValidation($password , $password_confirmation) {
    if (strlen($password) > 50) {
        return "Password must not exceed 50 characters";
    }
    if (!preg_match("/[A-Z]/", $password)) {
        return "Password must contain uppercase";
    }

    if (!preg_match("/[a-z]/", $password)) {
        return "Password must contain lowecase";
    }

    if (!preg_match("/[0-9]/", $password)) {
        return "Password must contain number";
    }

    if (preg_match('/\s/', $password)) {
        return "Password must not contain spaces";
    }

    if ($password !== $password_confirmation) {
        return "Password confirmation does not match";
    }

    return null;
}


function registerValidation($name , $email , $phone, $password ,$password_confirmation ) {

    $fields = [
        'name'=>$name,
        'email'=>$email,
        'phone'=> $phone,
        'password'=>$password,
        'password confirmation'=>$password_confirmation
    ];

    foreach ($fields as $fieldName => $value) {
        $error=requiredValidation($fieldName, $value);
        if($error){
            return $error;
        }
    }

    if($error=lengthValidation("name", $name , 3)){
        return $error;
    }

    if($error=lengthValidation("password", $password , 8)){
        return $error;
    }
    
    if($error=emailValidation( $email )){
        return $error;
    }

    if($error=passwordValidation($password, $password_confirmation)){
        return $error;
    }
    return null;
    



}